<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopPage extends Model
{
    protected $fillable = [
        'sop_section_id',
        'title',
        'page_type',
        'page_image',
        'content',
        'sort_order',
        'minimum_read_seconds',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(
            SopSection::class,
            'sop_section_id'
        );
    }

    public function images(): HasMany
    {
        return $this->hasMany(
            SopPageImage::class
        )->orderBy('sort_order');
    }


}
