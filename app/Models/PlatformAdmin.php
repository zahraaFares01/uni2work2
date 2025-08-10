<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $access_level
 * @property string|null $last_login
 * @property array<array-key, mixed>|null $permissions
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AuditLog> $auditLogs
 * @property-read int|null $audit_logs_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereAccessLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereLastLogin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin wherePermissions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformAdmin withoutTrashed()
 * @mixin \Eloquent
 */
class PlatformAdmin extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'access_level',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'admin_id');
    }
}