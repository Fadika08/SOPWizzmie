<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopPageImage extends Model
{
    protected $fillable = [
        'sop_page_id',
        'path',
        'caption',
        'sort_order',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(
            SopPage::class,
            'sop_page_id'
        );
    }
}
