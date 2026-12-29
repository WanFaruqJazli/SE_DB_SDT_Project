<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Report extends Model
{
    public const TYPES = [
        'screening-summary' => 'Screening Summary Report',
        'high-risk-children' => 'High-Risk Children Report',
        'screening-records' => 'Screening Records Report',
        'child-screening-history' => 'Child Screening History Report',
        'mchat-assessment' => 'M-CHAT-R Assessment Report',
        'referral-follow-up' => 'Referral Follow-up Report',
    ];

    public const PARENT_TYPES = ['child-screening-history', 'mchat-assessment'];

    protected $primaryKey = 'report_id';

    public $timestamps = false;

    protected $fillable = [
        'username', 'report_type', 'report_name', 'report_scope', 'start_date', 'end_date',
        'file_format', 'file_path', 'generated_at',
    ];

    protected $hidden = ['file_path'];

    protected function casts(): array
    {
        return ['generated_at' => 'datetime'];
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function assessments(): BelongsToMany
    {
        return $this->belongsToMany(ScreeningAssessment::class, 'report_assessments', 'report_id', 'assessment_id');
    }

    public function scopeForParent(Builder $query, ParentProfile $parent): Builder
    {
        return $query->where('report_scope', 'child')
            ->whereIn('report_type', self::PARENT_TYPES)
            ->whereHas('assessments')
            ->whereDoesntHave('assessments', fn (Builder $assessment) => $assessment->whereDoesntHave(
                'child', fn (Builder $child) => $child->where('parent_id', $parent->parent_id)
            ));
    }

    public function filename(): string
    {
        return $this->report_type.'-report-'.$this->report_id.'.pdf';
    }
}
