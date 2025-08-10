<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_id
 * @property int $course_id
 * @property string $status
 * @property int $progress_percentage
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereProgressPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class StudentCourse extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'progress_percentage'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}