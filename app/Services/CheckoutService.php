<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class CheckoutService
{
    public function __construct(private readonly CartService $cart) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function place(array $payload, ?User $user): Order
    {
        $summary = $this->cart->summary();

        if ($summary['items'] === []) {
            throw new RuntimeException('Your bag is empty.');
        }

        if ($summary['coupon_error']) {
            $this->cart->removeCoupon();

            throw new RuntimeException((string) $summary['coupon_error']);
        }

        return DB::transaction(function () use ($payload, $user, $summary): Order {
            $lines = [];

            foreach ($summary['items'] as $item) {
                $product = Product::query()->whereKey($item['product_id'])->lockForUpdate()->first();
                $variant = $item['variant_id']
                    ? ProductVariant::query()->whereKey($item['variant_id'])->lockForUpdate()->first()
                    : null;

                if (! $product || ! $product->is_active) {
                    throw new RuntimeException($item['name'].' is no longer available.');
                }

                $quantity = (int) $item['quantity'];

                if ($product->track_stock) {
                    $stock = $variant ? $variant->stock : $product->stock;

                    if ($quantity > $stock) {
                        throw new RuntimeException('Not enough stock for '.$product->name.'.');
                    }

                    if ($variant) {
                        $variant->stock -= $quantity;
                        $variant->save();
                        $product->syncFromVariants();
                    } else {
                        $product->stock -= $quantity;
                        $product->save();
                    }
                }

                $lines[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'item' => $item,
                ];
            }

            $coupon = null;

            if (is_array($summary['coupon']) && isset($summary['coupon']['code'])) {
                $coupon = Coupon::query()->lockForUpdate()->where('code', $summary['coupon']['code'])->first();

                if (! $coupon || ! $coupon->isCurrentlyValid()) {
                    throw new RuntimeException('That code can no longer be used.');
                }

                $coupon->used_count++;
                $coupon->save();
            }

            $order = Order::query()->create([
                'user_id' => $user?->id,
                'order_number' => $this->nextNumber(),
                'status' => OrderStatus::Pending->value,
                'customer_name' => $payload['customer_name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
                'shipping_name' => $payload['shipping_name'],
                'shipping_phone' => $payload['shipping_phone'],
                'shipping_line1' => $payload['shipping_line1'],
                'shipping_line2' => $payload['shipping_line2'] ?? null,
                'shipping_city' => $payload['shipping_city'],
                'shipping_state' => $payload['shipping_state'],
                'shipping_postal_code' => $payload['shipping_postal_code'],
                'shipping_country' => $payload['shipping_country'] ?? 'India',
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'shipping_amount' => $summary['shipping'],
                'tax_amount' => $summary['tax'],
                'total' => $summary['total'],
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'payment_method' => $payload['payment_method'],
                'payment_status' => 'unpaid',
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                /** @var ProductVariant|null $variant */
                $variant = $line['variant'];
                $item = $line['item'];
                $image = $product->images()->first();

                $order->items()->create([
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'name' => $product->name,
                    'sku' => $item['sku'],
                    'variant_label' => $item['variant_label'],
                    'image' => $image?->path,
                    'price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['line_total'],
                ]);
            }

            $this->cart->clear();

            return $order->load('items');
        });
    }

    public function restoreStock(Order $order): void
    {
        if ($order->stock_restored || $order->status !== OrderStatus::Cancelled->value) {
            return;
        }

        foreach ($order->items as $item) {
            if ($item->variant_id) {
                $variant = ProductVariant::query()->find($item->variant_id);

                if ($variant) {
                    $variant->stock += $item->quantity;
                    $variant->save();
                    $variant->product?->syncFromVariants();
                }
            } elseif ($item->product_id) {
                $product = Product::query()->find($item->product_id);

                if ($product && $product->track_stock && $product->variants()->doesntExist()) {
                    $product->stock += $item->quantity;
                    $product->save();
                }
            }
        }

        $order->stock_restored = true;
        $order->save();
    }

    private function nextNumber(): string
    {
        $count = Order::query()->lockForUpdate()->count() + 1;

        return 'NC-'.now()->format('ym').str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}
