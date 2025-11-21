<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HexaRole;

class kpi_indicator extends Model
{
    protected $fillable = [
        'hexa_role_id','role_key', // role_key opsional: tetap disimpan untuk legacy
        'code','name','weight','description','target_unit','target_value',
    ];
    public function submissions(){ return $this->hasMany(kpi_submission::class); }

    public function role()
    {
        return $this->belongsTo(HexaRole::class, 'hexa_role_id');
    }
}
