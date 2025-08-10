<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read Model|\Eloquent $recommendedItem
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation withoutTrashed()
 * @mixin \Eloquent
 */
class AIRecommendation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'recommendation_type',
        'item_id',
        'score',
        'model_version'
    ];

    protected $casts = [
        'score' => 'float',
        'explanation' => 'array'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function recommendedItem()
    {
        return $this->morphTo('item', 'recommendation_type', 'item_id');
    }
}