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

class ZariCatalogSeeder extends Seeder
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

        if (! User::query()->where('email', 'admin@zari.test')->exists()) {
            User::factory()->create([
                'name' => 'Anika Rao',
                'email' => 'admin@zari.test',
                'phone' => '911415550148',
                'role' => 'admin',
            ]);
            User::factory()->create([
                'name' => 'Imran Qureshi',
                'email' => 'staff@zari.test',
                'role' => 'staff',
            ]);
            User::factory()->create([
                'name' => 'Meher Kapoor',
                'email' => 'customer@zari.test',
                'phone' => '9829011122',
                'role' => 'customer',
            ]);
        }

        $brands = [
            'house' => Brand::query()->create([
                'name' => 'Zari Studio',
                'slug' => 'zari-studio',
                'description' => 'The house line. Gold plate and silver plate on brass, finished on this bench.',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 0,
            ]),
            'daily' => Brand::query()->create([
                'name' => 'Daily Plate',
                'slug' => 'daily-plate',
                'description' => 'Thinner chains, hoops, and pendants meant for office days.',
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ]),
            'mehfil' => Brand::query()->create([
                'name' => 'Mehfil',
                'slug' => 'mehfil',
                'description' => 'Heavier plate and crystal for a wedding guest, still not solid metal.',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 2,
            ]),
        ];

        $finishes = [
            'gold' => ['name' => 'Gold plate', 'hex' => '#c4a265'],
            'silver' => ['name' => 'Silver plate', 'hex' => '#d5d8dc'],
            'two' => ['name' => 'Two-tone plate', 'hex' => '#c9a27a'],
            'ruby' => ['name' => 'Silver plate, ruby crystal', 'hex' => '#9b2335'],
            'emerald' => ['name' => 'Silver plate, emerald crystal', 'hex' => '#0e6b4f'],
            'sapphire' => ['name' => 'Silver plate, sapphire crystal', 'hex' => '#1d4e89'],
            'clear' => ['name' => 'Silver plate, clear crystal', 'hex' => '#e6e6e6'],
        ];

        $departments = [
            ['Necklaces', 'necklaces', 'moon-layer.jpg', [
                ['Chains', 'chains'],
                ['Chokers', 'chokers'],
                ['Pendants', 'pendants'],
            ]],
            ['Earrings', 'earrings', 'twist-hoops.jpg', [
                ['Hoops', 'hoops'],
                ['Drops', 'drops'],
            ]],
            ['Rings', 'rings', 'signet-stack.jpg', [
                ['Stacks', 'stacks'],
                ['Statement', 'statement'],
            ]],
            ['Bracelets', 'bracelets', 'paisley-bracelet.jpg', [
                ['Line bracelets', 'bracelet-lines'],
            ]],
        ];

        $categoryIds = [];

        foreach ($departments as $index => [$name, $slug, $image, $children]) {
            $parent = Category::query()->create([
                'name' => $name,
                'slug' => $slug,
                'image' => 'images/catalog/'.$image,
                'description' => $name.' in gold plate or silver plate. Brass underneath. Not solid metal.',
                'is_active' => true,
                'sort_order' => $index,
                'meta_title' => $name.' | Zari Studio',
                'meta_description' => 'Shop '.$name.' in 18k gold plate and silver plate from the Jaipur bench.',
            ]);
            $categoryIds[$slug] = $parent->id;

            foreach ($children as $childIndex => [$childName, $childSlug]) {
                $child = Category::query()->create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => $childSlug,
                    'image' => 'images/catalog/'.$image,
                    'description' => $childName.', plated on brass.',
                    'is_active' => true,
                    'sort_order' => $childIndex,
                    'meta_title' => $childName.' | Zari Studio',
                    'meta_description' => 'Shop '.$childName.' at Zari Studio. Plated, not solid.',
                ]);
                $categoryIds[$childSlug] = $child->id;
            }
        }

        $products = [
            [
                'name' => 'Leaf collar',
                'category' => 'chokers',
                'brand' => 'house',
                'images' => ['leaf-collar.jpg'],
                'price' => 1899,
                'compare' => 2499,
                'featured' => true,
                'short' => 'Hollow leaves on a fine chain. The photo is the gold plate.',
                'detail' => 'A single row of hollow leaves, so the collar sits light on the collarbone. Lobster clasp. The photo shows gold plate. Silver plate is the same leaf, rhodium finished.',
                'finishes' => ['gold', 'silver'],
                'sizes' => ['16 inch', '18 inch'],
            ],
            [
                'name' => 'Moon layer',
                'category' => 'chains',
                'brand' => 'daily',
                'images' => ['moon-layer.jpg'],
                'price' => 2199,
                'compare' => 2899,
                'featured' => true,
                'short' => 'Three chains, a crescent, and a blue crystal. Gold plate in the photo.',
                'detail' => 'Sold as the three-chain layer in the photo: a fine trace, a crescent set with small crystals, and a hexagonal blue crystal. The chains are fixed together at the clasp so they do not tangle into a knot. Photo shows gold plate.',
                'finishes' => ['gold', 'silver'],
                'sizes' => ['16 inch', '18 inch'],
            ],
            [
                'name' => 'Bead choker',
                'category' => 'chokers',
                'brand' => 'daily',
                'images' => ['bead-choker.jpg'],
                'price' => 1299,
                'compare' => 1699,
                'featured' => false,
                'short' => 'A beaded choker worn over a fine chain with a small drop.',
                'detail' => 'The photo shows both pieces as worn: a close beaded choker and a finer chain with a tiny drop. They are sold together. The metal in the photo reads pale gold plate. Silver plate is rhodium, so it looks cooler.',
                'finishes' => ['gold', 'silver'],
                'sizes' => ['14 inch', '16 inch'],
            ],
            [
                'name' => 'Square cluster pendant',
                'category' => 'pendants',
                'brand' => 'daily',
                'images' => ['square-pendant.jpg'],
                'price' => 999,
                'compare' => 1499,
                'featured' => true,
                'short' => 'A square crystal cluster on a box chain. Silver plate in the photo.',
                'detail' => 'Box chain with a square cluster of clear crystals. The photo is silver plate. Gold plate is the same setting in 18k colour. The chain is not a solid box of metal. It is plated brass.',
                'finishes' => ['silver', 'gold'],
                'sizes' => ['16 inch', '18 inch'],
            ],
            [
                'name' => 'Open heart pendant',
                'category' => 'pendants',
                'brand' => 'daily',
                'images' => ['heart-pendant.jpg'],
                'price' => 749,
                'compare' => 1099,
                'featured' => false,
                'short' => 'An open heart outline on a ball chain. Silver plate in the photo.',
                'detail' => 'Ball chain, open heart framed with small clear crystals. Light enough to forget you have it on, which is also how plate gets showered by mistake. Take it off for water. Photo shows silver plate.',
                'finishes' => ['silver', 'gold'],
                'sizes' => ['16 inch', '18 inch'],
            ],
            [
                'name' => 'Pearl strand',
                'category' => 'chains',
                'brand' => 'mehfil',
                'images' => ['pearl-strand.jpg'],
                'price' => 2499,
                'compare' => 3299,
                'featured' => true,
                'short' => 'Glass pearls. The clasp and the rose finding are plate, not the pearls.',
                'detail' => 'A strand of glass pearls with a small rose finding at the clasp. The pearls are glass, not oyster pearls. The clasp and the finding are plated brass. Choose gold plate or silver plate for that metal. The pearls stay the same colour.',
                'finishes' => ['gold', 'silver'],
                'sizes' => ['16 inch', '18 inch'],
            ],
            [
                'name' => 'Twist hoops',
                'category' => 'hoops',
                'brand' => 'house',
                'images' => ['twist-hoops.jpg', 'hoop-still.jpg'],
                'price' => 1499,
                'compare' => 1999,
                'featured' => true,
                'short' => 'A twisted hoop with a hinged clasp. Photo is gold plate.',
                'detail' => 'Hinged hoop, twisted wire, about 28 mm across. The click clasp is the same plate as the hoop. These are the hoops in both photographs. Gold plate is what the camera caught. Silver plate is made on the same form.',
                'finishes' => ['gold', 'silver'],
                'sizes' => [],
            ],
            [
                'name' => 'Slim hoop',
                'category' => 'hoops',
                'brand' => 'daily',
                'images' => ['slim-hoop.jpg'],
                'price' => 899,
                'compare' => 1299,
                'featured' => false,
                'short' => 'A plain 18 mm hoop. The photo shows silver plate, worn with the rope chain, which is sold separately.',
                'detail' => 'Plain hinged hoop, about 18 mm. The photograph shows the silver plate hoop on the ear and a gold rope chain at the neck. The chain is not included. If you want that chain, it is the bead choker set or write to the bench and we will plate a rope to match.',
                'finishes' => ['silver', 'gold'],
                'sizes' => [],
            ],
            [
                'name' => 'Blue heart drops',
                'category' => 'drops',
                'brand' => 'daily',
                'images' => ['blue-hearts.jpg'],
                'price' => 799,
                'compare' => 1199,
                'featured' => false,
                'short' => 'Crystal hearts on gold plate hooks.',
                'detail' => 'A pair of blue crystal hearts on shepherd-hook wires. The hooks are gold plate in the photo. Silver plate hooks are the same heart. The crystal is glass, cut, not a gemstone.',
                'finishes' => ['gold', 'silver'],
                'sizes' => [],
            ],
            [
                'name' => 'Courtyard drops',
                'category' => 'drops',
                'brand' => 'mehfil',
                'images' => ['courtyard-drops.jpg'],
                'price' => 1599,
                'compare' => 2199,
                'featured' => true,
                'short' => 'A blue crystal in a frame of baguettes. Silver plate.',
                'detail' => 'Drop earrings. A blue crystal centre, baguette and round crystals around it, on a silver plate frame. The leaf in the photo is a prop. Gold plate is the same setting in 18k colour. These are heavier than the heart drops. Still plate, still crystal.',
                'finishes' => ['silver', 'gold'],
                'sizes' => [],
            ],
            [
                'name' => 'Marquise drops',
                'category' => 'drops',
                'brand' => 'mehfil',
                'images' => ['marquise-drops.jpg'],
                'price' => 1399,
                'compare' => 1899,
                'featured' => false,
                'short' => 'A marquise crystal in a leaf of smaller crystals. Pick the stone colour.',
                'detail' => 'The photograph is the tray: ruby, emerald, sapphire, and clear, all on silver plate. You receive one pair, in the colour you choose. The metal does not change. It is silver plate on brass. Stones are crystal.',
                'finishes' => ['ruby', 'emerald', 'sapphire', 'clear'],
                'sizes' => [],
            ],
            [
                'name' => 'Pink cushion ring',
                'category' => 'statement',
                'brand' => 'mehfil',
                'images' => ['pink-ring.jpg'],
                'price' => 1799,
                'compare' => 2499,
                'featured' => true,
                'short' => 'A pink crystal in a cushion cut, on a gold plate band.',
                'detail' => 'Cushion-cut pink crystal, a halo of smaller clear crystals, and a pavé band. All of that is crystal in gold plate. Not a tourmaline, not solid gold. Indian sizes 12, 14, 16, and 18. If you are between sizes, take the larger one. Plate cannot be stretched the way solid gold can.',
                'finishes' => ['gold'],
                'sizes' => ['12', '14', '16', '18'],
            ],
            [
                'name' => 'Two-tone halo ring',
                'category' => 'statement',
                'brand' => 'house',
                'images' => ['halo-ring.jpg'],
                'price' => 1999,
                'compare' => 2699,
                'featured' => false,
                'short' => 'Rose gold plate on the halo, silver plate on the shank. Crystal centre.',
                'detail' => 'One finish only, because the ring is built as two plates: rose gold colour on the halo, silver plate on the split shank. The centre and the melee are crystal. Indian sizes 12, 14, 16, and 18.',
                'finishes' => ['two'],
                'sizes' => ['12', '14', '16', '18'],
            ],
            [
                'name' => 'Signet stack',
                'category' => 'stacks',
                'brand' => 'house',
                'images' => ['signet-stack.jpg'],
                'price' => 2299,
                'compare' => 2999,
                'featured' => true,
                'short' => 'Four gold plate rings, sold as the stack in the photo.',
                'detail' => 'Four rings, one size, sold together: a plain signet, a mint-colour stone, a bead band, and a carnelian-colour stone in a four-claw frame. Stones are colour crystal and glass, not precious. Gold plate only, which is what the photo shows. The size you pick is the size of all four.',
                'finishes' => ['gold'],
                'sizes' => ['12', '14', '16', '18'],
            ],
            [
                'name' => 'Paisley line bracelet',
                'category' => 'bracelet-lines',
                'brand' => 'mehfil',
                'images' => ['paisley-bracelet.jpg'],
                'price' => 1699,
                'compare' => 2299,
                'featured' => false,
                'short' => 'A paisley line of crystals. Gold plate in the photo.',
                'detail' => 'A linked bracelet, paisley repeats, each one set with small clear crystals. Box clasp. Photo is gold plate. Silver plate uses the same links. Measure the wrist and add a centimetre. Plate links are not opened and closed like a solid gold bangle.',
                'finishes' => ['gold', 'silver'],
                'sizes' => ['16 cm', '18 cm'],
            ],
            [
                'name' => 'Oval link bracelet',
                'category' => 'bracelet-lines',
                'brand' => 'house',
                'images' => ['oval-bracelet.jpg'],
                'price' => 1499,
                'compare' => 1999,
                'featured' => false,
                'short' => 'Oval links with a crystal in each. Silver plate in the photo.',
                'detail' => 'Open oval links, a clear crystal in a round frame on every other link. Fold-over clasp. The photo is silver plate on a dark ground, which makes crystal look brighter than it will on a wrist in daylight. Gold plate is the same bracelet in 18k colour.',
                'finishes' => ['silver', 'gold'],
                'sizes' => ['16 cm', '18 cm'],
            ],
            [
                'name' => 'Tennis line bracelet',
                'category' => 'bracelet-lines',
                'brand' => 'mehfil',
                'images' => ['tennis-line.jpg'],
                'price' => 1899,
                'compare' => 2599,
                'featured' => true,
                'short' => 'A single line of clear crystals. Silver plate, not white gold.',
                'detail' => 'One row of clear crystals in four-claw settings. Box clasp with a figure-eight safety. This is the piece people mistake for white gold. It is silver plate on brass. The stones are crystal. If a claw feels sharp out of the box, send a photo before you wear it and we will reset it.',
                'finishes' => ['silver', 'gold'],
                'sizes' => ['16 cm', '18 cm'],
            ],
        ];

        $saved = [];

        foreach ($products as $index => $row) {
            if (! array_key_exists($row['category'], $categoryIds)) {
                throw new RuntimeException('Unknown category '.$row['category']);
            }

            $product = Product::query()->create([
                'category_id' => $categoryIds[$row['category']],
                'brand_id' => $brands[$row['brand']]->id,
                'name' => $row['name'],
                'slug' => Str::slug($row['name']),
                'sku' => 'ZR-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => $row['short'],
                'description' => $this->description($row['detail']),
                'price' => $row['price'],
                'compare_price' => $row['compare'],
                'stock' => 8,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => $row['featured'],
                'is_returnable' => true,
                'meta_title' => $row['name'].' | Zari Studio',
                'meta_description' => $row['short'],
            ]);

            foreach ($row['images'] as $imageIndex => $image) {
                $product->images()->create([
                    'path' => 'images/catalog/'.$image,
                    'alt' => $row['name'],
                    'is_primary' => $imageIndex === 0,
                    'sort_order' => $imageIndex,
                ]);
            }

            $this->variants($product, $row, $finishes);
            $product->syncFromVariants();
            $saved[$row['name']] = $product;
        }

        $this->collection('Weekday gold', 'weekday-gold', 'edit', 'leaf-collar.jpg', 'Chains, a collar, and hoops that can go to the office. Gold plate in the photographs.', [
            'Leaf collar', 'Moon layer', 'Twist hoops', 'Bead choker', 'Signet stack',
        ], $saved, 0);
        $this->collection('Silver plate', 'silver-plate', 'edit', 'square-pendant.jpg', 'Rhodium over brass. Not sterling, and not stamped 925.', [
            'Square cluster pendant', 'Open heart pendant', 'Slim hoop', 'Courtyard drops', 'Tennis line bracelet', 'Oval link bracelet',
        ], $saved, 1);
        $this->collection('Wedding guest', 'wedding-guest', 'edit', 'pearl-strand.jpg', 'Heavier crystal and a glass-pearl strand. Still plate.', [
            'Pearl strand', 'Pink cushion ring', 'Paisley line bracelet', 'Courtyard drops', 'Two-tone halo ring',
        ], $saved, 2);
        $this->collection('Under ₹999', 'under-999', 'offer', 'heart-pendant.jpg', 'Small plated pieces at ₹999 or less.', [
            'Open heart pendant', 'Slim hoop', 'Blue heart drops', 'Square cluster pendant',
        ], $saved, 3);

        Banner::query()->create([
            'title' => 'The leaf collar',
            'subtitle' => 'Hollow leaves on a fine chain. 18k gold plate on brass, light enough for a workday.',
            'image' => 'images/catalog/leaf-collar.jpg',
            'link' => '/product/leaf-collar',
            'button_text' => 'See the collar',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);
        Banner::query()->create([
            'title' => 'Gold plate',
            'subtitle' => '18k over brass, about 2.5 micron, with a clear coat. Not solid gold.',
            'image' => 'images/catalog/moon-layer.jpg',
            'link' => '/collection/weekday-gold',
            'button_text' => 'Shop gold plate',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Banner::query()->create([
            'title' => 'Silver plate',
            'subtitle' => 'Rhodium over brass, about 2 micron. Not sterling, and not stamped 925.',
            'image' => 'images/catalog/square-pendant.jpg',
            'link' => '/collection/silver-plate',
            'button_text' => 'Shop silver plate',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 2,
        ]);
        Banner::query()->create([
            'title' => 'Gold plate',
            'subtitle' => '18k over brass, about 2.5 micron, with a clear coat. Not solid gold.',
            'image' => 'images/catalog/moon-layer.jpg',
            'link' => '/collection/weekday-gold',
            'button_text' => 'Shop gold plate',
            'placement' => 'promo',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Banner::query()->create([
            'title' => 'Silver plate',
            'subtitle' => 'Rhodium over brass, about 2 micron. Not sterling, and not stamped 925.',
            'image' => 'images/catalog/square-pendant.jpg',
            'link' => '/collection/silver-plate',
            'button_text' => 'Shop silver plate',
            'placement' => 'mid',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Coupon::query()->create([
            'code' => 'PLATE10',
            'type' => 'percent',
            'value' => 10,
            'min_order' => 1499,
            'is_active' => true,
            'description' => '10% off when the order is over ₹1,499.',
        ]);

        Review::query()->create([
            'product_id' => $this->saved($saved, 'Leaf collar')->id,
            'name' => 'Rhea M.',
            'email' => 'rhea@example.com',
            'rating' => 5,
            'title' => 'Light, and clearly plate',
            'body' => 'The leaves sit flat and the chain is finer than I expected. I have worn the gold plate to work for six weeks. I take it off for the shower. Still even, no brass showing.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $this->saved($saved, 'Twist hoops')->id,
            'name' => 'Ananya S.',
            'email' => 'ananya@example.com',
            'rating' => 4,
            'title' => 'The clasp clicks',
            'body' => 'Gold plate matches the photo. The hinge is firm. I would not sleep in them. The pouch and cloth were in the box, which most shops skip.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $this->saved($saved, 'Signet stack')->id,
            'name' => 'Kavya I.',
            'email' => 'kavya@example.com',
            'rating' => 5,
            'title' => 'All four, same size',
            'body' => 'Size 14 fits the way the page described. The mint stone is paler in daylight than on my phone. Still glad they said crystal and not emerald.',
            'is_approved' => true,
        ]);
        Review::query()->create([
            'product_id' => $this->saved($saved, 'Tennis line bracelet')->id,
            'name' => 'Farah Q.',
            'email' => 'farah@example.com',
            'rating' => 4,
            'title' => 'Not white gold, and priced that way',
            'body' => 'I bought it because the page said silver plate. The line is straight, the safety clasp works, and it has not turned after a month of office wear.',
            'is_approved' => true,
        ]);

        foreach (require __DIR__.'/data/zari_pages.php' as $page) {
            ContentPage::query()->create($page);
        }

        $featuredIds = collect($saved)
            ->filter(fn (Product $product): bool => (bool) $product->is_featured)
            ->pluck('id')
            ->values();

        $settings->put([
            'homepage.config' => json_encode([
                'featured_title' => 'On the counter',
                'featured_subtitle' => 'Pieces that are plated and packed this week.',
                'collections_title' => 'Edits',
                'spotlight_title' => 'Zari Studio',
                'reels_title' => 'On a person',
                'offer_title' => 'Under ₹999',
                'bulk_title' => 'Ordering for a shop?',
                'bulk_copy' => 'Boutiques and wedding orders. Tell us the piece, the finish, and how many. We price it before you pay.',
                'festival_enabled' => false,
                'festival_title' => '',
                'festival_subtitle' => '',
                'featured_product_ids' => $featuredIds,
                'spotlight_brand_id' => $brands['house']->id,
            ], JSON_THROW_ON_ERROR),
        ]);
    }

    private function description(string $detail): string
    {
        return '<p>'.$detail.'</p>'
            .'<h2>The metal</h2>'
            .'<p>Brass, then plate. Gold plate is 18k and about 2.5 micron, with a clear coat. Silver plate is rhodium finished and about 2 micron. This is not solid gold, not hallmarked, and not sterling. It will not be stamped 925 or 916.</p>'
            .'<h2>On the body</h2>'
            .'<ul>'
            .'<li>Perfume, cream, and hairspray go on first. The jewellery goes on last.</li>'
            .'<li>Off for the shower, the gym, and sleep.</li>'
            .'<li>Wipe with the cloth in the pouch. Do not use silver dip or a polish made for solid gold.</li>'
            .'<li>Keep it in its pouch. A pile of chains scratches the plate.</li>'
            .'</ul>'
            .'<p>Orders leave the Sitapura bench within two working days. You have 7 days to send an unworn piece back, tag on. Once it has been worn, the plate cannot come back.</p>';
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, array{name: string, hex: string}>  $finishes
     */
    private function variants(Product $product, array $row, array $finishes): void
    {
        $keys = $row['finishes'];
        $sizes = $row['sizes'] !== [] ? $row['sizes'] : [null];
        $order = 0;

        foreach ($keys as $key) {
            $finish = $finishes[$key];

            foreach ($sizes as $size) {
                $label = $size ? $finish['name'].' / '.$size : $finish['name'];
                $product->variants()->create([
                    'sku' => $product->sku.'-'.str_pad((string) ($order + 1), 2, '0', STR_PAD_LEFT),
                    'name' => $label,
                    'size' => $size,
                    'color' => $finish['name'],
                    'color_hex' => $finish['hex'],
                    'price' => $row['price'],
                    'compare_price' => $row['compare'],
                    'stock' => 8,
                    'is_active' => true,
                    'sort_order' => $order,
                ]);
                $order++;
            }
        }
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
            'meta_title' => $name.' | Zari Studio',
            'meta_description' => $description,
        ]);

        $sync = [];

        foreach ($names as $index => $productName) {
            $sync[$this->saved($saved, $productName)->id] = ['sort_order' => $index];
        }

        $collection->products()->sync($sync);
    }

    /**
     * @param  array<string, Product>  $saved
     */
    private function saved(array $saved, string $name): Product
    {
        if (! array_key_exists($name, $saved)) {
            throw new RuntimeException('Missing product '.$name);
        }

        return $saved[$name];
    }
}
