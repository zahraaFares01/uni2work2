<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $question
 * @property string $category
 * @property string $difficulty
 * @property string|null $sample_answer
 * @property string|null $keywords
 * @property int $usage_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInterview> $interviews
 * @property-read int|null $interviews_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion forCategory($category)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion technical()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereDifficulty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereQuestion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereSampleAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereUsageCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion withoutTrashed()
 * @mixin \Eloquent
 */
class InterviewQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'question',
        'category',
        'difficulty',
        'sample_answer'
    ];

    public function interviews(): BelongsToMany
    {
        return $this->belongsToMany(StudentInterview::class, 'interview_question_pivot')
            ->withPivot('feedback', 'rating')
            ->withTimestamps();
    }

    public function scopeTechnical($query)
    {
        return $query->where('category', 'technical');
    }

    public function scopeForCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}