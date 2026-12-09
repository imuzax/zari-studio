<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string|null $company
 * @property string $email
 * @property string $phone
 * @property string|null $product_interest
 * @property int|null $quantity
 * @property string $message
 * @property string $status
 * @property string|null $admin_note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name', 'company', 'email', 'phone', 'product_interest', 'quantity', 'message', 'status', 'admin_note',
])]
class BulkInquiry extends Model {}
