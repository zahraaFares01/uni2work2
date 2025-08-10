<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $job_listing_id
 * @property int $skill_id
 * @property string $importance
 * @property int|null $minimum_experience In months
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\JobListing $job
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereImportance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereMinimumExperience($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class JobRequiredSkill extends Model
{
    protected $fillable = [
        'job_listing_id',
        'skill_id',
        'importance'
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobListing::class, 'job_listing_id');
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    public function isRequired(): bool
    {
        return $this->importance === 'required';
    }
}