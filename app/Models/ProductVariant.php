<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $product_id
 * @property string|null $sku
 * @property string $name
 * @property string|null $size
 * @property string|null $color
 * @property string|null $color_hex
 * @property string|null $price
 * @property string|null $compare_price
 * @property int $stock
 * @property bool $is_active
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'product_id', 'sku', 'name', 'size', 'color', 'color_hex', 'price', 'compare_price',
    'stock', 'is_active', 'sort_order',
])]
class ProductVariant extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function label(): string
    {
        $parts = array_values(array_filter([$this->color, $this->size]));

        return $parts !== [] ? implode(' / ', $parts) : $this->name;
    }

    public function unitPrice(): string
    {
        return $this->price ?? $this->product->price;
    }
}
