<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $university_id
 * @property string $program_name
 * @property int $course_id
 * @property string $skill_coverage
 * @property int $credit_hours
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\University $university
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCreditHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereProgramName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereSkillCoverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereUniversityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CurriculumMapping extends Model
{
    protected $fillable = [
        'university_id',
        'course_id',
        'program_name',
        'credit_hours'
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}