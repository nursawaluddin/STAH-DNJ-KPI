<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kpi_submission extends Model
{
    protected $fillable = [
        'kpi_period_id',
        'kpi_indicator_id',
        'user_id',
        'year',
        'actual_value',
        'notes',
        'status',
    ];

    public function period()   { return $this->belongsTo(Kpi_Period::class,   'kpi_period_id'); }
    public function indicator(){ return $this->belongsTo(Kpi_Indicator::class,'kpi_indicator_id'); }
    public function user()     { return $this->belongsTo(User::class); }
    public function evidences(){ return $this->hasMany(Kpi_Evidence::class); }
}
