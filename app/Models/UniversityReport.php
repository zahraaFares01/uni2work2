<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
class UniversityReport extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'admin_id',
        'report_type',
        'status',
        'file_path'
    ];

    protected $casts = [
        'filters' => 'array',
        'generated_at' => 'datetime'
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(UniversityAdmin::class, 'admin_id');
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function markAsCompleted(string $path)
    {
        $this->update([
            'status' => 'completed',
            'file_path' => $path,
            'generated_at' => now()
        ]);
    }
}