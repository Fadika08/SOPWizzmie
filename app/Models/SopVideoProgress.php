<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SopVideoProgress extends Model
{
    protected $table = 'sop_video_progresses';

    public $timestamps = false;

    protected $fillable = ['user_id', 'sop_video_id', 'completed_at'];

    protected $casts = ['completed_at' => 'datetime'];
}
