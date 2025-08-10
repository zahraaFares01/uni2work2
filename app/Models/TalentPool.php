<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    BelongsToMany
};

/**
 * @property int $id
 * @property int $employer_id
 * @property string $name
 * @property array<array-key, mixed> $filter_criteria
 * @property int $student_count
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Employer $employer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereEmployerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereFilterCriteria($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereStudentCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool withoutTrashed()
 * @mixin \Eloquent
 */
class TalentPool extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employer_id',
        'name',
        'filter_criteria'
    ];

    protected $casts = [
        'filter_criteria' => 'array'
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class)
            ->withPivot('status', 'added_at')
            ->withTimestamps();
    }
}