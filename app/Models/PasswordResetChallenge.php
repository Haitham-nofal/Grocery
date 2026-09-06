<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordResetChallenge extends Model
{
    use HasUuids;

    public const OtpLength = 4;

    public const OtpLifetimeMinutes = 10;

    public const MaximumAttempts = 5;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'channel',
        'destination',
        'otp_hash',
        'attempts',
        'verified_at',
        'reset_token',
        'expires_at',
        'used_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'otp_hash',
        'reset_token',
    ];

    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'verified_at' => 'datetime',
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isAvailable(): bool
    {
        return $this->used_at === null
            && $this->expires_at->isFuture()
            && $this->attempts < self::MaximumAttempts;
    }

    public function isVerifiedAndReady(): bool
    {
        return $this->used_at === null
            && $this->verified_at !== null
            && $this->reset_token !== null
            && $this->expires_at->isFuture();
    }
}
