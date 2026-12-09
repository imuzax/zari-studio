<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\CatalogCollection;
use App\Models\Category;
use App\Models\ContentPage;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\SettingsStore;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaisonCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SettingsStore::class);
        $settings->put(SettingsStore::defaults());

        DB::table('reviews')->delete();
        DB::table('wishlists')->delete();
        DB::table('collection_product')->delete();
        DB::table('product_images')->delete();
        DB::table('product_variants')->delete();
        DB::table('order_items')->update(['product_id' => null, 'variant_id' => null]);
        DB::table('reels')->update(['product_id' => null]);
        DB::table('products')->delete();
        DB::table('collections')->delete();
        DB::table('categories')->delete();
        DB::table('brands')->delete();
        DB::table('banners')->delete();
        DB::table('coupons')->delete();
        DB::table('pages')->delete();

        if (! User::query()->where('email', 'admin@nexus.test')->exists()) {
            User::factory()->create([
                'name' => 'Maison Admin',
                'email' => 'admin@nexus.test',
                'phone' => '4155550198',
                'role' => 'admin',
            ]);
            User::factory()->create([
                'name' => 'Maison Staff',
                'email' => 'staff@nexus.test',
                'role' => 'staff',
            ]);
            User::factory()->create([
                'name' => 'Claire Martin',
                'email' => 'customer@nexus.test',
                'phone' => '4155550101',
                'role' => 'customer',
            ]);
        }

        $brand = Brand::query()->create([
            'name' => 'Maison Claire',
            'slug' => 'maison-claire',
            'description' => 'Everyday pieces with a quieter cut.',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 0,
        ]);

        $categories = [
            ['Women', 'women', 'dress.jpg'],
            ['Men', 'men', 'man.jpg'],
            ['Shoes', 'shoes', 'sneakers.jpg'],
            ['Bags', 'bags', 'bag.jpg'],
            ['Accessories', 'accessories', 'necklace.jpg'],
            ['Home Decor', 'home-decor', 'candle.jpg'],
        ];

        $categoryIds = [];

        foreach ($categories as $index => [$name, $slug, $image]) {
            $category = Category::query()->create([
                'name' => $name,
                'slug' => $slug,
                'image' => 'images/catalog/'.$image,
                'description' => $name.' from the current edit.',
                'is_active' => true,
                'sort_order' => $index,
                'meta_title' => $name.' | Maison Claire+',
                'meta_description' => 'Shop '.$name.' at Maison Claire+.',
            ]);
            $categoryIds[$slug] = $category->id;
        }

        $products = [
            ['Linen Green Jumpsuit', 'women', 'dress.jpg', 110, null, true, 'A clean jumpsuit for warm days.'],
            ['Delicate Gold Necklace Set', 'accessories', 'necklace.jpg', 65, 80, true, 'Two fine chains, one small pendant.'],
            ['Brushed Leather Handle Bag', 'bags', 'bag.jpg', 195, null, true, 'Structured leather with a short handle.'],
            ['Platform Sneakers', 'shoes', 'sneakers.jpg', 90, null, true, 'A low platform in warm beige.'],
            ['Cashmere Blend Cardigan', 'women', 'cardigan.jpg', 89.99, null, false, 'Soft blush knit, easy over a tee.'],
            ['Silk Scarf', 'accessories', 'scarf.jpg', 65, null, false, 'A light square for the neck or the bag.'],
            ['Long Trench Skirt', 'women', 'pants.jpg', 59.99, 79, false, 'Olive, fluid, and cut to move.'],
            ['Wool Coat', 'women', 'coat.jpg', 189.99, null, false, 'Camel wool with a clean shoulder.'],
            ['Tailored Navy Blazer', 'men', 'man.jpg', 165, null, false, 'A sharp blazer for the week.'],
            ['Sage Trench Coat', 'women', 'trench.jpg', 220, null, true, 'The coat from the season campaign.'],
        ];

        $saved = [];

        foreach ($products as $index => [$name, $category, $image, $price, $compare, $featured, $short]) {
            $product = Product::query()->create([
                'category_id' => $categoryIds[$category],
                'brand_id' => $brand->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'MC-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => $short,
                'description' => $short."\n\nCut in small runs. Easy returns within 30 days. Gift wrap is available at checkout when you want it.",
                'price' => $price,
                'compare_price' => $compare,
                'stock' => 24,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => $featured,
                'meta_title' => $name.' | Maison Claire+',
                'meta_description' => $short,
            ]);
            $product->images()->create([
                'path' => 'images/catalog/'.$image,
                'alt' => $name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            foreach (['S', 'M', 'L'] as $order => $size) {
                if (! in_array($category, ['women', 'men'], true)) {
                    break;
                }
                $product->variants()->create([
                    'sku' => $product->sku.'-'.$size,
                    'name' => $size,
                    'size' => $size,
                    'price' => $price,
                    'stock' => 8,
                    'is_active' => true,
                    'sort_order' => $order,
                ]);
            }

            $product->syncFromVariants();
            $saved[$name] = $product;
        }

        $autumn = CatalogCollection::query()->create([
            'name' => 'Autumn Essentials',
            'slug' => 'autumn-essentials',
            'type' => 'seasonal',
            'description' => 'Light fabrics. Fresh styles. Endless possibilities.',
            'image' => 'images/catalog/trench.jpg',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 0,
            'meta_title' => 'Autumn Essentials | Maison Claire+',
            'meta_description' => 'The autumn clothing edit.',
        ]);
        $autumn->products()->sync([
            $saved['Sage Trench Coat']->id => ['sort_order' => 0],
            $saved['Wool Coat']->id => ['sort_order' => 1],
            $saved['Cashmere Blend Cardigan']->id => ['sort_order' => 2],
        ]);

        $gifts = CatalogCollection::query()->create([
            'name' => 'Gift Edit',
            'slug' => 'gift-edit',
            'type' => 'curated',
            'description' => 'A small gift edit inside the shop: scarves, scent, and a bag.',
            'image' => 'images/catalog/beauty.jpg',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
            'meta_title' => 'Gift Edit | Maison Claire+',
            'meta_description' => 'Gifting is one edit inside the store, not the whole shop.',
        ]);
        $gifts->products()->sync([
            $saved['Silk Scarf']->id => ['sort_order' => 0],
            $saved['Delicate Gold Necklace Set']->id => ['sort_order' => 1],
            $saved['Brushed Leather Handle Bag']->id => ['sort_order' => 2],
        ]);

        Banner::query()->create([
            'title' => 'Curated Pieces, Timeless Beauty',
            'subtitle' => 'Maison Claire',
            'image' => 'images/catalog/trench.jpg',
            'link' => '/collections',
            'button_text' => 'Discover the Collection',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);
        Banner::query()->create([
            'title' => 'Autumn Essentials',
            'subtitle' => 'Light fabrics. Fresh styles. Endless possibilities.',
            'image' => 'images/catalog/coat.jpg',
            'link' => '/collection/autumn-essentials',
            'button_text' => 'Shop Now',
            'placement' => 'promo',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Banner::query()->create([
            'title' => 'Beauty & Scents',
            'subtitle' => 'Up to 30% off. Complete your look with the perfect details.',
            'image' => 'images/catalog/beauty.jpg',
            'link' => '/products?category=home-decor',
            'button_text' => 'Shop Now',
            'placement' => 'mid',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Coupon::query()->create([
            'code' => 'MAISON15',
            'type' => 'percent',
            'value' => 15,
            'min_order' => 50,
            'is_active' => true,
            'description' => '15% off your first order.',
        ]);

        Review::query()->create([
            'product_id' => $saved['Linen Green Jumpsuit']->id,
            'name' => 'Amelia R.',
            'email' => 'amelia@example.com',
            'rating' => 5,
            'title' => 'Exactly the cut',
            'body' => 'The linen sits clean and the colour is true to the photo.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $saved['Brushed Leather Handle Bag']->id,
            'name' => 'Sofia L.',
            'email' => 'sofia@example.com',
            'rating' => 5,
            'title' => 'Daily bag',
            'body' => 'Holds more than it looks, and the leather already feels worn-in.',
            'is_approved' => true,
        ]);

        ContentPage::query()->create([
            'title' => 'About',
            'slug' => 'about',
            'type' => 'page',
            'content' => "Maison Claire+ is a clothing and lifestyle shop.\n\nWe sell dresses, tailoring, shoes, bags, and a few home pieces. Gifting is one edit in the store, not the whole brand.",
            'is_published' => true,
            'show_in_footer' => true,
            'sort_order' => 0,
            'meta_title' => 'About Maison Claire+',
            'meta_description' => 'A clothing and lifestyle shop.',
        ]);
        ContentPage::query()->create([
            'title' => 'Shipping & returns',
            'slug' => 'shipping',
            'type' => 'page',
            'content' => "Free shipping over the threshold in site settings.\n\nReturns are easy within 30 days. Unworn pieces with tags come back to the floor.",
            'is_published' => true,
            'show_in_footer' => true,
            'sort_order' => 1,
        ]);
        ContentPage::query()->create([
            'title' => 'The new season',
            'slug' => 'the-new-season',
            'type' => 'post',
            'excerpt' => 'What we kept from last autumn, and what we cut again.',
            'content' => "The trench stays. The heel got lower. The bag got quieter.\n\nNew arrivals land every Thursday.",
            'is_published' => true,
            'show_in_footer' => false,
            'sort_order' => 0,
            'meta_title' => 'The new season',
            'meta_description' => 'Notes from the current clothing edit.',
        ]);

        $settings->put([
            'homepage.config' => json_encode([
                'featured_title' => 'Best Sellers',
                'featured_subtitle' => 'The pieces customers keep coming back for.',
                'collections_title' => 'Collections',
                'spotlight_title' => 'The house',
                'reels_title' => 'In motion',
                'offer_title' => 'Offers',
                'bulk_title' => 'Wholesale',
                'bulk_copy' => 'Studios and teams can order quantities from the bulk desk.',
                'featured_product_ids' => collect($saved)->take(4)->pluck('id')->values(),
                'spotlight_brand_id' => $brand->id,
            ], JSON_THROW_ON_ERROR),
        ]);
    }
}
