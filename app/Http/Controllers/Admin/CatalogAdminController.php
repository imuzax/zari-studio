<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CatalogCollection;
use App\Models\Category;
use App\Models\Product;
use App\Support\Media;
use App\Support\Slugs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogAdminController extends Controller
{
    public function categories(): Response
    {
        return Inertia::render('admin/categories/index', [
            'categories' => Category::query()->withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $this->categoryData($request);
        $category = Category::query()->create($data);
        $this->saveImage($request, $category, 'image');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Category saved.']);

        return back();
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->categoryData($request, $category));
        $this->saveImage($request, $category, 'image');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Category updated.']);

        return back();
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'Move products out of this category first.']);

            return back();
        }

        Media::delete($category->image);
        $category->delete();

        return back();
    }

    public function brands(): Response
    {
        return Inertia::render('admin/brands/index', [
            'brands' => Brand::query()->withCount('products')->orderBy('sort_order')->get()->map(fn (Brand $brand): array => [
                ...$brand->toArray(),
                'logo_url' => Media::url($brand->logo),
            ]),
        ]);
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $brand = Brand::query()->create($this->brandData($request));
        $this->saveImage($request, $brand, 'logo', 'brands');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Brand saved.']);

        return back();
    }

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->brandData($request, $brand));
        $this->saveImage($request, $brand, 'logo', 'brands');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Brand updated.']);

        return back();
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'This brand still has products.']);

            return back();
        }

        Media::delete($brand->logo);
        $brand->delete();

        return back();
    }

    public function collections(): Response
    {
        return Inertia::render('admin/collections/index', [
            'collections' => CatalogCollection::query()->withCount('products')->orderBy('sort_order')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeCollection(Request $request): RedirectResponse
    {
        $collection = CatalogCollection::query()->create($this->collectionData($request));
        $this->syncCollectionProducts($collection, $request);
        $this->saveImage($request, $collection, 'image', 'collections');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Collection saved.']);

        return back();
    }

    public function updateCollection(Request $request, CatalogCollection $collection): RedirectResponse
    {
        $collection->update($this->collectionData($request, $collection));
        $this->syncCollectionProducts($collection, $request);
        $this->saveImage($request, $collection, 'image', 'collections');
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Collection updated.']);

        return back();
    }

    public function destroyCollection(CatalogCollection $collection): RedirectResponse
    {
        Media::delete($collection->image);
        $collection->delete();

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function categoryData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => Slugs::unique(Category::class, $data['name'], $category?->id),
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function brandData(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => Slugs::unique(Brand::class, $data['name'], $brand?->id),
            'description' => $data['description'] ?? null,
            'website' => $data['website'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function collectionData(Request $request, ?CatalogCollection $collection = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'type' => ['required', 'in:festival,seasonal,curated'],
            'description' => ['nullable', 'string', 'max:3000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => Slugs::unique(CatalogCollection::class, $data['name'], $collection?->id),
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'meta_title' => $data['meta_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
        ];
    }

    private function syncCollectionProducts(CatalogCollection $collection, Request $request): void
    {
        $ids = $request->input('product_ids', []);

        if (! is_array($ids)) {
            return;
        }

        $sync = [];

        foreach (array_values($ids) as $index => $id) {
            $sync[(int) $id] = ['sort_order' => $index];
        }

        $collection->products()->sync($sync);
    }

    private function saveImage(Request $request, Category|Brand|CatalogCollection $model, string $field, string $directory = 'categories'): void
    {
        if (! $request->hasFile($field)) {
            return;
        }

        $current = $model->getAttribute($field);
        Media::delete(is_string($current) ? $current : null);
        $file = $request->file($field);

        if ($file) {
            $model->setAttribute($field, Media::store($file, $directory));
            $model->save();
        }
    }
}
