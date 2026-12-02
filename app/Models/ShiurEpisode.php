<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiurEpisode extends Model
{
    protected $table = 'shiur_episodes';

    protected $fillable = ['shiur_title', 'teacher_name', 'text_name', 'heard_on', 'paused_minute', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
