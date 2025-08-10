<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{
    BelongsTo,
    HasMany,
    HasOne
};

/**
 * @property int $id
 * @property int $user_id
 * @property string $company_name
 * @property string $industry
 * @property string $company_size
 * @property string $website
 * @property string|null $company_reg_number
 * @property string|null $logo_url
 * @property string $description
 * @property string $hr_contact_email
 * @property int $is_verified
 * @property string|null $verification_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JobListing> $jobListings
 * @property-read int|null $job_listings_count
 * @property-read \App\Models\EmployerSubscription|null $subscription
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TalentPool> $talentPools
 * @property-read int|null $talent_pools_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereCompanyRegNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereCompanySize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereHrContactEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereIsVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereLogoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereVerificationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employer withoutTrashed()
 * @mixin \Eloquent
 */
class Employer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_name',
        'industry',
        'company_size',
        'website',
        'company_reg_number',
        'logo_url',
        'description',
        'hr_contact_email',
        'is_verified',
        'verification_date'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verification_date' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(EmployerSubscription::class);
    }

    public function talentPools(): HasMany
    {
        return $this->hasMany(TalentPool::class);
    }
}