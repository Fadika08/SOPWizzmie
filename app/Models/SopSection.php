<?php

namespace App\Models;
use App\Models\SopPage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopSection extends Model
{
    protected $fillable = [
        'sop_id',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function sop(): BelongsTo
    {
        return $this->belongsTo(Sop::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(
            SopPage::class
        )->orderBy('sort_order');
    }

}
