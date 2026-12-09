<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $category_id
 * @property int|null $brand_id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string|null $short_description
 * @property string|null $description
 * @property string $price
 * @property string|null $compare_price
 * @property int $stock
 * @property bool $track_stock
 * @property int $low_stock_threshold
 * @property bool $is_active
 * @property bool $is_featured
 * @property bool $is_returnable
 * @property string $gender
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property float|null $approved_reviews_avg_rating
 * @property int|null $approved_reviews_count
 */
#[Fillable([
    'category_id', 'brand_id', 'name', 'slug', 'sku', 'short_description', 'description',
    'price', 'compare_price', 'stock', 'track_stock', 'low_stock_threshold',
    'is_active', 'is_featured', 'is_returnable', 'gender', 'meta_title', 'meta_description', 'meta_keywords',
])]
class Product extends Model
{
    use SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_returnable' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return HasMany<ProductVariant, $this>
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeForCards(Builder $query): Builder
    {
        return $query->with([
            'brand',
            'category',
            'images',
            'variants' => fn ($variants) => $variants->where('is_active', true)->orderBy('sort_order'),
        ])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');
    }

    /**
     * @return BelongsToMany<CatalogCollection, $this>
     */
    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(CatalogCollection::class, 'collection_product', 'product_id', 'collection_id')
            ->withPivot('sort_order');
    }

    public function isInStock(): bool
    {
        return ! $this->track_stock || $this->stock > 0;
    }

    public function syncFromVariants(): void
    {
        $variants = $this->variants()->where('is_active', true)->get();

        if ($variants->isEmpty()) {
            return;
        }

        $cheapest = $variants->sortBy(fn (ProductVariant $variant): int => Money::cents($variant->price ?? $this->price))->first();

        if (! $cheapest instanceof ProductVariant) {
            return;
        }

        $this->price = Money::string(Money::cents($cheapest->price ?? $this->price));
        $compare = $cheapest->compare_price ?? $this->compare_price;

        if ($compare !== null && Money::cents($compare) <= Money::cents($this->price)) {
            $compare = null;
        }

        $this->compare_price = $compare;
        $this->stock = (int) $variants->sum('stock');
        $this->save();
    }
}
