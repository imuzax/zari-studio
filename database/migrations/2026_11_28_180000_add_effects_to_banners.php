<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->json('effects')->nullable()->after('button_text');
            $table->string('offer_code', 40)->nullable()->after('effects');
        });

        DB::table('banners')->where('placement', 'hero')->update([
            'effects' => json_encode(['lights', 'sparkle', 'shimmer']),
            'offer_code' => 'HOUSE15',
        ]);

        $hasSecond = DB::table('banners')->where('placement', 'hero')->count() > 1;

        if (! $hasSecond) {
            DB::table('banners')->insert([
                'title' => 'Festival lights are up.',
                'subtitle' => 'Diyas, candles, and brass for the table. HOUSE15 takes 15% off orders over ₹1,999.',
                'image' => 'images/catalog/room-bedroom.jpg',
                'link' => '/products?category=decor',
                'button_text' => 'Shop the festival',
                'placement' => 'hero',
                'effects' => json_encode(['diyas', 'petals', 'lights']),
                'offer_code' => 'HOUSE15',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['effects', 'offer_code']);
        });
    }
};
