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
use RuntimeException;

class NeevCatalogSeeder extends Seeder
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
                'name' => 'Neev Admin',
                'email' => 'admin@nexus.test',
                'phone' => '91141550198',
                'role' => 'admin',
            ]);
            User::factory()->create([
                'name' => 'Neev Staff',
                'email' => 'staff@nexus.test',
                'role' => 'staff',
            ]);
            User::factory()->create([
                'name' => 'Meera Shah',
                'email' => 'customer@nexus.test',
                'phone' => '9810012345',
                'role' => 'customer',
            ]);
        }

        $brands = [
            'house' => Brand::query()->create([
                'name' => 'Neev House',
                'slug' => 'neev-house',
                'description' => 'Furniture, lights, and the things we would actually keep at home.',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 0,
            ]),
            'loom' => Brand::query()->create([
                'name' => 'Loom & Clay',
                'slug' => 'loom-and-clay',
                'description' => 'Linen, cotton, and clay, made in small batches.',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ]),
            'table' => Brand::query()->create([
                'name' => 'Table Form',
                'slug' => 'table-form',
                'description' => 'Plates, bowls, and glasses for a proper table.',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 2,
            ]),
        ];

        $departments = [
            ['Bedding', 'bedding', 'bedsheet.jpg', [
                ['Bedsheets', 'bedsheets'],
                ['Comforters & AC Quilts', 'comforters'],
                ['Dohars & Blankets', 'dohars'],
                ['Duvet Covers', 'duvet-covers'],
                ['Pillow & Bolster Covers', 'pillow-covers'],
                ['Bedding Sets', 'bedding-sets'],
            ]],
            ['Furnishings', 'furnishings', 'curtains.jpg', [
                ['Curtains', 'curtains'],
                ['Throws', 'throws'],
                ['Cushion Covers', 'cushion-covers'],
            ]],
            ['Kitchen', 'kitchen', 'casserole.jpg', [
                ['Kitchen Tools', 'kitchen-tools'],
                ['Cookware & Bakeware', 'cookware'],
                ['Storage & Baskets', 'kitchen-storage'],
            ]],
            ['Dining', 'dining', 'tray.jpg', [
                ['Mugs & Cups', 'mugs'],
                ['Bowls', 'bowls'],
                ['Trays & Platters', 'trays'],
                ['Dinner Plates', 'dinner-plates'],
                ['Glassware', 'glassware'],
            ]],
            ['Decor', 'decor', 'vase.jpg', [
                ['Lamps & Lighting', 'lamps'],
                ['Wall Decor', 'wall-decor'],
                ['Showpieces & Vases', 'vases'],
                ['Artificial Plants', 'artificial-plants'],
                ['Candle Holders', 'candle-holders'],
                ['Mirrors', 'mirrors'],
                ['Clocks', 'clocks'],
                ['Accent Furniture', 'accent-furniture'],
            ]],
            ['Kids & Children', 'kids', 'kids-quilt.jpg', [
                ['Kids Bedding', 'kids-bedding'],
                ['Kids Decor', 'kids-decor'],
            ]],
            ['Organisers', 'organisers', 'desk-organiser.jpg', [
                ['Desk Organisers', 'desk-organisers'],
            ]],
            ['Carpets & Dhurries', 'carpets', 'rug.jpg', [
                ['Rugs & Carpets', 'rugs'],
                ['Dhurries', 'dhurries'],
            ]],
            ['Bath', 'bath', 'towel.jpg', [
                ['Bath Towels', 'bath-towels'],
                ['Bath Mats', 'bath-mats'],
                ['Bathroom Accessories', 'bathroom-accessories'],
            ]],
            ['Garden', 'garden', 'planter.jpg', [
                ['Pots & Planters', 'planters'],
                ['Gardening Accessories', 'gardening-accessories'],
            ]],
            ['Gifts', 'gifts', 'gift-candle.jpg', [
                ['Gifts for Her', 'gifts-for-her'],
                ['Festive Gifts', 'festive-gifts'],
            ]],
        ];

        $categoryIds = [];

        foreach ($departments as $index => [$name, $slug, $image, $children]) {
            $parent = Category::query()->create([
                'name' => $name,
                'slug' => $slug,
                'image' => 'images/catalog/'.$image,
                'description' => 'Shop '.$name.' for everyday rooms.',
                'is_active' => true,
                'sort_order' => $index,
                'meta_title' => $name.' | Neev',
                'meta_description' => 'Shop '.$name.' at Neev.',
            ]);
            $categoryIds[$slug] = $parent->id;

            foreach ($children as $childIndex => [$childName, $childSlug]) {
                $child = Category::query()->create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => $childSlug,
                    'image' => 'images/catalog/'.$image,
                    'description' => 'Shop '.$childName.'.',
                    'is_active' => true,
                    'sort_order' => $childIndex,
                    'meta_title' => $childName.' | Neev',
                    'meta_description' => 'Shop '.$childName.' at Neev.',
                ]);
                $categoryIds[$childSlug] = $child->id;
            }
        }

        $products = [
            ['Sage Linen Bedsheet', 'bedsheets', 'loom', 'bedsheet.jpg', 2499, 3999, true, 'Washed linen that gets softer. Most people take the queen.', [['Single', 1999, 3299], ['Queen', 2499, 3999], ['King', 2999, 4599]]],
            ['Cloud Cotton Comforter', 'comforters', 'loom', 'comforter.jpg', 3299, 5499, true, 'Light cotton fill, made for rooms that stay on AC.', []],
            ['Handloom Cotton Dohar', 'dohars', 'loom', 'dohar.jpg', 1899, 2799, false, 'Sand cotton with a rust stripe, good for cooler nights.', []],
            ['Stone Washed Duvet Cover', 'duvet-covers', 'loom', 'duvet.jpg', 2199, null, false, 'Stone-coloured linen, already washed soft.', []],
            ['Ochre Pillow Cover Pair', 'pillow-covers', 'loom', 'pillow.jpg', 799, 1299, false, 'Two ochre linen covers. Sold as a pair.', []],
            ['Ivory Percale Bedding Set', 'bedding-sets', 'loom', 'bedding-set.jpg', 6499, 8999, true, 'A sheet, a duvet cover, and two pillowcases.', []],
            ['Raw Linen Curtains', 'curtains', 'loom', 'curtains.jpg', 2799, 4200, true, 'Floor-length oatmeal linen. Sold as a pair.', []],
            ['Camel Wool Throw', 'throws', 'loom', 'throw.jpg', 2199, null, false, 'A wool throw for the end of the sofa.', []],
            ['Terracotta Cushion Cover', 'cushion-covers', 'loom', 'cushion.jpg', 699, 999, false, 'One terracotta linen cover.', []],
            ['Slate Sink Organiser', 'kitchen-tools', 'house', 'sink-organizer.jpg', 899, 1199, false, 'Matte black carbon steel, for the sink.', []],
            ['Stoneware Casserole', 'cookware', 'table', 'casserole.jpg', 2499, null, false, 'Speckled stoneware with a lid. Oven to table.', []],
            ['Cane Bread Basket', 'kitchen-storage', 'house', 'bread-basket.jpg', 1299, null, false, 'Woven cane with a linen liner.', []],
            ['Speckled Coffee Mug', 'mugs', 'table', 'mug.jpg', 449, 799, true, 'One oatmeal clay mug.', []],
            ['Sage Salad Bowls', 'bowls', 'table', 'bowls.jpg', 1299, 1899, true, 'A pair of bowls, 600 ml each.', []],
            ['Walnut Serving Tray', 'trays', 'table', 'tray.jpg', 1599, null, false, 'A simple rectangular walnut tray.', []],
            ['Matte Dinner Plates', 'dinner-plates', 'table', 'plates.jpg', 2199, 2999, false, 'Four sand stoneware plates.', []],
            ['Amber Glass Tumblers', 'glassware', 'table', 'tumblers.jpg', 999, null, false, 'Four short amber tumblers.', []],
            ['Rose Linen Table Lamp', 'lamps', 'house', 'lamp.jpg', 1899, 3499, true, 'A fabric shade on a brass base. Warm light.', []],
            ['River Study Canvas', 'wall-decor', 'house', 'painting.jpg', 2499, 3995, false, 'A canvas print on a wood frame.', []],
            ['Olive Ceramic Vase', 'vases', 'house', 'vase.jpg', 1499, null, true, 'A tall olive vase, good for branches.', []],
            ['Preserved Olive Branch', 'artificial-plants', 'house', 'plant.jpg', 1299, null, false, 'A preserved branch, already in a clay pot.', []],
            ['Brass Candle Holders', 'candle-holders', 'house', 'candles.jpg', 999, 1599, false, 'Three slim brass holders.', []],
            ['Round Brass Mirror', 'mirrors', 'house', 'mirror.jpg', 3499, null, false, 'A round mirror in a brass frame.', []],
            ['Walnut Desk Clock', 'clocks', 'house', 'clock.jpg', 1799, null, false, 'A small clock for the desk or side table.', []],
            ['Oak Accent Chair', 'accent-furniture', 'house', 'chair.jpg', 12999, 16999, true, 'A low oak chair with a sand linen seat. Ships in about five days.', []],
            ['Meadow Kids Quilt', 'kids-bedding', 'loom', 'kids-quilt.jpg', 1999, null, false, 'A cotton quilt in sage and cream.', []],
            ['Ceramic Night Lamp', 'kids-decor', 'house', 'night-light.jpg', 1499, null, false, 'A small lamp with a warm, low glow.', []],
            ['Oak Desk Organiser', 'desk-organisers', 'house', 'desk-organiser.jpg', 1199, null, false, 'Oak compartments for pens, notes, and the little things.', []],
            ['Canyon Anti-Skid Rug', 'rugs', 'loom', 'rug.jpg', 2499, 3999, true, 'Low pile in rust and sand. It stays put on tile.', []],
            ['Indigo Dhurrie', 'dhurries', 'loom', 'dhurrie.jpg', 1899, null, false, 'A flatwoven dhurrie in indigo and cream.', []],
            ['Sand Bath Towel Set', 'bath-towels', 'loom', 'towel.jpg', 1499, 2199, true, 'Two cotton bath towels.', [['Sand', null, null], ['Stone', null, null]]],
            ['Stone Bath Mat', 'bath-mats', 'loom', 'bath-mat.jpg', 899, null, false, 'A plush cotton mat in stone grey.', []],
            ['Ceramic Soap Dispenser', 'bathroom-accessories', 'house', 'dispenser.jpg', 649, null, false, 'Matte clay, warm to the touch.', []],
            ['Ribbed Terracotta Planter', 'planters', 'house', 'planter.jpg', 799, null, false, 'Ribbed clay. The plant is not included.', []],
            ['Brass Watering Can', 'gardening-accessories', 'house', 'watering-can.jpg', 1299, null, false, 'A small brass can for balcony plants.', []],
            ['Housewarming Candle Trio', 'gifts-for-her', 'house', 'gift-candle.jpg', 999, 1499, false, 'Three cream candles in ceramic cups.', []],
            ['Festive Brass Diya Set', 'festive-gifts', 'house', 'diya.jpg', 899, null, false, 'A set of polished brass diyas for the festival table.', []],
        ];

        $saved = [];

        foreach ($products as $index => [$name, $category, $brand, $image, $price, $compare, $featured, $short, $variants]) {
            if (! array_key_exists($category, $categoryIds)) {
                throw new RuntimeException('Unknown category '.$category);
            }

            $returnable = ! in_array($category, ['bath-mats', 'gifts-for-her', 'artificial-plants'], true);
            $returnLine = $returnable
                ? "If it doesn't feel right, you can return an unused piece within 30 days."
                : "This one is final sale, so we can't take it back once it ships.";

            $product = Product::query()->create([
                'category_id' => $categoryIds[$category],
                'brand_id' => $brands[$brand]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'NV-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => $short,
                'description' => $short."\n\nMost orders ship within 48 hours. ".$returnLine.' Need it wrapped? Leave a note at checkout.',
                'price' => $price,
                'compare_price' => $compare,
                'stock' => 30,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => $featured,
                'is_returnable' => $returnable,
                'meta_title' => $name.' | Neev',
                'meta_description' => $short,
            ]);
            $product->images()->create([
                'path' => 'images/catalog/'.$image,
                'alt' => $name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            foreach ($variants as $order => $variant) {
                [$label, $variantPrice, $variantCompare] = $variant;
                $product->variants()->create([
                    'sku' => $product->sku.'-'.Str::upper(Str::slug($label, '')),
                    'name' => $label,
                    'size' => $category === 'bath-towels' ? null : $label,
                    'color' => $category === 'bath-towels' ? $label : null,
                    'price' => $variantPrice ?? $price,
                    'compare_price' => $variantCompare,
                    'stock' => 10,
                    'is_active' => true,
                    'sort_order' => $order,
                ]);
            }

            $product->syncFromVariants();
            $saved[$name] = $product;
        }

        $this->collection('The Bedroom', 'the-bedroom', 'room', 'room-bedroom.jpg', 'Sheets, a comforter, and a dohar for the bed.', [
            'Sage Linen Bedsheet', 'Cloud Cotton Comforter', 'Handloom Cotton Dohar', 'Ivory Percale Bedding Set',
        ], $saved, 0);
        $this->collection('The Table', 'the-table', 'room', 'room-kitchen.jpg', 'Bowls, trays, and glasses for a long lunch.', [
            'Sage Salad Bowls', 'Walnut Serving Tray', 'Speckled Coffee Mug', 'Matte Dinner Plates',
        ], $saved, 1);
        $this->collection('The Bath', 'the-bath', 'room', 'room-bath.jpg', 'Towels and a few clay pieces for the bathroom.', [
            'Sand Bath Towel Set', 'Stone Bath Mat', 'Ceramic Soap Dispenser',
        ], $saved, 2);
        $this->collection('The Garden', 'the-garden', 'room', 'room-garden.jpg', 'Planters and a small brass can for the balcony or courtyard.', [
            'Ribbed Terracotta Planter', 'Brass Watering Can', 'Preserved Olive Branch',
        ], $saved, 3);
        $this->collection('Gifts for Her', 'gifts-for-her', 'gift', 'gift-candle.jpg', 'Candles, a vase, and holders she will actually use.', [
            'Housewarming Candle Trio', 'Olive Ceramic Vase', 'Brass Candle Holders',
        ], $saved, 4);
        $this->collection('Festival picks', 'festive-edit', 'gift', 'diya.jpg', 'Brass diyas and candles for the festival table.', [
            'Festive Brass Diya Set', 'Brass Candle Holders', 'Housewarming Candle Trio',
        ], $saved, 5);
        $this->collection('Under ₹999', 'under-999', 'offer', 'mug.jpg', 'Small things, still worth buying. All under ₹999.', [
            'Speckled Coffee Mug', 'Terracotta Cushion Cover', 'Ochre Pillow Cover Pair', 'Ceramic Soap Dispenser', 'Ribbed Terracotta Planter', 'Festive Brass Diya Set',
        ], $saved, 6);

        Banner::query()->create([
            'title' => 'Come on in.',
            'subtitle' => 'Bedsheets, kitchen, decor, bath, and a bit of the garden. Picked for everyday Indian homes.',
            'image' => 'images/catalog/hero-living.jpg',
            'link' => '/products',
            'button_text' => 'Start shopping',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);
        Banner::query()->create([
            'title' => 'Start with the bed.',
            'subtitle' => 'Bedsheets, dohars, and curtains. They get softer after a wash.',
            'image' => 'images/catalog/room-bedroom.jpg',
            'link' => '/products?category=bedding',
            'button_text' => 'Shop bedding',
            'placement' => 'promo',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Banner::query()->create([
            'title' => 'Lights for the evening.',
            'subtitle' => 'Lamps and candles, for when you want the room a little calmer.',
            'image' => 'images/catalog/lamp.jpg',
            'link' => '/products?category=lamps',
            'button_text' => 'Shop lights',
            'placement' => 'mid',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Coupon::query()->create([
            'code' => 'HOUSE15',
            'type' => 'percent',
            'value' => 15,
            'min_order' => 1999,
            'is_active' => true,
            'description' => '15% off when your order is over ₹1,999.',
        ]);

        Review::query()->create([
            'product_id' => $this->savedProduct($saved, 'Sage Linen Bedsheet')->id,
            'name' => 'Meera S.',
            'email' => 'meera@example.com',
            'rating' => 5,
            'title' => 'Just like the photo',
            'body' => 'The sage colour matches the photo. Queen size fit the bed without a fight.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $this->savedProduct($saved, 'Rose Linen Table Lamp')->id,
            'name' => 'Arjun P.',
            'email' => 'arjun@example.com',
            'rating' => 5,
            'title' => 'Nice warm light',
            'body' => 'The shade is warm, the base feels solid, and it reached me in two days.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $this->savedProduct($saved, 'Canyon Anti-Skid Rug')->id,
            'name' => 'Nisha K.',
            'email' => 'nisha@example.com',
            'rating' => 4,
            'title' => "Doesn't slide",
            'body' => 'The colour is calmer than most rugs I saw online. It stays put on tile.',
            'is_approved' => true,
        ]);

        foreach (require __DIR__.'/data/neev_pages.php' as $page) {
            ContentPage::query()->create($page);
        }

        $featuredIds = collect($saved)->filter(fn (Product $product): bool => $product->is_featured)->pluck('id')->values();

        $settings->put([
            'homepage.config' => json_encode([
                'featured_title' => 'What people are buying',
                'featured_subtitle' => 'The pieces that keep leaving the shelf.',
                'collections_title' => 'Pick a room',
                'spotlight_title' => 'Neev House',
                'reels_title' => 'See it in the room',
                'offer_title' => 'Good prices right now',
                'bulk_title' => 'Ordering for a group?',
                'bulk_copy' => 'Weddings, offices, and housewarmings. Tell us how many and we will send a quote.',
                'festival_enabled' => true,
                'festival_title' => 'For the festival',
                'festival_subtitle' => 'Diyas, candles, and a few brass pieces that look right on the table.',
                'featured_product_ids' => $featuredIds,
                'spotlight_brand_id' => $brands['house']->id,
            ], JSON_THROW_ON_ERROR),
        ]);
    }

    /**
     * @param  list<string>  $names
     * @param  array<string, Product>  $saved
     */
    private function collection(string $name, string $slug, string $type, string $image, string $description, array $names, array $saved, int $order): void
    {
        $collection = CatalogCollection::query()->create([
            'name' => $name,
            'slug' => $slug,
            'type' => $type,
            'description' => $description,
            'image' => 'images/catalog/'.$image,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => $order,
            'meta_title' => $name.' | Neev',
            'meta_description' => $description,
        ]);

        $sync = [];

        foreach ($names as $index => $productName) {
            $sync[$this->savedProduct($saved, $productName)->id] = ['sort_order' => $index];
        }

        $collection->products()->sync($sync);
    }

    /**
     * @param  array<string, Product>  $saved
     */
    private function savedProduct(array $saved, string $name): Product
    {
        if (! array_key_exists($name, $saved)) {
            throw new RuntimeException('Missing product '.$name);
        }

        return $saved[$name];
    }
}
