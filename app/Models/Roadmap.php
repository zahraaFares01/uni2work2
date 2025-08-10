<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    HasMany
};

/**
 * @property int $id
 * @property int $student_id
 * @property string $career_goal
 * @property string $target_job_title
 * @property string $target_industry
 * @property string $current_stage
 * @property string|null $milestones
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $activeSteps
 * @property-read int|null $active_steps_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $steps
 * @property-read int|null $steps_count
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCareerGoal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCurrentStage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereMilestones($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereTargetIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereTargetJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap withoutTrashed()
 * @mixin \Eloquent
 */
class Roadmap extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'career_goal',
        'target_job_title',
        'current_stage'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(RoadmapStep::class)
            ->orderBy('order');
    }

    public function activeSteps(): HasMany
    {
        return $this->steps()
            ->where('completed', false)
            ->where('due_date', '>=', now());
    }
}