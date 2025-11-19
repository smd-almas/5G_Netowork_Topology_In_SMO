<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Node extends Model
{
    public $incrementing = false; // Because ID is string like "AMF"
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'label',
        'group',
        'vnf_type',
        'parent',
        'x',
        'y',
        'status',
        'icon',
        'lat',
        'lon',
        'location_name',
    ];
}

