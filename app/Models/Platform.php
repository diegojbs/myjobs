<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class Platform extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'url',
        'platform_username',
        'platform_password',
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
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the platform.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the applications for this platform.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Encrypt the platform password when setting.
     */
    public function setPlatformPasswordAttribute(?string $value): void
    {
        if ($value !== null && $value !== '') {
            $this->attributes['platform_password'] = Crypt::encryptString($value);
        } else {
            $this->attributes['platform_password'] = null;
        }
    }

    /**
     * Decrypt the platform password when getting.
     */
    public function getPlatformPasswordAttribute(?string $value): ?string
    {
        if ($value !== null && $value !== '') {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    /**
     * Get masked password for display.
     */
    public function getMaskedPasswordAttribute(): string
    {
        if ($this->platform_password) {
            return str_repeat('*', 12);
        }
        return '';
    }
}
