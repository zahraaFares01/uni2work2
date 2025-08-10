<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    HasMany,
    BelongsToMany
};

/**
 * @property int $id
 * @property string $name
 * @property string $location
 * @property string $website
 * @property string $accreditation_status
 * @property string|null $founded_year
 * @property string|null $logo_url
 * @property string|null $description
 * @property string|null $ranking_data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UniversityAdmin> $admins
 * @property-read int|null $admins_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Course> $courses
 * @property-read int|null $courses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereAccreditationStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereFoundedYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereLogoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereRankingData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University withoutTrashed()
 * @mixin \Eloquent
 */
class University extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'location',
        'accreditation_status'
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(UniversityAdmin::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'curriculum_mappings')
            ->withPivot('program_name', 'credit_hours')
            ->withTimestamps();
    }
}