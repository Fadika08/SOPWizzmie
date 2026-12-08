<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopAudience extends Model
{
    protected $fillable = [
        'sop_id',
        'store_concept_id',
        'crew_division_id',
    ];

    public function sop(): BelongsTo
    {
        return $this->belongsTo(Sop::class);
    }

    public function storeConcept(): BelongsTo
    {
        return $this->belongsTo(
            StoreConcept::class
        );
    }

    public function crewDivision(): BelongsTo
    {
        return $this->belongsTo(
            CrewDivision::class
        );
    }
}
