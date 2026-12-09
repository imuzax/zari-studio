<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $type
 * @property string|null $excerpt
 * @property string|null $content
 * @property bool $is_published
 * @property bool $show_in_footer
 * @property int $sort_order
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'title', 'slug', 'type', 'excerpt', 'content', 'is_published', 'show_in_footer',
    'sort_order', 'meta_title', 'meta_description', 'meta_keywords',
])]
class ContentPage extends Model
{
    protected $table = 'pages';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }
}
