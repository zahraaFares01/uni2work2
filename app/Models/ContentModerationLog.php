<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $moderator_id
 * @property string $action
 * @property string $target_type
 * @property int $target_id
 * @property string $reason
 * @property array<array-key, mixed>|null $snapshot_before
 * @property array<array-key, mixed>|null $snapshot_after
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $moderator
 * @property-read Model|\Eloquent $target
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog recentActions($days = 30)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereModeratorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereSnapshotAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereSnapshotBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereTargetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereTargetType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ContentModerationLog extends Model
{
    protected $fillable = [
        'moderator_id',
        'action',
        'target_type',
        'target_id',
        'reason'
    ];

    protected $casts = [
        'snapshot_before' => 'array',
        'snapshot_after' => 'array'
    ];

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    public function target()
    {
        return $this->morphTo();
    }

    public function scopeRecentActions($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}