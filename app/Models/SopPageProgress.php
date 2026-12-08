<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SopPageProgress extends Model
{
    use HasFactory;

    protected $table = 'sop_page_progresses';

    protected $fillable = [
        'user_id',
        'sop_id',
        'sop_page_id',
        'started_at',
        'scrolled_to_bottom_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'scrolled_to_bottom_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function sop()
    {
        return $this->belongsTo(
            Sop::class
        );
    }

    public function page()
    {
        return $this->belongsTo(
            SopPage::class,
            'sop_page_id'
        );
    }
}
