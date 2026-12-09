<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\CatalogCollection;
use App\Models\ContentPage;
use App\Models\Product;
use App\Services\SettingsStore;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SettingsStore $settings): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('products.index'), 'priority' => '0.9'],
            ['loc' => route('collections.index'), 'priority' => '0.8'],
            ['loc' => route('blog.index'), 'priority' => '0.6'],
            ['loc' => route('bulk.index'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.5'],
        ]);

        Product::query()->where('is_active', true)->select(['slug', 'updated_at'])->orderBy('id')->each(function (Product $product) use ($urls): void {
            $urls->push([
                'loc' => route('products.show', $product),
                'lastmod' => $product->updated_at?->toAtomString(),
                'priority' => '0.8',
            ]);
        });

        CatalogCollection::query()->where('is_active', true)->each(function (CatalogCollection $collection) use ($urls): void {
            $urls->push([
                'loc' => route('collections.show', $collection),
                'priority' => '0.7',
            ]);
        });

        ContentPage::query()->where('is_published', true)->each(function (ContentPage $page) use ($urls): void {
            $urls->push([
                'loc' => $page->type === 'post' ? route('blog.show', $page) : route('pages.show', $page),
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.5',
            ]);
        });

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(SettingsStore $settings): Response
    {
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /account',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /wishlist',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ]);

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
