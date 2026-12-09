<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Support\Catalog;
use App\Support\Media;
use App\Support\Money;
use Illuminate\Support\Facades\Session;
use RuntimeException;

final class CartService
{
    private const SESSION_KEY = 'cart';

    public function __construct(private readonly SettingsStore $settings) {}

    /**
     * @return array{items: array<string, array{product_id: int, variant_id: int|null, quantity: int}>, coupon: string|null}
     */
    public function raw(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);
        $stored = is_array($cart) && isset($cart['items']) && is_array($cart['items']) ? $cart['items'] : [];
        $items = [];

        foreach ($stored as $key => $item) {
            if (! is_array($item) || ! is_numeric($item['product_id'] ?? null)) {
                continue;
            }

            $variantId = $item['variant_id'] ?? null;
            $items[(string) $key] = [
                'product_id' => (int) $item['product_id'],
                'variant_id' => is_numeric($variantId) ? (int) $variantId : null,
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
            ];
        }

        $coupon = is_array($cart) ? ($cart['coupon'] ?? null) : null;

        return [
            'items' => $items,
            'coupon' => is_string($coupon) ? $coupon : null,
        ];
    }

    public function count(): int
    {
        return (int) collect($this->raw()['items'])->sum(fn (array $item): int => $item['quantity']);
    }

    public function add(Product $product, ?ProductVariant $variant, int $quantity): void
    {
        if (! $product->is_active) {
            throw new RuntimeException('This product is not available.');
        }

        if ($variant && (! $variant->is_active || $variant->product_id !== $product->id)) {
            throw new RuntimeException('Choose an available option.');
        }

        $activeVariants = $product->variants()->where('is_active', true)->count();

        if ($activeVariants > 0 && $variant === null) {
            throw new RuntimeException('Choose a size or colour first.');
        }

        $key = $this->key($product->id, $variant?->id);
        $cart = $this->raw();
        $current = (int) ($cart['items'][$key]['quantity'] ?? 0);
        $next = $current + max(1, $quantity);
        $this->assertStock($product, $variant, $next);

        $cart['items'][$key] = [
            'product_id' => $product->id,
            'variant_id' => $variant?->id,
            'quantity' => $next,
        ];

        $this->store($cart);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->raw();

        if (! isset($cart['items'][$key])) {
            return;
        }

        if ($quantity < 1) {
            unset($cart['items'][$key]);
            $this->store($cart);

            return;
        }

        $item = $cart['items'][$key];
        $product = Product::query()->find($item['product_id']);
        $variant = $item['variant_id'] ? ProductVariant::query()->find($item['variant_id']) : null;

        if (! $product) {
            unset($cart['items'][$key]);
            $this->store($cart);

            return;
        }

        $this->assertStock($product, $variant, $quantity);
        $cart['items'][$key]['quantity'] = $quantity;
        $this->store($cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->raw();
        unset($cart['items'][$key]);
        $this->store($cart);
    }

    public function applyCoupon(string $code): void
    {
        $coupon = $this->findCoupon($code);
        $summary = $this->summary($coupon->code);

        if ($summary['coupon_error']) {
            throw new RuntimeException((string) $summary['coupon_error']);
        }

        $cart = $this->raw();
        $cart['coupon'] = $coupon->code;
        $this->store($cart);
    }

    public function removeCoupon(): void
    {
        $cart = $this->raw();
        $cart['coupon'] = null;
        $this->store($cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(?string $couponOverride = null): array
    {
        $raw = $this->raw();
        $lines = [];
        $subtotal = 0;
        $changed = false;

        foreach ($raw['items'] as $key => $item) {
            $product = Product::query()->forCards()->whereKey($item['product_id'])->first();

            if (! $product || ! $product->is_active) {
                unset($raw['items'][$key]);
                $changed = true;

                continue;
            }

            $variant = null;

            if (! empty($item['variant_id'])) {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->whereKey($item['variant_id'])
                    ->first();

                if (! $variant || ! $variant->is_active) {
                    unset($raw['items'][$key]);
                    $changed = true;

                    continue;
                }
            }

            $quantity = max(1, $item['quantity']);
            $available = $this->available($product, $variant);

            if ($product->track_stock && $quantity > $available) {
                $quantity = $available;
                $raw['items'][$key]['quantity'] = $quantity;
                $changed = true;
            }

            if ($product->track_stock && $quantity < 1) {
                unset($raw['items'][$key]);
                $changed = true;

                continue;
            }

            $unit = Money::cents($variant ? $variant->unitPrice() : $product->price);
            $line = $unit * $quantity;
            $subtotal += $line;
            $image = $product->images->first();
            $imageAlt = $product->name;
            $imagePath = null;

            if ($image instanceof ProductImage) {
                $imageAlt = $image->alt;
                $imagePath = $image->path;
            }

            $lines[] = [
                'key' => $key,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'sku' => $variant?->sku ?: $product->sku,
                'variant_label' => $variant?->label(),
                'image' => Media::url($imagePath),
                'image_alt' => $imageAlt,
                'unit_price' => Money::string($unit),
                'quantity' => $quantity,
                'line_total' => Money::string($line),
                'stock' => $available,
                'card' => Catalog::card($product),
            ];
        }

        if ($changed) {
            $this->store($raw);
        }

        $code = $couponOverride ?? $raw['coupon'];
        $discount = 0;
        $couponPayload = null;
        $couponError = null;

        if ($code) {
            $coupon = Coupon::query()->whereRaw('upper(code) = ?', [strtoupper($code)])->first();

            if (! $coupon || ! $coupon->isCurrentlyValid()) {
                $couponError = 'That code is not active.';
            } elseif ($subtotal < Money::cents($coupon->min_order)) {
                $couponError = 'Add a little more to use '.$coupon->code.'.';
            } else {
                $discount = $this->discountFor($coupon, $subtotal);
                $couponPayload = [
                    'code' => $coupon->code,
                    'description' => $coupon->description,
                ];
            }
        }

        $afterDiscount = max(0, $subtotal - $discount);
        $shipping = $this->shippingFor($afterDiscount, $lines === []);
        $tax = $this->taxFor($afterDiscount);
        $total = $afterDiscount + $shipping + $tax;

        return [
            'items' => $lines,
            'count' => array_sum(array_column($lines, 'quantity')),
            'subtotal' => Money::string($subtotal),
            'discount' => Money::string($discount),
            'shipping' => Money::string($shipping),
            'tax' => Money::string($tax),
            'total' => Money::string($total),
            'coupon' => $couponPayload,
            'coupon_error' => $couponError,
        ];
    }

    private function findCoupon(string $code): Coupon
    {
        $coupon = Coupon::query()->whereRaw('upper(code) = ?', [strtoupper(trim($code))])->first();

        if (! $coupon || ! $coupon->isCurrentlyValid()) {
            throw new RuntimeException('That code is not active.');
        }

        return $coupon;
    }

    private function discountFor(Coupon $coupon, int $subtotal): int
    {
        if ($coupon->type === 'percent') {
            $discount = (int) round($subtotal * ((float) $coupon->value) / 100);

            if ($coupon->max_discount !== null) {
                $discount = min($discount, Money::cents($coupon->max_discount));
            }

            return min($discount, $subtotal);
        }

        return min(Money::cents($coupon->value), $subtotal);
    }

    private function shippingFor(int $afterDiscount, bool $empty): int
    {
        if ($empty) {
            return 0;
        }

        $flat = Money::cents($this->settings->get('commerce.shipping_flat', '0'));
        $freeOver = Money::cents($this->settings->get('commerce.free_shipping_over', '0'));

        if ($freeOver > 0 && $afterDiscount >= $freeOver) {
            return 0;
        }

        return $flat;
    }

    private function taxFor(int $afterDiscount): int
    {
        $percent = (float) $this->settings->get('commerce.tax_percent', '0');

        return (int) round($afterDiscount * $percent / 100);
    }

    private function assertStock(Product $product, ?ProductVariant $variant, int $quantity): void
    {
        if (! $product->track_stock) {
            return;
        }

        if ($quantity > $this->available($product, $variant)) {
            throw new RuntimeException('Only '.$this->available($product, $variant).' left in stock.');
        }
    }

    private function available(Product $product, ?ProductVariant $variant): int
    {
        if (! $product->track_stock) {
            return 99;
        }

        return $variant ? $variant->stock : $product->stock;
    }

    private function key(int $productId, ?int $variantId): string
    {
        return $variantId ? 'p'.$productId.'v'.$variantId : 'p'.$productId;
    }

    /**
     * @param  array{items: array<string, array{product_id: int, variant_id: int|null, quantity: int}>, coupon: string|null}  $cart
     */
    private function store(array $cart): void
    {
        Session::put(self::SESSION_KEY, $cart);
    }
}
