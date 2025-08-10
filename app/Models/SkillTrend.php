<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $skill_id
 * @property int $demand_score
 * @property string $region
 * @property string $industry
 * @property string $trend_date
 * @property string|null $supporting_data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend forIndustry($industry)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend forRegion($region)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereDemandScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereRegion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereSupportingData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereTrendDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend withoutTrashed()
 * @mixin \Eloquent
 */
class SkillTrend extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'skill_id',
        'demand_score',
        'region',
        'industry'
    ];

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    public function scopeForRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    public function scopeForIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }
}