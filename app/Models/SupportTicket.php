<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'channel',
        'status',
        'subject',
        'priority',
        'assigned_to',
        'sla_due_at',
        'escalated_at',
        'resolved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sla_due_at' => 'datetime',
            'escalated_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'support_ticket_id')->oldest('created_at');
    }

    /**
     * Determine if ticket breached its SLA.
     */
    public function isSlaBreached(): bool
    {
        if (in_array($this->status, ['resolved', 'closed'])) {
            return false;
        }

        return $this->sla_due_at !== null && now()->isAfter($this->sla_due_at);
    }

    /**
     * Get human-readable SLA indicator.
     */
    public function getSlaStatusAttribute(): array
    {
        if (in_array($this->status, ['resolved', 'closed'])) {
            return ['status' => 'resolved', 'label' => 'Resolved', 'badge' => 'bg-secondary'];
        }

        if ($this->sla_due_at === null) {
            return ['status' => 'no_sla', 'label' => 'No SLA', 'badge' => 'bg-secondary'];
        }

        if (now()->isAfter($this->sla_due_at)) {
            return [
                'status' => 'breached',
                'label' => 'Breached ('.$this->sla_due_at->diffForHumans().')',
                'badge' => 'bg-danger',
            ];
        }

        $remainingMinutes = now()->diffInMinutes($this->sla_due_at, false);
        if ($remainingMinutes <= 15) {
            return [
                'status' => 'urgent',
                'label' => 'Due in '.$this->sla_due_at->diffForHumans(now(), Carbon::DIFF_RELATIVE_TO_NOW, true),
                'badge' => 'bg-warning text-dark',
            ];
        }

        return [
            'status' => 'on_track',
            'label' => $this->sla_due_at->diffForHumans(now(), Carbon::DIFF_RELATIVE_TO_NOW, true).' left',
            'badge' => 'bg-info',
        ];
    }
}
