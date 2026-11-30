<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageContentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'homepage_section_id', 'type', 'title', 'heading_level', 'body', 'details', 'button_label',
        'button_url', 'sort_order', 'is_visible',
    ];

    protected function casts(): array
    {
        return ['details' => 'array', 'is_visible' => 'boolean'];
    }

    /** @return BelongsTo<HomepageSection, $this> */
    public function section(): BelongsTo
    {
        return $this->belongsTo(HomepageSection::class, 'homepage_section_id');
    }
}
