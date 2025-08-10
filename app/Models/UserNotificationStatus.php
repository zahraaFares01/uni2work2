<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\SystemNotification|null $notification
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus query()
 * @mixin \Eloquent
 */
class UserNotificationStatus extends Model
{
    protected $fillable = [
        'user_id',
        'system_notification_id',
        'read_at'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(SystemNotification::class);
    }
}