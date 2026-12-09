<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;

final class Catalog
{
    /**
     * @return array<string, mixed>
     */
    public static function card(Product $product): array
    {
        $image = $product->images->first();
        $imagePath = null;
        $imageAlt = $product->name;

        if ($image instanceof ProductImage) {
            $imagePath = $image->path;
            $imageAlt = $image->alt;
        }

        $variant = $product->variants->first(fn (ProductVariant $item): bool => $item->is_active);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'compare_price' => $product->compare_price,
            'brand' => $product->brand?->name,
            'category' => $product->category?->name,
            'short_description' => $product->short_description,
            'image' => Media::url($imagePath),
            'image_alt' => $imageAlt,
            'in_stock' => $product->isInStock(),
            'is_featured' => $product->is_featured,
            'default_variant_id' => $variant?->id,
            'rating' => $product->approved_reviews_avg_rating !== null ? round((float) $product->approved_reviews_avg_rating, 1) : null,
            'reviews_count' => (int) ($product->approved_reviews_count ?? 0),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function variant(ProductVariant $variant): array
    {
        return [
            'id' => $variant->id,
            'sku' => $variant->sku,
            'name' => $variant->label(),
            'size' => $variant->size,
            'color' => $variant->color,
            'color_hex' => $variant->color_hex,
            'price' => $variant->price,
            'compare_price' => $variant->compare_price,
            'stock' => $variant->stock,
            'is_active' => $variant->is_active,
        ];
    }
}
