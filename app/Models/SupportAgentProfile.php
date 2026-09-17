<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportAgentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department',
        'max_concurrent_chats',
        'status',
        'shift_start',
        'shift_end',
        'internal_extension',
    ];

    protected function casts(): array
    {
        return [
            'max_concurrent_chats' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
