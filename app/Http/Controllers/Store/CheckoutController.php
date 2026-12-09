<?php

namespace App\Http\Controllers\Store;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\SettingsStore;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create(Request $request, CartService $cart, SettingsStore $settings): Response|RedirectResponse
    {
        $summary = $cart->summary();

        if ($summary['items'] === []) {
            return to_route('cart.index');
        }

        $user = $request->user();

        return Inertia::render('store/checkout', [
            'cart' => $summary,
            'addresses' => $user?->addresses()->latest()->get() ?? [],
            'payment' => [
                'cod' => $settings->get('commerce.cod_enabled') === '1',
                'upi_id' => $settings->get('commerce.upi_id'),
                'bank_details' => $settings->get('commerce.bank_details'),
            ],
            'customer' => [
                'name' => $user instanceof User ? $user->name : '',
                'email' => $user instanceof User ? $user->email : '',
                'phone' => $user instanceof User ? (string) $user->phone : '',
            ],
        ]);
    }

    public function store(Request $request, CheckoutService $checkout, SettingsStore $settings): RedirectResponse
    {
        $methods = [PaymentMethod::Upi->value, PaymentMethod::Bank->value];

        if ($settings->get('commerce.cod_enabled') === '1') {
            $methods[] = PaymentMethod::Cod->value;
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_line1' => ['required', 'string', 'max:180'],
            'shipping_line2' => ['nullable', 'string', 'max:180'],
            'shipping_city' => ['required', 'string', 'max:80'],
            'shipping_state' => ['required', 'string', 'max:80'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['nullable', 'string', 'max:80'],
            'payment_method' => ['required', Rule::in($methods)],
            'notes' => ['nullable', 'string', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        try {
            $order = $checkout->place($data, $request->user());
        } catch (RuntimeException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back()->withInput();
        }

        $user = $request->user();

        if ($user && $request->boolean('save_address')) {
            $user->addresses()->create([
                'label' => 'Delivery',
                'name' => $data['shipping_name'],
                'phone' => $data['shipping_phone'],
                'line1' => $data['shipping_line1'],
                'line2' => $data['shipping_line2'] ?? null,
                'city' => $data['shipping_city'],
                'state' => $data['shipping_state'],
                'postal_code' => $data['shipping_postal_code'],
                'country' => $data['shipping_country'] ?? 'India',
                'is_default' => $user->addresses()->doesntExist(),
            ]);
        }

        return redirect()->signedRoute('checkout.success', $order);
    }

    public function success(Order $order, SettingsStore $settings): Response
    {
        $order->load('items');

        return Inertia::render('store/success', [
            'order' => [
                'number' => $order->order_number,
                'total' => $order->total,
                'payment_method' => $order->payment_method,
                'email' => $order->email,
                'items' => $order->items->map(fn ($item): array => [
                    'name' => $item->name,
                    'variant' => $item->variant_label,
                    'quantity' => $item->quantity,
                    'total' => $item->total,
                    'image' => Media::url($item->image),
                ]),
            ],
            'payment' => [
                'upi_id' => $settings->get('commerce.upi_id'),
                'bank_details' => $settings->get('commerce.bank_details'),
            ],
        ]);
    }
}
