<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserNotificationStatus;

/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification query()
 * @mixin \Eloquent
 */
class SystemNotification extends Model
{
    protected $fillable = [
        'type',
        'title',
        'message',
        'target_roles',
        'expires_at'
    ];

    protected $casts = [
        'target_roles' => 'array',
        'expires_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function markAsReadForUser(int $userId)
    {
        UserNotificationStatus::firstOrCreate([
            'user_id' => $userId,
            'system_notification_id' => $this->id
        ]);
    }
}