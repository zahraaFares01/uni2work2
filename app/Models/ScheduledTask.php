<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $task_type
 * @property string $status
 * @property array<array-key, mixed>|null $parameters
 * @property string|null $error_message
 * @property int $attempts
 * @property \Illuminate\Support\Carbon $scheduled_at
 * @property string|null $started_at
 * @property string|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask pending()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereErrorMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereParameters($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereTaskType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ScheduledTask extends Model
{
    protected $fillable = [
        'task_type',
        'status',
        'parameters',
        'scheduled_at'
    ];

    protected $casts = [
        'parameters' => 'array',
        'scheduled_at' => 'datetime'
    ];

    public function markAsStarted()
    {
        $this->update([
            'status' => 'processing',
            'started_at' => now()
        ]);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending')
            ->where('scheduled_at', '<=', now());
    }
}