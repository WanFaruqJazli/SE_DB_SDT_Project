<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ChildProfile extends Model
{
    protected $table = 'child_profiles';
    protected $primaryKey = 'child_id';
    public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'admin_id',
        'c_name',
        'date_of_birth',
        'ic_num',
        'gender',
        'medical_history',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // Accessor so $child->age_months works cleanly everywhere
    public function getAgeMonthsAttribute(): ?int
    {
        return $this->date_of_birth ? (int) Carbon::parse($this->date_of_birth)->diffInMonths(now()) : null;
    }

    public function parent()
    {
        return $this->belongsTo(ParentProfile::class, 'parent_id', 'parent_id');
    }

    public function assessments()
    {
        return $this->hasMany(ScreeningAssessment::class, 'child_id', 'child_id');
    }

    public function communicationBoard()
    {
        return $this->hasOne(CommunicationBoard::class, 'child_id', 'child_id');
    }
}