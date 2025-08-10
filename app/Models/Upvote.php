<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read Model|\Eloquent $upvoteable
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote query()
 * @mixin \Eloquent
 */
class Upvote extends Model
{
    public function upvoteable(): MorphTo
    {
        return $this->morphTo();
    }
}