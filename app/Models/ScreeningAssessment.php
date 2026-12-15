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
        'admin_id',
        'date_completed',
        'total_score',
        'risk_level',
        'assessment_status',
    ];

    public function child()
    {
        return $this->belongsTo(ChildProfile::class, 'child_id', 'child_id');
    }

    public function answers()
    {
        return $this->hasMany(AssessmentAnswer::class, 'assessment_id', 'assessment_id');
    }

    public function referralRecommendation()
    {
        return $this->hasOne(ReferralRecommendation::class, 'assessment_id', 'assessment_id');
    }
}