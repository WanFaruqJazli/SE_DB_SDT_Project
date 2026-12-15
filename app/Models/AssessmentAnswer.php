<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    protected $table = 'assessment_answers';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'assessment_id',
        'question_id',
        'parent_answer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id', 'question_id');
    }
}