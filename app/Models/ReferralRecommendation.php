<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralRecommendation extends Model
{
    protected $table = 'referral_recommendations';
    protected $primaryKey = 'recommendation_id';
    public $timestamps = false;

    protected $fillable = [
        'assessment_id',
        'follow_up_action',
        'recommendation_text',
        'recommendation',
        'risk_category',
        'date_issued',
        'status',
        'created_at',
    ];

    public function assessment()
    {
        return $this->belongsTo(ScreeningAssessment::class, 'assessment_id', 'assessment_id');
    }
}