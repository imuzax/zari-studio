<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\SettingsStore;
use App\Support\Media;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class SalesController extends Controller
{
    public function orders(Request $request): Response
    {
        $orders = Order::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn ($inner) => $inner->where('order_number', 'like', $term)->orWhere('customer_name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Order $order): array => [
                'id' => $order->id,
                'number' => $order->order_number,
                'customer' => $order->customer_name,
                'total' => $order->total,
                'status' => $order->status,
                'status_label' => $order->statusLabel(),
                'payment_status' => $order->payment_status,
                'placed' => $order->created_at?->format('j M Y, g:i A'),
            ]);

        return Inertia::render('admin/orders/index', [
            'orders' => $orders,
            'statuses' => collect(OrderStatus::cases())->map(fn (OrderStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
            'filters' => [
                'q' => $request->string('q')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function showOrder(Order $order, SettingsStore $settings): Response
    {
        $order->load('items');
        $message = WhatsApp::orderStatusMessage($order, $settings->get('general.site_name'));

        return Inertia::render('admin/orders/show', [
            'order' => [
                'id' => $order->id,
                'number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->statusLabel(),
                'customer_name' => $order->customer_name,
                'email' => $order->email,
                'phone' => $order->phone,
                'address' => [
                    'name' => $order->shipping_name,
                    'phone' => $order->shipping_phone,
                    'line1' => $order->shipping_line1,
                    'line2' => $order->shipping_line2,
                    'city' => $order->shipping_city,
                    'state' => $order->shipping_state,
                    'postal_code' => $order->shipping_postal_code,
                    'country' => $order->shipping_country,
                ],
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'shipping' => $order->shipping_amount,
                'tax' => $order->tax_amount,
                'total' => $order->total,
                'coupon_code' => $order->coupon_code,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status,
                'notes' => $order->notes,
                'admin_note' => $order->admin_note,
                'status_note' => $order->status_note,
                'tracking_number' => $order->tracking_number,
                'tracking_url' => $order->tracking_url,
                'placed' => $order->created_at?->format('j M Y, g:i A'),
                'items' => $order->items->map(fn ($item): array => [
                    'name' => $item->name,
                    'sku' => $item->sku,
                    'variant' => $item->variant_label,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                    'image' => Media::url($item->image),
                ]),
            ],
            'statuses' => collect(OrderStatus::cases())->map(fn (OrderStatus $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
            'whatsapp' => WhatsApp::link($order->phone, $message),
            'message' => $message,
        ]);
    }

    public function updateOrder(Request $request, Order $order, CheckoutService $checkout): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(OrderStatus::values())],
            'payment_status' => ['required', 'in:unpaid,paid,refunded'],
            'status_note' => ['nullable', 'string', 'max:500'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'tracking_url' => ['nullable', 'url', 'max:255'],
        ]);

        $previous = $order->status;
        $order->fill($data);

        if ($data['status'] === OrderStatus::Cancelled->value && $previous !== OrderStatus::Cancelled->value) {
            $order->status = OrderStatus::Cancelled->value;
            $order->save();
            $checkout->restoreStock($order);
        } else {
            $order->save();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Order updated.']);

        return back();
    }

    public function customers(Request $request): Response
    {
        $customers = User::query()
            ->where('role', UserRole::Customer->value)
            ->withCount('orders')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/customers/index', [
            'customers' => $customers,
            'q' => $request->string('q')->toString(),
        ]);
    }

    public function showCustomer(User $user): Response
    {
        abort_unless($user->role === UserRole::Customer->value, 404);

        return Inertia::render('admin/customers/show', [
            'customer' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'joined' => $user->created_at?->format('j M Y'),
                'orders' => $user->orders()->latest()->get()->map(fn (Order $order): array => [
                    'id' => $order->id,
                    'number' => $order->order_number,
                    'total' => $order->total,
                    'status_label' => $order->statusLabel(),
                    'placed' => $order->created_at?->format('j M Y'),
                ]),
                'addresses' => $user->addresses()->get(),
            ],
        ]);
    }

    public function users(): Response
    {
        return Inertia::render('admin/users/index', [
            'users' => User::query()->whereIn('role', [UserRole::Admin->value, UserRole::Staff->value])->orderBy('name')->get(['id', 'name', 'email', 'role', 'phone']),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in([UserRole::Admin->value, UserRole::Staff->value])],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        User::query()->create([
            ...$data,
            'email_verified_at' => now(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Team member added.']);

        return back();
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isStaffMember(), 404);

        $data = $request->validate([
            'role' => ['required', Rule::in([UserRole::Admin->value, UserRole::Staff->value])],
        ]);

        if ($user->isAdmin() && $data['role'] !== UserRole::Admin->value) {
            $admins = User::query()->where('role', UserRole::Admin->value)->count();

            if ($admins < 2) {
                Inertia::flash('toast', ['type' => 'error', 'message' => 'Keep at least one admin.']);

                return back();
            }
        }

        $user->role = $data['role'];
        $user->save();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Role updated.']);

        return back();
    }
}
