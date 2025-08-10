<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    BelongsToMany
};

/**
 * @property int $id
 * @property int $student_id
 * @property int|null $job_listing_id
 * @property string|null $preparation_notes
 * @property \Illuminate\Database\Eloquent\Collection<int, \App\Models\InterviewQuestion> $questions
 * @property string|null $feedback
 * @property string $result
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\JobListing|null $jobListing
 * @property-read int|null $questions_count
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereFeedback($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview wherePreparationNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereQuestions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereResult($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview withoutTrashed()
 * @mixin \Eloquent
 */
class StudentInterview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'job_listing_id',
        'scheduled_at',
        'feedback'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(InterviewQuestion::class)
            ->withPivot('feedback', 'rating')
            ->withTimestamps();
    }
}