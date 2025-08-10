<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $target_role
 * @property string $experience_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $steps
 * @property-read int|null $steps_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereExperienceLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereTargetRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate withoutTrashed()
 * @mixin \Eloquent
 */
class RoadmapTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'target_role',
        'experience_level'
    ];

    public function steps(): HasMany
    {
        return $this->hasMany(RoadmapStep::class, 'roadmap_template_id')
            ->orderBy('order');
    }
} 