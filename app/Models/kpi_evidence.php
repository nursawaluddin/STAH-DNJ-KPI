<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kpi_evidence extends Model
{
    protected $fillable = ['kpi_submission_id','label','drive_url'];
    public function submission(){ return $this->belongsTo(Kpi_Submission::class); }
}
