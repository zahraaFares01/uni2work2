<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_id
 * @property int $badge_id
 * @property string $title
 * @property string $description
 * @property string|null $evidence_urls
 * @property string $awarded_at
 * @property int $is_verified
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Badge $badge
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereAwardedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereBadgeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereEvidenceUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereIsVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement withoutTrashed()
 * @mixin \Eloquent
 */
class StudentAchievement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'badge_id',
        'title',
        'description'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }
}