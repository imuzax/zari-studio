<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\CatalogCollection;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Reel;
use App\Models\Review;
use App\Services\SettingsStore;
use App\Support\Catalog;
use App\Support\Media;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(SettingsStore $settings): Response
    {
        $home = $settings->homepage();
        $featuredIds = [];
        $rawIds = $home['featured_product_ids'] ?? null;

        if (is_array($rawIds)) {
            foreach ($rawIds as $id) {
                if (is_numeric($id) && (int) $id > 0) {
                    $featuredIds[] = (int) $id;
                }
            }
        }

        $featuredQuery = Product::query()->forCards()->where('is_active', true);

        if ($featuredIds !== []) {
            $order = array_flip($featuredIds);
            $featured = $featuredQuery->whereIn('id', $featuredIds)->get()
                ->sortBy(fn (Product $product): int => $order[$product->id] ?? PHP_INT_MAX)
                ->values();
        } else {
            $featured = $featuredQuery->where('is_featured', true)->latest()->limit(8)->get();
        }

        $offers = Product::query()->forCards()
            ->where('is_active', true)
            ->whereNotNull('compare_price')
            ->whereColumn('compare_price', '>', 'price')
            ->when($featured->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $featured->pluck('id')))
            ->latest()
            ->limit(8)
            ->get();

        $brand = null;

        if (! empty($home['spotlight_brand_id'])) {
            $brand = Brand::query()->whereKey($home['spotlight_brand_id'])->where('is_active', true)->first();
        }

        $brand ??= Brand::query()->where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->first();

        return Inertia::render('store/home', [
            'banners' => Banner::query()->orderBy('sort_order')->get()->filter->isLive()->where('placement', 'hero')->values()->map(fn (Banner $banner): array => [
                'id' => $banner->id,
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'image' => Media::url($banner->image),
                'link' => $banner->link,
                'button_text' => $banner->button_text,
                'offer_code' => $banner->offer_code,
                'effects' => is_array($banner->effects) ? $banner->effects : [],
            ]),
            'coupons' => Coupon::query()->where('is_active', true)->orderBy('code')->get()->filter(function (Coupon $coupon): bool {
                if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
                    return false;
                }

                return ! ($coupon->ends_at && $coupon->ends_at->isPast());
            })->map(fn (Coupon $coupon): array => [
                'code' => $coupon->code,
                'description' => $coupon->description,
            ])->values(),
            'promo' => Banner::query()->orderBy('sort_order')->get()->filter->isLive()->where('placement', 'promo')->values()->map(fn (Banner $banner): array => [
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'image' => Media::url($banner->image),
                'link' => $banner->link,
                'button_text' => $banner->button_text,
            ])->first(),
            'featured' => $featured->map(fn (Product $product): array => Catalog::card($product))->values(),
            'newest' => Product::query()->forCards()->where('is_active', true)->orderByDesc('id')->limit(8)->get()->map(fn (Product $product): array => Catalog::card($product))->values(),
            'shopCategories' => Category::query()->where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->get()->map(fn (Category $category): array => [
                'name' => $category->name,
                'slug' => $category->slug,
                'image' => Media::url($category->image),
            ]),
            'promos' => Banner::query()->orderBy('sort_order')->get()->filter(fn (Banner $banner): bool => $banner->isLive() && in_array($banner->placement, ['promo', 'mid'], true))->values()->map(fn (Banner $banner): array => [
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'image' => Media::url($banner->image),
                'link' => $banner->link,
                'button_text' => $banner->button_text,
            ]),
            'quotes' => Review::query()->where('is_approved', true)->latest()->limit(3)->get()->map(fn (Review $review): array => [
                'name' => $review->name,
                'rating' => $review->rating,
                'body' => $review->body,
            ]),
            'festival' => $this->festival($home),
            'offers' => $offers->map(fn (Product $product): array => Catalog::card($product))->values(),
            'collections' => CatalogCollection::query()->where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->get()->map(fn (CatalogCollection $collection): array => [
                'name' => $collection->name,
                'slug' => $collection->slug,
                'type' => $collection->type,
                'description' => $collection->description,
                'image' => Media::url($collection->image ?: $collection->banner_image),
            ]),
            'brands' => Brand::query()->where('is_active', true)->orderBy('sort_order')->limit(6)->get()->map(fn (Brand $item): array => [
                'name' => $item->name,
                'slug' => $item->slug,
                'description' => $item->description,
                'logo' => Media::url($item->logo),
            ]),
            'spotlight' => $brand ? [
                'name' => $brand->name,
                'slug' => $brand->slug,
                'description' => $brand->description,
                'logo' => Media::url($brand->logo),
            ] : null,
            'reels' => Reel::query()->with('product:id,name,slug')->where('is_active', true)->orderBy('sort_order')->limit(8)->get()->map(fn (Reel $reel): array => [
                'title' => $reel->title,
                'caption' => $reel->caption,
                'embed_url' => $reel->embedUrl(),
                'thumbnail' => Media::url($reel->thumbnail),
                'product' => $reel->product ? ['name' => $reel->product->name, 'slug' => $reel->product->slug] : null,
            ]),
            'home' => $home,
        ]);
    }

    /**
     * @param  array<string, mixed>  $home
     * @return array<string, mixed>|null
     */
    private function festival(array $home): ?array
    {
        $enabled = $home['festival_enabled'] ?? true;

        if ($enabled === false || $enabled === 0 || $enabled === '0') {
            return null;
        }

        $collectionId = $home['festival_collection_id'] ?? null;
        $collection = is_numeric($collectionId)
            ? CatalogCollection::query()->whereKey((int) $collectionId)->where('is_active', true)->first()
            : CatalogCollection::query()->where('slug', 'festive-edit')->where('is_active', true)->first();

        if (! $collection instanceof CatalogCollection) {
            return null;
        }

        $effects = $home['festival_effects'] ?? ['lights', 'diyas', 'petals'];

        return [
            'title' => is_string($home['festival_title'] ?? null) ? $home['festival_title'] : 'Festival edit',
            'subtitle' => is_string($home['festival_subtitle'] ?? null) ? $home['festival_subtitle'] : '',
            'effects' => is_array($effects) ? array_values(array_filter($effects, 'is_string')) : [],
            'products' => $collection->products()->forCards()->where('products.is_active', true)->limit(4)->get()
                ->map(fn (Product $product): array => Catalog::card($product))
                ->values(),
        ];
    }
}
