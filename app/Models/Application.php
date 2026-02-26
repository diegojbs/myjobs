<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'platform_id',
        'position_title',
        'company_name',
        'application_date',
        'status',
        'next_follow_up_at',
        'job_url',
        'salary_offered',
        'currency',
        'is_remote',
        'contact_name',
        'contact_email',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'application_date' => 'date',
            'next_follow_up_at' => 'datetime',
            'is_remote' => 'boolean',
            'salary_offered' => 'decimal:2',
            'status' => ApplicationStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (Application $application) {
            if (empty($application->status)) {
                $application->status = ApplicationStatus::DRAFT;
            }
        });
    }

    /**
     * Get the user that owns the application.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the platform for this application.
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    /**
     * Get the status logs for the application.
     */
    public function statusLogs(): HasMany
    {
        return $this->hasMany(ApplicationStatusLog::class)->orderBy('changed_at', 'desc');
    }

    /**
     * Get formatted salary.
     */
    public function getFormattedSalaryAttribute(): ?string
    {
        if ($this->salary_offered) {
            return number_format($this->salary_offered, 2) . ' ' . $this->currency;
        }
        return null;
    }

    /**
     * Scope to filter by user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeWithStatus($query, ApplicationStatus $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter pending follow-ups.
     */
    public function scopePendingFollowUp($query)
    {
        return $query->whereNotNull('next_follow_up_at')
            ->where('next_follow_up_at', '<=', now());
    }
}
