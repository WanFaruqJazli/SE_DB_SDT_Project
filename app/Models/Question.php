<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'question_id';
    public $timestamps = false;

    protected $fillable = [
        'question_text',
        'question_order',
        'expected_answer',
        'last_updated',
        'updated_by',
    ];

    protected $casts = [
        'question_order' => 'integer',
        'last_updated' => 'datetime',
    ];
}