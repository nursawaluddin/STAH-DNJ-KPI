<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class kpi_period extends Model
{
    use SoftDeletes;

    protected $table = 'kpi_periods';

    protected $fillable = [
        'name',
        'semester',
        'year',
        'starts_at',
        'ends_at',
        'is_locked',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at'   => 'date',
        'is_locked' => 'boolean',
        'year'      => 'integer',
    ];
}
