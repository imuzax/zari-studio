<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class CartController extends Controller
{
    public function index(CartService $cart): Response
    {
        return Inertia::render('store/cart', [
            'cart' => $cart->summary(),
        ]);
    }

    public function store(Request $request, CartService $cart): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        try {
            $product = Product::query()->whereKey($data['product_id'])->firstOrFail();
            $variant = isset($data['variant_id'])
                ? ProductVariant::query()->whereKey($data['variant_id'])->first()
                : null;
            $cart->add($product, $variant, (int) ($data['quantity'] ?? 1));
        } catch (RuntimeException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Added to your bag.']);

        if ($request->boolean('buy_now')) {
            return to_route('checkout.create');
        }

        return back();
    }

    public function update(Request $request, CartService $cart, string $key): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        try {
            $cart->update($key, (int) $data['quantity']);
        } catch (RuntimeException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        return back();
    }

    public function destroy(CartService $cart, string $key): RedirectResponse
    {
        $cart->remove($key);

        return back();
    }

    public function coupon(Request $request, CartService $cart): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
        ]);

        try {
            $cart->applyCoupon($data['code']);
        } catch (RuntimeException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Code applied.']);

        return back();
    }

    public function removeCoupon(CartService $cart): RedirectResponse
    {
        $cart->removeCoupon();

        return back();
    }
}
