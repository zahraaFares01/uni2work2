<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property int $job_postings_limit
 * @property int $talent_pool_limit
 * @property int $analytics_access
 * @property int $premium_support
 * @property array<array-key, mixed>|null $branding_options
 * @property numeric $price
 * @property string $billing_cycle
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployerSubscription> $subscriptions
 * @property-read int|null $subscriptions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereAnalyticsAccess($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereBillingCycle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereBrandingOptions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereJobPostingsLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage wherePremiumSupport($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereTalentPoolLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployerPackage withoutTrashed()
 * @mixin \Eloquent
 */
class EmployerPackage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'job_postings_limit',
        'talent_pool_limit',
        'price',
        'billing_cycle'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'branding_options' => 'array'
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(EmployerSubscription::class);
    }

    public function isPremium(): bool
    {
        return $this->analytics_access && $this->premium_support;
    }
}