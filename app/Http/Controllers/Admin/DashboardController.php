<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BulkInquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Support\Money;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $paid = Order::query()->where('status', '!=', 'cancelled');

        return Inertia::render('admin/dashboard', [
            'stats' => [
                'revenue' => Money::string(Money::cents((string) $paid->sum('total'))),
                'orders' => Order::query()->count(),
                'pending' => Order::query()->where('status', 'pending')->count(),
                'customers' => User::query()->where('role', 'customer')->count(),
                'inquiries' => BulkInquiry::query()->where('status', 'new')->count(),
                'reviews' => Review::query()->where('is_approved', false)->count(),
            ],
            'recentOrders' => Order::query()->latest()->limit(8)->get()->map(fn (Order $order): array => [
                'id' => $order->id,
                'number' => $order->order_number,
                'customer' => $order->customer_name,
                'total' => $order->total,
                'status' => $order->status,
                'status_label' => $order->statusLabel(),
                'placed' => $order->created_at?->format('j M Y'),
            ]),
            'lowStock' => Product::query()
                ->where('track_stock', true)
                ->where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->orderBy('stock')
                ->limit(6)
                ->get(['id', 'name', 'stock', 'sku']),
        ]);
    }
}
