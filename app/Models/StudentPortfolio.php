<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_id
 * @property string $project_title
 * @property string $description
 * @property array<array-key, mixed> $skills_used
 * @property array<array-key, mixed> $media_urls
 * @property string $project_date
 * @property int $is_public
 * @property int $view_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $featured_image
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereIsPublic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereMediaUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereProjectDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereProjectTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereSkillsUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereViewCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio withoutTrashed()
 * @mixin \Eloquent
 */
class StudentPortfolio extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'project_title',
        'description',
        'skills_used',
        'media_urls'
    ];

    protected $casts = [
        'skills_used' => 'array',
        'media_urls' => 'array'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getFeaturedImageAttribute()
    {
        return $this->media_urls[0] ?? null;
    }
}