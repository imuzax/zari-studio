<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $order_number
 * @property string $status
 * @property string $customer_name
 * @property string $email
 * @property string $phone
 * @property string $shipping_name
 * @property string $shipping_phone
 * @property string $shipping_line1
 * @property string|null $shipping_line2
 * @property string $shipping_city
 * @property string $shipping_state
 * @property string $shipping_postal_code
 * @property string $shipping_country
 * @property string $subtotal
 * @property string $discount
 * @property string $shipping_amount
 * @property string $tax_amount
 * @property string $total
 * @property int|null $coupon_id
 * @property string|null $coupon_code
 * @property string $payment_method
 * @property string $payment_status
 * @property string|null $notes
 * @property string|null $admin_note
 * @property string|null $status_note
 * @property string|null $tracking_number
 * @property string|null $tracking_url
 * @property bool $stock_restored
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'user_id', 'order_number', 'status', 'customer_name', 'email', 'phone',
    'shipping_name', 'shipping_phone', 'shipping_line1', 'shipping_line2',
    'shipping_city', 'shipping_state', 'shipping_postal_code', 'shipping_country',
    'subtotal', 'discount', 'shipping_amount', 'tax_amount', 'total',
    'coupon_id', 'coupon_code', 'payment_method', 'payment_status',
    'notes', 'admin_note', 'status_note', 'tracking_number', 'tracking_url', 'stock_restored',
])]
class Order extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'stock_restored' => 'boolean',
        ];
    }

    public function statusLabel(): string
    {
        return OrderStatus::tryFrom($this->status)?->label() ?? ucfirst($this->status);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Coupon, $this>
     */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
