<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benchmark extends Model
{
    protected $fillable = [
        'nodes',
        'edges',
        'db_time_ms',
        'backend_time_ms',
        'frontend_render_ms',
        'total_page_load_ms',
    ];
}
