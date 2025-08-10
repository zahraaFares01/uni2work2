<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Student|null $student
 * @property-read \App\Models\University|null $university
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment withoutTrashed()
 * @mixin \Eloquent
 */
class AlumniEmployment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'university_id',
        'employment_status',
        'company',
        'position_start_date'
    ];

    protected $casts = [
        'position_start_date' => 'date',
        'salary_breakdown' => 'array'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function isCurrentlyEmployed(): bool
    {
        return in_array($this->employment_status, ['employed', 'self_employed']);
    }
}