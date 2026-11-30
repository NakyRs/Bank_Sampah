<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    protected $guarded = [];
    protected $casts = ['harga' => 'float', 'co2' => 'float'];
}
