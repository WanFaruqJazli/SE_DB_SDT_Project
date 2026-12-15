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
        'admin_id',
        'risk_category',
        'follow_up_action',
        'referral_status',
        'date_issued',
    ];

    public function assessment()
    {
        return $this->belongsTo(ScreeningAssessment::class, 'assessment_id', 'assessment_id');
    }
}