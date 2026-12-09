<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_returnable')->default(true)->after('is_featured');
        });

        $ids = DB::table('categories')
            ->whereIn('slug', ['bath-mats', 'gifts-for-her', 'artificial-plants'])
            ->pluck('id');

        if ($ids->isEmpty()) {
            return;
        }

        $products = DB::table('products')->whereIn('category_id', $ids)->get(['id', 'short_description']);

        foreach ($products as $product) {
            $short = trim((string) $product->short_description);

            DB::table('products')->where('id', $product->id)->update([
                'is_returnable' => false,
                'description' => $short."\n\nMost orders ship within 48 hours. This one is final sale, so we can't take it back once it ships. Need it wrapped? Leave a note at checkout.",
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_returnable');
        });
    }
};
