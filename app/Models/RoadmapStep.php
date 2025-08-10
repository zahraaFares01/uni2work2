<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $roadmap_id
 * @property string $step_type
 * @property string $title
 * @property string $description
 * @property string|null $related_type
 * @property int|null $related_id
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property bool $completed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent|null $related
 * @property-read \App\Models\Roadmap $roadmap
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRelatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRelatedType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRoadmapId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereStepType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep withoutTrashed()
 * @mixin \Eloquent
 */
class RoadmapStep extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'roadmap_id',
        'step_type',
        'title',
        'due_date',
        'completed'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'completed' => 'boolean'
    ];

    public function roadmap(): BelongsTo
    {
        return $this->belongsTo(Roadmap::class);
    }

    public function related()
    {
        return $this->morphTo();
    }
}