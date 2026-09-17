<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationChallenge extends Model
{
    use HasFactory, HasUuids;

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
        'device_name',
        'ip_address',
        'attempts',
        'expires_at',
        'verified_at',
        'used_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'otp_hash',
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
}
