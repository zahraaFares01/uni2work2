<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Skill|null $skill
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill query()
 * @mixin \Eloquent
 */
class StudentSkill extends Model
{
    protected $table = 'student_skill';

    protected $fillable = [
        'student_id', 
        'skill_id',
        'proficiency_level',
        'verified'
    ];

    protected $casts = [
        'verified' => 'boolean',
        'verified_at' => 'datetime'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    // In app/Models/StudentSkill.php
public function verify(bool $status, ?string $notes = null) // Add ? before string
{
    $this->update([
        'verified' => $status,
        'verification_notes' => $notes,
        'verified_at' => $status ? now() : null
    ]);
}
}