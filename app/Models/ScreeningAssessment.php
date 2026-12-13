<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreeningAssessment extends Model
{
    protected $table = 'screening_assessments';
    protected $primaryKey = 'assessment_id';
    public $timestamps = false;

    protected $fillable = [
        'child_id',
        'total_score',
        'risk_level',
        'date_completed',
        'assessment_date',
        'status',
        'responses',
    ];

    public function child()
    {
        return $this->belongsTo(ChildProfile::class, 'child_id', 'child_id');
    }

    public function recommendation()
    {
        return $this->hasOne(ReferralRecommendation::class, 'assessment_id', 'assessment_id');
    }
}