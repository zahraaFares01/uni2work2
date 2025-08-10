<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $course_id
 * @property int $skill_id
 * @property int $coverage_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill highCoverage()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCoverageLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CourseSkill extends Model
{
    protected $fillable = [
        'course_id',
        'skill_id',
        'coverage_level'
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    public function scopeHighCoverage($query)
    {
        return $query->where('coverage_level', '>=', 70);
    }
}