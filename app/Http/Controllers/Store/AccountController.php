<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use App\Support\Catalog;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $this->customer($request);

        return Inertia::render('store/account', [
            'orders' => $user->orders()->latest()->limit(5)->get()->map(fn (Order $order): array => $this->orderCard($order)),
            'addresses' => $user->addresses()->latest()->get(),
        ]);
    }

    public function orders(Request $request): Response
    {
        $user = $this->customer($request);

        return Inertia::render('store/orders', [
            'orders' => $user->orders()->latest()->paginate(10)->through(fn (Order $order): array => $this->orderCard($order)),
        ]);
    }

    public function showOrder(Request $request, Order $order): Response
    {
        $user = $this->customer($request);
        abort_unless($order->user_id === $user->id, 403);
        $order->load('items');

        return Inertia::render('store/order', [
            'order' => [
                ...$this->orderCard($order),
                'email' => $order->email,
                'phone' => $order->phone,
                'address' => collect([
                    $order->shipping_name,
                    $order->shipping_line1,
                    $order->shipping_line2,
                    $order->shipping_city.', '.$order->shipping_state.' '.$order->shipping_postal_code,
                ])->filter()->implode(', '),
                'items' => $order->items->map(fn ($item): array => [
                    'name' => $item->name,
                    'variant' => $item->variant_label,
                    'quantity' => $item->quantity,
                    'total' => $item->total,
                    'image' => Media::url($item->image),
                ]),
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'shipping' => $order->shipping_amount,
                'tax' => $order->tax_amount,
                'notes' => $order->notes,
                'tracking_number' => $order->tracking_number,
                'tracking_url' => $order->tracking_url,
            ],
        ]);
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $user = $this->customer($request);
        $data = $this->validateAddress($request);

        if ($request->boolean('is_default')) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            ...$data,
            'is_default' => $request->boolean('is_default') || $user->addresses()->doesntExist(),
            'country' => $data['country'] ?? 'India',
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Address saved.']);

        return back();
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        $user = $this->customer($request);
        abort_unless($address->user_id === $user->id, 403);
        $address->delete();

        return back();
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $this->customer($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->fill($data)->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profile updated.']);

        return back();
    }

    public function wishlist(Request $request): Response
    {
        $user = $this->customer($request);

        $products = Product::query()->forCards()
            ->whereIn('id', $user->wishlists()->pluck('product_id'))
            ->where('is_active', true)
            ->get();

        return Inertia::render('store/wishlist', [
            'products' => $products->map(fn (Product $product): array => Catalog::card($product))->values(),
        ]);
    }

    public function toggleWishlist(Request $request, Product $product): RedirectResponse
    {
        $user = $this->customer($request);

        $existing = Wishlist::query()->where('user_id', $user->id)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            Inertia::flash('toast', ['type' => 'success', 'message' => 'Removed from wishlist.']);
        } else {
            Wishlist::query()->create(['user_id' => $user->id, 'product_id' => $product->id]);
            Inertia::flash('toast', ['type' => 'success', 'message' => 'Saved to wishlist.']);
        }

        return back();
    }

    private function customer(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(403);
        }

        return $user;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => ['nullable', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'line1' => ['required', 'string', 'max:180'],
            'line2' => ['nullable', 'string', 'max:180'],
            'city' => ['required', 'string', 'max:80'],
            'state' => ['required', 'string', 'max:80'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:80'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function orderCard(Order $order): array
    {
        return [
            'id' => $order->id,
            'number' => $order->order_number,
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'total' => $order->total,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'placed' => $order->created_at?->format('j M Y'),
        ];
    }
}
