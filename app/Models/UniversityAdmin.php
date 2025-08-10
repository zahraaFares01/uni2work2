<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

/**
 * @property int $id
 * @property int $user_id
 * @property int $university_id
 * @property string $department
 * @property string $position
 * @property string $access_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UniversityReport> $reports
 * @property-read int|null $reports_count
 * @property-read \App\Models\University $university
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereAccessLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUniversityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin withoutTrashed()
 * @mixin \Eloquent
 */
class UniversityAdmin extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'university_id',
        'department',
        'access_level'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(UniversityReport::class, 'admin_id');
    }
}