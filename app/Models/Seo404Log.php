<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo404Log extends Model
{
    protected $table = 'seo_404_logs';
    protected $guarded = ['id'];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'is_resolved' => 'boolean',
    ];
}
