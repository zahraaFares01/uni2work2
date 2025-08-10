<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    HasMany
};

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $content
 * @property string $category
 * @property int $view_count
 * @property int $is_pinned
 * @property int $is_locked
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ThreadReply> $replies
 * @property-read int|null $replies_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereIsLocked($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereIsPinned($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread whereViewCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DiscussionThread withoutTrashed()
 * @mixin \Eloquent
 */
class DiscussionThread extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'category'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ThreadReply::class)
            ->withCount('upvotes')
            ->orderByDesc('is_best_answer')
            ->orderByDesc('upvotes_count');
    }

    public function markSolution(ThreadReply $reply)
    {
        $this->replies()->update(['is_best_answer' => false]);
        $reply->update(['is_best_answer' => true]);
    }
}