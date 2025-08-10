<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewQuestionPivot extends Model
{
    protected $table = 'interview_question_pivot';

    protected $fillable = [
        'interview_id',
        'question_id',
        'feedback',
        'rating'
    ];

    public function interview(): BelongsTo
    {
        return $this->belongsTo(StudentInterview::class, 'interview_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(InterviewQuestion::class, 'question_id');
    }
}