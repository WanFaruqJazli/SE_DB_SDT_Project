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

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'assessment_answers', 'assessment_id', 'question_id')
                    ->withPivot('parent_answer');
    }

    public function referral()
    {
        return $this->hasOne(ReferralRecommendation::class, 'assessment_id', 'assessment_id');
    }
}