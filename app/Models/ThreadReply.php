<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    MorphMany
};
use App\Models\Upvote;

/**
 * @property int $id
 * @property int $thread_id
 * @property int $user_id
 * @property string $content
 * @property \Illuminate\Database\Eloquent\Collection<int, Upvote> $upvotes
 * @property int $is_expert_answer
 * @property int $is_best_answer
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\DiscussionThread $thread
 * @property-read int|null $upvotes_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereIsBestAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereIsExpertAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereThreadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereUpvotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ThreadReply withoutTrashed()
 * @mixin \Eloquent
 */
class ThreadReply extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'thread_id',
        'user_id',
        'content'
    ];

    public function thread(): BelongsTo
    {
        return $this->belongsTo(DiscussionThread::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function upvotes(): MorphMany
    {
        return $this->morphMany(Upvote::class, 'upvoteable');
    }
}