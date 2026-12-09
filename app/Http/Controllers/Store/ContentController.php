<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\BulkInquiry;
use App\Models\CatalogCollection;
use App\Models\ContactMessage;
use App\Models\ContentPage;
use App\Models\Product;
use App\Support\Catalog;
use App\Support\Html;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContentController extends Controller
{
    public function collections(): Response
    {
        return Inertia::render('store/collections', [
            'collections' => CatalogCollection::query()->where('is_active', true)->orderBy('sort_order')->get()->map(fn (CatalogCollection $collection): array => $this->collectionCard($collection)),
        ]);
    }

    public function collection(CatalogCollection $collection): Response
    {
        abort_unless($collection->is_active, 404);
        $products = $collection->products()->forCards()->where('is_active', true)->get();

        return Inertia::render('store/collection', [
            'collection' => [
                ...$this->collectionCard($collection),
                'description' => $collection->description,
                'banner' => Media::url($collection->banner_image ?: $collection->image),
                'meta_title' => $collection->meta_title,
                'meta_description' => $collection->meta_description,
                'meta_keywords' => $collection->meta_keywords,
            ],
            'products' => $products->map(fn (Product $product): array => Catalog::card($product))->values(),
        ]);
    }

    public function blog(): Response
    {
        return Inertia::render('store/blog', [
            'posts' => ContentPage::query()->where('type', 'post')->where('is_published', true)->latest()->get()->map(fn (ContentPage $page): array => [
                'title' => $page->title,
                'slug' => $page->slug,
                'excerpt' => $page->excerpt ?: Html::plain($page->content),
                'date' => $page->created_at?->format('j M Y'),
            ]),
        ]);
    }

    public function page(Request $request, ContentPage $page): Response
    {
        abort_unless($page->is_published, 404);
        abort_if($request->routeIs('blog.show') && $page->type !== 'post', 404);
        abort_if($request->routeIs('pages.show') && $page->type !== 'page', 404);

        return Inertia::render('store/page', [
            'page' => [
                'title' => $page->title,
                'slug' => $page->slug,
                'type' => $page->type,
                'content' => Html::clean($page->content),
                'meta_title' => $page->meta_title,
                'meta_description' => $page->meta_description,
                'meta_keywords' => $page->meta_keywords,
                'date' => $page->created_at?->format('j M Y'),
            ],
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('store/contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::query()->create($data);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Message received. We will reply shortly.']);

        return back();
    }

    public function bulk(): Response
    {
        return Inertia::render('store/bulk');
    }

    public function sendBulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'product_interest' => ['nullable', 'string', 'max:180'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        BulkInquiry::query()->create($data);
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Inquiry sent. Our desk will write back.']);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function collectionCard(CatalogCollection $collection): array
    {
        return [
            'name' => $collection->name,
            'slug' => $collection->slug,
            'type' => $collection->type,
            'description' => $collection->description,
            'image' => Media::url($collection->image ?: $collection->banner_image),
        ];
    }
}
