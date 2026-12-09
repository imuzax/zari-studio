<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Reel;
use App\Models\Review;
use App\Services\SettingsStore;
use App\Support\Catalog;
use App\Support\Html;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function __construct(private readonly SettingsStore $settings) {}

    public function index(Request $request): Response
    {
        $query = Product::query()->forCards()->where('is_active', true);

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(function ($builder) use ($term): void {
                $builder->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('short_description', 'like', $term);
            });
        }

        $activeCategory = null;

        if ($request->filled('category')) {
            $category = Category::query()->with('parent')->where('slug', $request->string('category')->toString())->first();

            if ($category instanceof Category) {
                $ids = [$category->id];
                $childIds = Category::query()->where('parent_id', $category->id)->pluck('id')->all();
                $ids = array_merge($ids, $childIds);

                if ($childIds !== []) {
                    $ids = array_merge($ids, Category::query()->whereIn('parent_id', $childIds)->pluck('id')->all());
                }

                $query->whereIn('category_id', $ids);
                $branch = $category->parent ?? $category;
                $activeCategory = [
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'parent' => $category->parent ? ['name' => $category->parent->name, 'slug' => $category->parent->slug] : null,
                    'children' => $branch->children()->where('is_active', true)->orderBy('sort_order')->get(['name', 'slug'])->map(fn (Category $child): array => [
                        'name' => $child->name,
                        'slug' => $child->slug,
                    ])->values(),
                ];
            }
        }

        $gender = $request->string('gender')->toString();

        if (in_array($gender, ['women', 'men'], true)) {
            $query->whereIn('gender', [$gender, 'unisex']);
        }

        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($builder) => $builder->where('slug', $request->string('brand')->toString()));
        }

        if ($request->filled('min')) {
            $query->where('price', '>=', $request->integer('min'));
        }

        if ($request->filled('max')) {
            $query->where('price', '<=', $request->integer('max'));
        }

        if ($request->boolean('stock')) {
            $query->where(function ($builder): void {
                $builder->where('track_stock', false)->orWhere('stock', '>', 0);
            });
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            'featured' => $query->orderByDesc('is_featured')->latest(),
            'newest' => $query->latest(),
            default => $query->latest(),
        };

        $products = Inertia::scroll(
            $query->paginate(12)->withQueryString()->through(fn (Product $product): array => Catalog::card($product)),
        );

        return Inertia::render('store/catalog', [
            'products' => $products,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'category' => $request->string('category')->toString(),
                'gender' => in_array($gender, ['women', 'men'], true) ? $gender : '',
                'brand' => $request->string('brand')->toString(),
                'min' => $request->string('min')->toString(),
                'max' => $request->string('max')->toString(),
                'stock' => $request->boolean('stock'),
                'sort' => $request->string('sort')->toString() ?: 'newest',
            ],
            'activeCategory' => $activeCategory,
            'categories' => Category::query()
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($builder) => $builder->where('is_active', true)->orderBy('sort_order')])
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
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(['name', 'slug']),
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'brand',
            'category.parent',
            'images',
            'variants' => fn ($query) => $query->where('is_active', true),
            'reviews' => fn ($query) => $query->where('is_approved', true)->latest(),
        ]);
        $product->loadAvg('approvedReviews', 'rating');
        $product->loadCount('approvedReviews');

        $category = $product->category;
        $department = $category?->parent ?? $category;
        $departmentIds = $department instanceof Category
            ? Category::query()->where('parent_id', $department->id)->pluck('id')->push($department->id)->all()
            : [$product->category_id];

        $also = Product::query()->forCards()
            ->where('is_active', true)
            ->whereIn('category_id', $departmentIds)
            ->whereKeyNot($product->id)
            ->limit(4)
            ->get();

        $exclude = $also->pluck('id')->push($product->id)->all();

        $similar = Product::query()->forCards()
            ->where('is_active', true)
            ->when($product->brand_id !== null, fn ($query) => $query->where('brand_id', $product->brand_id))
            ->whereNotIn('id', $exclude)
            ->limit(4)
            ->get();

        if ($similar->count() < 4) {
            $similar = $similar->concat(
                Product::query()->forCards()
                    ->where('is_active', true)
                    ->whereNotIn('id', [...$exclude, ...$similar->pluck('id')->all()])
                    ->latest()
                    ->limit(4 - $similar->count())
                    ->get(),
            );
        }

        return Inertia::render('store/product', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'short_description' => $product->short_description,
                'description' => Html::clean($product->description),
                'price' => $product->price,
                'compare_price' => $product->compare_price,
                'stock' => $product->stock,
                'track_stock' => $product->track_stock,
                'in_stock' => $product->isInStock(),
                'is_returnable' => $product->is_returnable,
                'return_note' => $this->returnNote($product),
                'brand' => $product->brand ? ['name' => $product->brand->name, 'slug' => $product->brand->slug] : null,
                'category' => $category ? ['name' => $category->name, 'slug' => $category->slug] : null,
                'department' => $department instanceof Category ? ['name' => $department->name, 'slug' => $department->slug] : null,
                'images' => $this->gallery($product),
                'video' => $this->video($product),
                'variants' => $product->variants->map(fn ($variant): array => Catalog::variant($variant))->values(),
                'rating' => $product->approved_reviews_avg_rating !== null ? round((float) $product->approved_reviews_avg_rating, 1) : null,
                'reviews_count' => (int) $product->approved_reviews_count,
                'reviews' => $product->reviews->map(fn (Review $review): array => [
                    'name' => $review->name,
                    'rating' => $review->rating,
                    'title' => $review->title,
                    'body' => $review->body,
                    'date' => $review->created_at?->format('j M Y'),
                ])->values(),
                'meta_title' => $product->meta_title,
                'meta_description' => $product->meta_description,
                'meta_keywords' => $product->meta_keywords,
            ],
            'alsoLike' => $also->map(fn (Product $item): array => Catalog::card($item))->values(),
            'similar' => $similar->map(fn (Product $item): array => Catalog::card($item))->values(),
            'shippingFlat' => $this->settings->get('commerce.shipping_flat', '99'),
        ]);
    }

    /**
     * @return list<array{url: string|null, alt: string}>
     */
    private function gallery(Product $product): array
    {
        $images = [];

        foreach ($product->images as $image) {
            $images[] = [
                'url' => Media::url($image->path),
                'alt' => $image->alt !== '' ? $image->alt : $product->name,
            ];
        }

        $slug = $product->category?->parent?->slug ?? $product->category?->slug;
        $lifestyle = match ($slug) {
            'bedding', 'kids' => 'images/catalog/room-bedroom.jpg',
            'kitchen', 'dining' => 'images/catalog/room-kitchen.jpg',
            'bath' => 'images/catalog/room-bath.jpg',
            'garden' => 'images/catalog/room-garden.jpg',
            default => null,
        };

        if (is_string($lifestyle) && is_file(public_path($lifestyle))) {
            $lifestyleUrl = Media::url($lifestyle);

            if ($lifestyleUrl !== null && ! in_array($lifestyleUrl, array_column($images, 'url'), true)) {
                $images[] = [
                    'url' => $lifestyleUrl,
                    'alt' => $product->name.' in a room',
                ];
            }
        }

        return $images;
    }

    /**
     * @return array{title: string, caption: string|null, embed_url: string}|null
     */
    private function video(Product $product): ?array
    {
        $reel = Reel::query()->where('is_active', true)->where('product_id', $product->id)->orderBy('sort_order')->first();
        $haystack = strtolower($product->name.' '.($product->category?->slug ?? '').' '.($product->category?->name ?? ''));

        if (! $reel instanceof Reel && (str_contains($haystack, 'lamp') || str_contains($haystack, 'light'))) {
            $reel = Reel::query()->where('is_active', true)->where('title', 'like', '%lamp%')->orderBy('sort_order')->first();
        }

        if (! $reel instanceof Reel) {
            $reel = Reel::query()->where('is_active', true)->orderBy('sort_order')->first();
        }

        if (! $reel instanceof Reel) {
            return null;
        }

        return [
            'title' => $reel->title,
            'caption' => $reel->caption,
            'embed_url' => $reel->embedUrl(),
        ];
    }

    private function returnNote(Product $product): string
    {
        if ($product->is_returnable) {
            return 'Send it back unworn, tag still on, within 7 days. We arrange the pickup. Plate that has been worn cannot come back.';
        }

        return 'This piece is final sale. We cannot take it back once it ships.';
    }

    public function review(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Review::query()->create([
            ...$data,
            'product_id' => $product->id,
            'user_id' => $request->user()?->id,
            'is_approved' => false,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Review sent for approval.']);

        return back();
    }
}
