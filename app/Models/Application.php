<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $student_id
 * @property int $job_listing_id
 * @property string $cover_letter
 * @property string|null $application_answers
 * @property string $status
 * @property float $fit_score
 * @property int|null $rejected_by
 * @property string|null $rejection_reason
 * @property \Illuminate\Support\Carbon $applied_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInterview> $interviews
 * @property-read int|null $interviews_count
 * @property-read \App\Models\JobListing $jobListing
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereApplicationAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereAppliedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereCoverLetter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereFitScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereRejectedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereRejectionReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application withoutTrashed()
 * @mixin \Eloquent
 */
class Application extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'job_listing_id',
        'cover_letter',
        'status'
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'fit_score' => 'float'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(StudentInterview::class);
    }
}