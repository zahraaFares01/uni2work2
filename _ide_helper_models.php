<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property-read Model|\Eloquent $recommendedItem
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIRecommendation withoutTrashed()
 * @mixin \Eloquent
 */
	class AIRecommendation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Student|null $student
 * @property-read \App\Models\University|null $university
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AlumniEmployment withoutTrashed()
 * @mixin \Eloquent
 */
	class AlumniEmployment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $job_listing_id
 * @property string $cover_letter
 * @property string|null $application_answers
 * @property string $status
 * @property float $fit_score
 * @property int|null $rejected_by
 * @property string|null $rejection_reason
 * @property \Illuminate\Support\Carbon $applied_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInterview> $interviews
 * @property-read int|null $interviews_count
 * @property-read \App\Models\JobListing $jobListing
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereApplicationAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereAppliedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereCoverLetter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereFitScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereRejectedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereRejectionReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Application withoutTrashed()
 * @mixin \Eloquent
 */
	class Application extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string $event
 * @property string|null $model_type
 * @property int|null $model_id
 * @property string|null $properties
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent|null $model
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog recent()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereProperties($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserId($value)
 * @mixin \Eloquent
 */
	class AuditLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $icon_url
 * @property string $description
 * @property string $tier
 * @property string $criteria
 * @property int $xp_value
 * @property int $is_secret
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAchievement> $achievements
 * @property-read int|null $achievements_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereCriteria($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereIconUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereIsSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereTier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereXpValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge withoutTrashed()
 * @mixin \Eloquent
 */
	class Badge extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $moderator_id
 * @property string $action
 * @property string $target_type
 * @property int $target_id
 * @property string $reason
 * @property array<array-key, mixed>|null $snapshot_before
 * @property array<array-key, mixed>|null $snapshot_after
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $moderator
 * @property-read Model|\Eloquent $target
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog recentActions($days = 30)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereModeratorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereSnapshotAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereSnapshotBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereTargetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereTargetType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContentModerationLog whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class ContentModerationLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $provider
 * @property string $duration
 * @property string $difficulty_level
 * @property string $url
 * @property string $description
 * @property numeric $cost
 * @property int|null $average_rating
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Skill> $skills
 * @property-read int|null $skills_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\University> $universities
 * @property-read int|null $universities_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereAverageRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereDifficultyLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Course withoutTrashed()
 * @mixin \Eloquent
 */
	class Course extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $course_id
 * @property int $skill_id
 * @property int $coverage_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill highCoverage()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCoverageLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CourseSkill whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class CourseSkill extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $university_id
 * @property string $program_name
 * @property int $course_id
 * @property string $skill_coverage
 * @property int $credit_hours
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\University $university
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereCreditHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereProgramName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereSkillCoverage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereUniversityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CurriculumMapping whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class CurriculumMapping extends \Eloquent {}
}

namespace App\Models{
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
	class DiscussionThread extends \Eloquent {}
}

namespace App\Models{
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
	class Employer extends \Eloquent {}
}

namespace App\Models{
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
	class EmployerPackage extends \Eloquent {}
}

namespace App\Models{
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
	class EmployerSubscription extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $question
 * @property string $category
 * @property string $difficulty
 * @property string|null $sample_answer
 * @property string|null $keywords
 * @property int $usage_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInterview> $interviews
 * @property-read int|null $interviews_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion forCategory($category)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion technical()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereDifficulty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereQuestion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereSampleAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion whereUsageCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestion withoutTrashed()
 * @mixin \Eloquent
 */
	class InterviewQuestion extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\StudentInterview|null $interview
 * @property-read \App\Models\InterviewQuestion|null $question
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestionPivot newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestionPivot newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InterviewQuestionPivot query()
 */
	class InterviewQuestionPivot extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employer_id
 * @property string $title
 * @property string $description
 * @property string $location
 * @property string $job_type
 * @property string $salary_range
 * @property \Illuminate\Support\Carbon $application_deadline
 * @property bool $is_remote
 * @property string $experience_level
 * @property bool $is_active
 * @property int $view_count
 * @property array<array-key, mixed> $requirements
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application> $applications
 * @property-read int|null $applications_count
 * @property-read \App\Models\Employer $employer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Skill> $requiredSkills
 * @property-read int|null $required_skills_count
 * @method static \Database\Factories\JobListingFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereApplicationDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereEmployerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereExperienceLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereIsRemote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereJobType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereRequirements($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereSalaryRange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing whereViewCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobListing withoutTrashed()
 */
	class JobListing extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $job_listing_id
 * @property int $skill_id
 * @property string $importance
 * @property int|null $minimum_experience In months
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\JobListing $job
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereImportance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereMinimumExperience($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JobRequiredSkill whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class JobRequiredSkill extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $content
 * @property bool $is_read
 * @property string|null $read_at
 * @property array<array-key, mixed>|null $attachments
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $receiver
 * @property-read \App\Models\User $sender
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereAttachments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereReadAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereReceiverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Message withoutTrashed()
 * @mixin \Eloquent
 */
	class Message extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $type
 * @property string $title
 * @property string $message
 * @property string|null $notifiable_type
 * @property int|null $notifiable_id
 * @property bool $is_read
 * @property string|null $action_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent|null $notifiable
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereActionUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereNotifiableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereNotifiableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Notification withoutTrashed()
 * @mixin \Eloquent
 */
	class Notification extends \Eloquent {}
}

namespace App\Models{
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
	class PlatformAdmin extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property string $prediction_type
 * @property float $value
 * @property float $confidence_score
 * @property string $model_version
 * @property array<array-key, mixed> $influencing_factors
 * @property string $predicted_at
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereConfidenceScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereInfluencingFactors($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereModelVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome wherePredictedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome wherePredictionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PredictedOutcome withoutTrashed()
 * @mixin \Eloquent
 */
	class PredictedOutcome extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property string $career_goal
 * @property string $target_job_title
 * @property string $target_industry
 * @property string $current_stage
 * @property string|null $milestones
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $activeSteps
 * @property-read int|null $active_steps_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $steps
 * @property-read int|null $steps_count
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCareerGoal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereCurrentStage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereMilestones($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereTargetIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereTargetJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Roadmap withoutTrashed()
 * @mixin \Eloquent
 */
	class Roadmap extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $roadmap_id
 * @property string $step_type
 * @property string $title
 * @property string $description
 * @property string|null $related_type
 * @property int|null $related_id
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property bool $completed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Model|\Eloquent|null $related
 * @property-read \App\Models\Roadmap $roadmap
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRelatedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRelatedType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereRoadmapId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereStepType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapStep withoutTrashed()
 * @mixin \Eloquent
 */
	class RoadmapStep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $target_role
 * @property string $experience_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RoadmapStep> $steps
 * @property-read int|null $steps_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereExperienceLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereTargetRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoadmapTemplate withoutTrashed()
 * @mixin \Eloquent
 */
	class RoadmapTemplate extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $task_type
 * @property string $status
 * @property array<array-key, mixed>|null $parameters
 * @property string|null $error_message
 * @property int $attempts
 * @property \Illuminate\Support\Carbon $scheduled_at
 * @property string|null $started_at
 * @property string|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask pending()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereErrorMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereParameters($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereTaskType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScheduledTask whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class ScheduledTask extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property string|null $description
 * @property string|null $icon_url
 * @property int $market_demand_score
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Course> $courses
 * @property-read int|null $courses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JobListing> $jobListings
 * @property-read int|null $job_listings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SkillTrend> $trends
 * @property-read int|null $trends_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereIconUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereMarketDemandScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Skill withoutTrashed()
 * @mixin \Eloquent
 */
	class Skill extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $skill_id
 * @property int $demand_score
 * @property string $region
 * @property string $industry
 * @property string $trend_date
 * @property string|null $supporting_data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend forIndustry($industry)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend forRegion($region)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereDemandScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereRegion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereSupportingData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereTrendDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillTrend withoutTrashed()
 * @mixin \Eloquent
 */
	class SkillTrend extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $university_id
 * @property string $phone
 * @property string $location
 * @property string $graduation_year
 * @property string $degree_type
 * @property string $major
 * @property numeric|null $gpa
 * @property string|null $bio
 * @property string|null $profile_picture
 * @property string|null $resume_url
 * @property string|null $linkedin_url
 * @property array<array-key, mixed>|null $social_links
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAchievement> $achievements
 * @property-read int|null $achievements_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentActivityLog> $activityLogs
 * @property-read int|null $activity_logs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application> $applications
 * @property-read int|null $applications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Course> $courses
 * @property-read int|null $courses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInterview> $interviews
 * @property-read int|null $interviews_count
 * @property-read \App\Models\StudentPortfolio|null $portfolio
 * @property-read \App\Models\Roadmap|null $roadmap
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Skill> $skills
 * @property-read int|null $skills_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TalentPool> $talentPools
 * @property-read int|null $talent_pools_count
 * @property-read \App\Models\University $university
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\StudentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereDegreeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGpa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGraduationYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereLinkedinUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMajor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereProfilePicture($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereResumeUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereSocialLinks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUniversityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student withoutTrashed()
 */
	class Student extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $badge_id
 * @property string $title
 * @property string $description
 * @property string|null $evidence_urls
 * @property string $awarded_at
 * @property int $is_verified
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Badge $badge
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereAwardedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereBadgeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereEvidenceUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereIsVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAchievement withoutTrashed()
 * @mixin \Eloquent
 */
	class StudentAchievement extends \Eloquent {}
}

namespace App\Models{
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
	class StudentActivityLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $course_id
 * @property string $status
 * @property int $progress_percentage
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Course $course
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCourseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereProgressPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentCourse whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class StudentCourse extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int|null $job_listing_id
 * @property string|null $preparation_notes
 * @property \Illuminate\Database\Eloquent\Collection<int, \App\Models\InterviewQuestion> $questions
 * @property string|null $feedback
 * @property string $result
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\JobListing|null $jobListing
 * @property-read int|null $questions_count
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereFeedback($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereJobListingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview wherePreparationNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereQuestions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereResult($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInterview withoutTrashed()
 * @mixin \Eloquent
 */
	class StudentInterview extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property string $project_title
 * @property string $description
 * @property array<array-key, mixed> $skills_used
 * @property array<array-key, mixed> $media_urls
 * @property string $project_date
 * @property int $is_public
 * @property int $view_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $featured_image
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereIsPublic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereMediaUrls($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereProjectDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereProjectTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereSkillsUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio whereViewCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPortfolio withoutTrashed()
 * @mixin \Eloquent
 */
	class StudentPortfolio extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Skill|null $skill
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentSkill query()
 * @mixin \Eloquent
 */
	class StudentSkill extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemNotification query()
 * @mixin \Eloquent
 */
	class SystemNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Database\Factories\SystemSettingFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting query()
 * @mixin \Eloquent
 */
	class SystemSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employer_id
 * @property string $name
 * @property array<array-key, mixed> $filter_criteria
 * @property int $student_count
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Employer $employer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereEmployerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereFilterCriteria($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereStudentCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPool withoutTrashed()
 * @mixin \Eloquent
 */
	class TalentPool extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $talent_pool_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\TalentPool $talentPool
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereTalentPoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TalentPoolStudent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class TalentPoolStudent extends \Eloquent {}
}

namespace App\Models{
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
	class ThreadReply extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $location
 * @property string $website
 * @property string $accreditation_status
 * @property string|null $founded_year
 * @property string|null $logo_url
 * @property string|null $description
 * @property string|null $ranking_data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UniversityAdmin> $admins
 * @property-read int|null $admins_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Course> $courses
 * @property-read int|null $courses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereAccreditationStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereFoundedYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereLogoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereRankingData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|University withoutTrashed()
 * @mixin \Eloquent
 */
	class University extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $university_id
 * @property string $department
 * @property string $position
 * @property string $access_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UniversityReport> $reports
 * @property-read int|null $reports_count
 * @property-read \App\Models\University $university
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereAccessLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUniversityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityAdmin withoutTrashed()
 * @mixin \Eloquent
 */
	class UniversityAdmin extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $admin_id
 * @property string $report_type
 * @property array<array-key, mixed> $filters
 * @property string $report_hash
 * @property string|null $file_path
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $generated_at
 * @property string|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\UniversityAdmin $admin
 * @property-read \App\Models\University|null $university
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereAdminId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereFilters($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereGeneratedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereReportHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereReportType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UniversityReport withoutTrashed()
 * @mixin \Eloquent
 */
	class UniversityReport extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read Model|\Eloquent $upvoteable
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Upvote query()
 * @mixin \Eloquent
 */
	class Upvote extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string $timezone
 * @property string $status
 * @property string $locale
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Notification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $profile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Models\Employer|null $employer
 * @property-read \App\Models\PlatformAdmin|null $platformAdmin
 * @property-read \App\Models\Student|null $student
 * @property-read \App\Models\UniversityAdmin|null $universityAdmin
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\SystemNotification|null $notification
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotificationStatus query()
 * @mixin \Eloquent
 */
	class UserNotificationStatus extends \Eloquent {}
}

