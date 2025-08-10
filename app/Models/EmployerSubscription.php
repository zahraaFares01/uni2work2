<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $employer_id
 * @property int $package_id
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property string $payment_status
 * @property string|null $stripe_subscription_id
 * @property string|null $payment_method
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Employer $employer
 * @property-read \App\Models\EmployerPackage $package
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereEmployerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription wherePackageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereStripeSubscriptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerSubscription withoutTrashed()
 * @mixin \Eloquent
 */
class EmployerSubscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employer_id',
        'package_id',
        'start_date',
        'end_date',
        'payment_status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(EmployerPackage::class);
    }

    public function isActive(): bool
    {
        return $this->payment_status === 'paid' && 
               $this->end_date->greaterThan(now());
    }
}