<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TruthEdge extends Model
{
    protected $table = 'truth_edges';

    public $timestamps = false; // if your table has no timestamps

    protected $fillable = [
        'source',   // ⚠️ change if your column names differ
        'target',
    ];
}
