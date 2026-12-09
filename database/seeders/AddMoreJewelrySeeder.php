<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AddMoreJewelrySeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->where('gender', '')->orWhereNull('gender')->update(['gender' => 'women']);
        Product::query()->where('slug', 'square-cluster-pendant')->update(['gender' => 'unisex']);

        $categories = Category::query()->pluck('id', 'slug');
        $brands = Brand::query()->pluck('id', 'slug');
        $house = $brands['zari-studio'] ?? $brands->first();
        $daily = $brands['daily-plate'] ?? $house;
        $mehfil = $brands['mehfil'] ?? $house;

        $items = [
            ['Temple necklace set', 'necklaces', $mehfil, 'temple-set.jpg', 3499, 4499, 'women', true, 'A gold-plate necklace with matching floral drops. The red stones are crystal.', ['gold'], ['16 inch', '18 inch']],
            ['Halo studs', 'earrings', $daily, 'halo-studs.jpg', 1299, 1799, 'women', false, 'A pair of halo studs. Clear crystals, silver plate in the photo.', ['silver', 'gold'], []],
            ['Flower bead necklace', 'chains', $house, 'flower-necklace.jpg', 1899, 2499, 'women', true, 'Beaded collar with a flower centre, worn with a matching bracelet. Necklace only.', ['gold'], ['16 inch', '18 inch']],
            ['Crystal bangles', 'bracelet-lines', $daily, 'crystal-bangles.jpg', 1599, 2199, 'women', false, 'Three slim crystal bangles. Silver plate.', ['silver', 'gold'], []],
            ['Charm bangles', 'bracelet-lines', $house, 'charm-bangles.jpg', 1499, 1999, 'women', false, 'A stack of charm bangles. Gold plate and silver plate, sold as the set of three.', ['gold'], []],
            ['Tassel drops', 'drops', $daily, 'tassel-drops.jpg', 699, 999, 'women', false, 'Thread tassels on gold-plate hooks, with a small aqua bead.', ['gold'], []],
            ['Spiral drops', 'drops', $mehfil, 'spiral-drops.jpg', 1799, 2399, 'women', true, 'Spiral drops set with clear crystals. Gold plate in the photo.', ['gold', 'silver'], []],
            ['Pearl stud', 'earrings', $daily, 'pearl-stud.jpg', 499, 799, 'women', false, 'One glass-pearl stud. The hair pins in the photo are not included.', ['silver', 'gold'], []],
            ['Ruby drop necklace', 'pendants', $mehfil, 'ruby-drop.jpg', 1699, 2299, 'women', true, 'A red crystal drop on a fine gold-plate chain.', ['gold', 'silver'], ['16 inch', '18 inch']],
            ['Aqua ring', 'statement', $mehfil, 'aqua-ring.jpg', 1899, 2499, 'women', false, 'Two aqua crystals, one above the other. Silver plate. The stones are crystal.', ['silver'], ['12', '14', '16', '18']],
            ['Plain band', 'stacks', $house, 'plain-band.jpg', 999, 1499, 'men', true, 'A plain silver-plate band. The solitaire behind it in the photo is not part of this piece.', ['silver', 'gold'], ['12', '14', '16', '18', '20']],
            ['Gold bands', 'stacks', $house, 'gold-bands.jpg', 1299, 1799, 'men', false, 'A plain gold-plate band. The leaf vine in the photograph is not included.', ['gold'], ['16', '18', '20', '22']],
            ['Two-tone hoops', 'hoops', $house, 'two-tone-hoops.jpg', 1199, 1699, 'men', true, 'Chunky hoops with a gold-plate face and a silver-plate edge.', ['two'], []],
        ];

        $finishes = [
            'gold' => ['Gold plate', '#c4a265'],
            'silver' => ['Silver plate', '#d5d8dc'],
            'two' => ['Two-tone plate', '#c9a27a'],
        ];

        foreach ($items as $index => [$name, $category, $brandId, $image, $price, $compare, $gender, $featured, $short, $finishKeys, $sizes]) {
            if (Product::query()->where('slug', Str::slug($name))->exists()) {
                continue;
            }

            if (! isset($categories[$category])) {
                continue;
            }

            $product = Product::query()->create([
                'category_id' => $categories[$category],
                'brand_id' => $brandId,
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'ZR-'.str_pad((string) (18 + $index), 3, '0', STR_PAD_LEFT),
                'short_description' => $short,
                'description' => '<p>'.$short.'</p><p>Brass, then plate. Gold plate is 18k, about 2.5 micron. Silver plate is rhodium, about 2 micron. Not solid gold, not hallmarked, and not stamped 925. Stones are crystal. Pearls, where you see them, are glass.</p>',
                'price' => $price,
                'compare_price' => $compare,
                'stock' => 8,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => $featured,
                'is_returnable' => true,
                'gender' => $gender,
                'meta_title' => $name.' | Zari Studio',
                'meta_description' => $short,
            ]);

            $product->images()->create([
                'path' => 'images/catalog/'.$image,
                'alt' => $name,
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            $sizeRows = $sizes === [] ? [null] : $sizes;
            $order = 0;

            foreach ($finishKeys as $key) {
                [$label, $hex] = $finishes[$key];

                foreach ($sizeRows as $size) {
                    $product->variants()->create([
                        'sku' => $product->sku.'-'.str_pad((string) ($order + 1), 2, '0', STR_PAD_LEFT),
                        'name' => $size ? $label.' / '.$size : $label,
                        'size' => $size,
                        'color' => $label,
                        'color_hex' => $hex,
                        'price' => $price,
                        'compare_price' => $compare,
                        'stock' => 8,
                        'is_active' => true,
                        'sort_order' => $order,
                    ]);
                    $order++;
                }
            }

            $product->syncFromVariants();
        }
    }
}
