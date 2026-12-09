<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Support\Catalog;
use App\Support\Media;
use App\Support\Slugs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $products = Product::query()
            ->with(['category:id,name', 'brand:id,name', 'images'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('sku', 'like', $term));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => $product->price,
                'stock' => $product->stock,
                'is_active' => $product->is_active,
                'is_featured' => $product->is_featured,
                'category' => $product->category?->name,
                'image' => Media::url($product->images->first()?->path),
            ]);

        return Inertia::render('admin/products/index', [
            'products' => $products,
            'q' => $request->string('q')->toString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/products/form', [
            'product' => null,
            ...$this->options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::query()->create($this->validated($request));
        $this->syncVariants($product, $request->input('variants', []));
        $product->syncFromVariants();
        $this->storeImages($product, $request);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Product created.']);

        return to_route('admin.products.edit', $product);
    }

    public function edit(Product $product): Response
    {
        $product->load(['variants', 'images']);

        return Inertia::render('admin/products/form', [
            'product' => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'brand_id' => $product->brand_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'short_description' => $product->short_description,
                'description' => $product->description,
                'price' => $product->price,
                'compare_price' => $product->compare_price,
                'stock' => $product->stock,
                'track_stock' => $product->track_stock,
                'low_stock_threshold' => $product->low_stock_threshold,
                'is_active' => $product->is_active,
                'is_featured' => $product->is_featured,
                'is_returnable' => $product->is_returnable,
                'gender' => $product->gender ?: 'women',
                'meta_title' => $product->meta_title,
                'meta_description' => $product->meta_description,
                'meta_keywords' => $product->meta_keywords,
                'variants' => $product->variants->map(fn (ProductVariant $variant): array => Catalog::variant($variant))->values(),
                'images' => $product->images->map(fn (ProductImage $image): array => [
                    'id' => $image->id,
                    'url' => Media::url($image->path),
                    'alt' => $image->alt,
                    'is_primary' => $image->is_primary,
                ])->values(),
            ],
            ...$this->options(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));
        $this->removeImages($product, $request->input('remove_image_ids', []));
        $this->syncVariants($product, $request->input('variants', []));
        $product->syncFromVariants();
        $this->storeImages($product, $request);
        $this->ensurePrimary($product);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Product updated.']);

        return back();
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->images->each(fn (ProductImage $image) => Media::delete($image->path));
        $product->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Product moved to trash.']);

        return to_route('admin.products.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->id)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'gender' => ['nullable', 'string', 'in:women,men,unisex'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.sku' => ['nullable', 'string', 'max:80'],
            'variants.*.size' => ['nullable', 'string', 'max:40'],
            'variants.*.color' => ['nullable', 'string', 'max:40'],
            'variants.*.color_hex' => ['nullable', 'string', 'max:7'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image_ids' => ['nullable', 'array'],
        ]);

        return [
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?: null,
            'name' => $data['name'],
            'slug' => Slugs::unique(Product::class, ($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name'], $product?->id),
            'sku' => ($data['sku'] ?? '') !== '' ? $data['sku'] : null,
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'compare_price' => ($data['compare_price'] ?? '') !== '' ? $data['compare_price'] : null,
            'stock' => (int) ($data['stock'] ?? 0),
            'track_stock' => $request->boolean('track_stock'),
            'low_stock_threshold' => (int) ($data['low_stock_threshold'] ?? 5),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'is_returnable' => $request->boolean('is_returnable'),
            'gender' => $data['gender'] ?? 'women',
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
        ];
    }

    private function syncVariants(Product $product, mixed $rows): void
    {
        if (! is_array($rows)) {
            return;
        }

        $kept = [];

        foreach (array_values($rows) as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $size = trim((string) ($row['size'] ?? ''));
            $color = trim((string) ($row['color'] ?? ''));
            $sku = trim((string) ($row['sku'] ?? ''));

            if ($size === '' && $color === '' && $sku === '') {
                continue;
            }

            $label = implode(' / ', array_filter([$color, $size]));
            $payload = [
                'sku' => $sku !== '' ? $sku : null,
                'name' => $label !== '' ? $label : 'Option',
                'size' => $size !== '' ? $size : null,
                'color' => $color !== '' ? $color : null,
                'color_hex' => ($row['color_hex'] ?? '') !== '' ? $row['color_hex'] : null,
                'price' => ($row['price'] ?? '') !== '' ? $row['price'] : null,
                'stock' => (int) ($row['stock'] ?? 0),
                'is_active' => filter_var($row['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => $index,
            ];

            $id = (int) ($row['id'] ?? 0);
            $variant = $id > 0 ? $product->variants()->whereKey($id)->first() : null;

            if ($variant) {
                $variant->update($payload);
            } else {
                $variant = $product->variants()->create($payload);
            }

            $kept[] = $variant->id;
        }

        $product->variants()->whereNotIn('id', $kept ?: [0])->delete();
    }

    private function storeImages(Product $product, Request $request): void
    {
        $files = $request->file('images', []);

        if (! is_array($files)) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $order = (int) $product->images()->max('sort_order');

        foreach ($files as $file) {
            $order++;
            $product->images()->create([
                'path' => Media::store($file, 'products'),
                'alt' => $product->name,
                'sort_order' => $order,
                'is_primary' => ! $hasPrimary,
            ]);
            $hasPrimary = true;
        }
    }

    private function removeImages(Product $product, mixed $ids): void
    {
        if (! is_array($ids)) {
            return;
        }

        $product->images()->whereIn('id', $ids)->get()->each(function (ProductImage $image): void {
            Media::delete($image->path);
            $image->delete();
        });
    }

    private function ensurePrimary(Product $product): void
    {
        if ($product->images()->where('is_primary', true)->exists()) {
            return;
        }

        $first = $product->images()->first();
        $first?->update(['is_primary' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function options(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'brands' => Brand::query()->orderBy('name')->get(['id', 'name']),
        ];
    }
}
