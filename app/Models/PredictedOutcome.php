<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_id
 * @property string $prediction_type
 * @property float $value
 * @property float $confidence_score
 * @property string $model_version
 * @property array<array-key, mixed> $influencing_factors
 * @property string $predicted_at
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereConfidenceScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereInfluencingFactors($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereModelVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome wherePredictedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome wherePredictionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome withoutTrashed()
 * @mixin \Eloquent
 */
class PredictedOutcome extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'prediction_type',
        'value',
        'confidence_score'
    ];

    protected $casts = [
        'value' => 'float',
        'confidence_score' => 'float',
        'influencing_factors' => 'array'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function isHighConfidence(): bool
    {
        return $this->confidence_score >= 0.8;
    }
}