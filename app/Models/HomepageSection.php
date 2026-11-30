<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'label', 'eyebrow', 'heading', 'heading_level', 'body', 'button_label', 'button_url',
        'secondary_button_label', 'secondary_button_url', 'blocks', 'sort_order', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    /** @return HasMany<HomepageContentItem, $this> */
    public function contentItems(): HasMany
    {
        return $this->hasMany(HomepageContentItem::class)->orderBy('sort_order');
    }
}
