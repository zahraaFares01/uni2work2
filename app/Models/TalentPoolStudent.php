<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $talent_pool_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\TalentPool $talentPool
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereTalentPoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TalentPoolStudent extends Model
{
    protected $table = 'talent_pool_student';

    protected $fillable = [
        'talent_pool_id',
        'student_id',
        'status'
    ];

    protected $casts = [
        'added_at' => 'datetime'
    ];

    public function talentPool(): BelongsTo
    {
        return $this->belongsTo(TalentPool::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}