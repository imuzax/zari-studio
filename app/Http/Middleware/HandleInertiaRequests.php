<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\ContentPage;
use App\Services\CartService;
use App\Services\SettingsStore;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * @var string
     */
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $settings = app(SettingsStore::class);
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => $settings->get('general.site_name', config('app.name')),
            'auth' => [
                'user' => $user,
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'store' => fn (): array => $settings->public(),
            'cartCount' => fn (): int => app(CartService::class)->count(),
            'bag' => function (): array {
                $cart = app(CartService::class);
                $count = $cart->count();

                if ($count === 0) {
                    return ['count' => 0, 'total' => '0.00'];
                }

                $summary = $cart->summary();

                return [
                    'count' => (int) $summary['count'],
                    'total' => (string) $summary['total'],
                ];
            },
            'wishlistCount' => fn (): int => $user ? $user->wishlists()->count() : 0,
            'navCategories' => fn () => Category::query()
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Category $category): array => [
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'children' => $category->children->map(fn (Category $child): array => [
                        'name' => $child->name,
                        'slug' => $child->slug,
                    ])->values(),
                ]),
            'footerPages' => fn () => ContentPage::query()
                ->where('is_published', true)
                ->where('show_in_footer', true)
                ->orderBy('sort_order')
                ->get(['title', 'slug', 'type']),
        ];
    }
}
