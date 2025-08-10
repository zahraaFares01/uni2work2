<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $activity_type
 * @property int|null $target_id
 * @property string|null $ip_address
 * @property string|null $device_info
 * @property string $log_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent|null $target
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog recentActivities($days = 7)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereActivityType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereDeviceInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereLogDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereTargetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentActivityLog whereUserId($value)
 * @mixin \Eloquent
 */
class StudentActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'activity_type',
        'target_type',
        'target_id',
        'ip_address'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function target()
    {
        return $this->morphTo();
    }

    public function scopeRecentActivities($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}