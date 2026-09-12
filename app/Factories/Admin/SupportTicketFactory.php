<?php

namespace App\Factories\Admin;

use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class SupportTicketFactory
{
    /**
     * Get paginated support tickets with advanced filters.
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = SupportTicket::query()
            ->with(['user', 'order', 'assignedAgent'])
            ->withCount('messages');

        // Filter by Status
        $status = $filters['status'] ?? null;
        if (! empty($status) && $status !== 'all') {
            if ($status === 'breached') {
                $query->whereNotIn('status', ['resolved', 'closed'])
                    ->whereNotNull('sla_due_at')
                    ->where('sla_due_at', '<', now());
            } else {
                $query->where('status', $status);
            }
        }

        // Filter by Priority
        $priority = $filters['priority'] ?? null;
        if (! empty($priority) && $priority !== 'all') {
            $query->where('priority', $priority);
        }

        // Filter by Assigned Agent
        $assignedTo = $filters['assigned_to'] ?? null;
        if (! empty($assignedTo) && $assignedTo !== 'all') {
            if ($assignedTo === 'unassigned') {
                $query->whereNull('assigned_to');
            } else {
                $query->where('assigned_to', (int) $assignedTo);
            }
        }

        // Search in subject, ID, customer name, email, or phone
        $search = $filters['search'] ?? null;
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        return $query->latest('id')->paginate($perPage);
    }

    /**
     * Find a ticket with full relations for detail view.
     */
    public function findWithDetails(int $id): SupportTicket
    {
        return SupportTicket::query()
            ->with(['user', 'order', 'assignedAgent', 'messages.user'])
            ->findOrFail($id);
    }

    /**
     * Create a new support ticket and calculate SLA.
     */
    public function createTicket(array $data, ?string $initialMessage = null): SupportTicket
    {
        $priority = $data['priority'] ?? 'medium';
        $slaDueAt = $this->calculateSlaDueAt($priority);

        $ticket = SupportTicket::query()->create([
            'user_id' => $data['user_id'],
            'order_id' => $data['order_id'] ?? null,
            'channel' => $data['channel'] ?? 'direct_support',
            'status' => 'open',
            'subject' => $data['subject'],
            'priority' => $priority,
            'assigned_to' => $data['assigned_to'] ?? null,
            'sla_due_at' => $slaDueAt,
        ]);

        if (! empty($initialMessage)) {
            $ticket->messages()->create([
                'user_id' => $data['user_id'],
                'sender_type' => 'customer',
                'message' => $initialMessage,
            ]);
        }

        return $ticket;
    }

    /**
     * Add a reply to a ticket thread.
     */
    public function addReply(int $ticketId, int $userId, string $senderType, string $message, ?string $newStatus = null): SupportTicketMessage
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);

        $reply = $ticket->messages()->create([
            'user_id' => $userId,
            'sender_type' => $senderType,
            'message' => $message,
        ]);

        if (! empty($newStatus)) {
            $ticket->status = $newStatus;
            if (in_array($newStatus, ['resolved', 'closed'])) {
                $ticket->resolved_at = now();
            }
        } elseif ($senderType === 'agent' && $ticket->status === 'open') {
            $ticket->status = 'in_progress';
        }

        $ticket->save();

        return $reply;
    }

    /**
     * Assign a ticket to a support agent.
     */
    public function assignTo(int $ticketId, ?int $agentId): SupportTicket
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $ticket->assigned_to = $agentId;
        $ticket->save();

        return $ticket;
    }

    /**
     * Escalate a ticket to supervisor / operations manager.
     */
    public function escalate(int $ticketId, ?string $reason = null): SupportTicket
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $ticket->status = 'escalated';
        $ticket->escalated_at = now();
        $ticket->priority = 'urgent';

        // Recalculate urgent SLA (15 minutes from escalation)
        $ticket->sla_due_at = now()->addMinutes(15);
        $ticket->save();

        if (! empty($reason)) {
            $ticket->messages()->create([
                'user_id' => auth()->id() ?? $ticket->user_id,
                'sender_type' => 'agent',
                'message' => '⚠️ Issue escalated: '.$reason,
            ]);
        }

        return $ticket;
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(int $ticketId, string $status, ?string $responseMessage = null, ?int $agentId = null): SupportTicket
    {
        $ticket = SupportTicket::query()->findOrFail($ticketId);
        $ticket->status = $status;

        if (in_array($status, ['resolved', 'closed'])) {
            $ticket->resolved_at = now();
        }

        $ticket->save();

        if (! empty($responseMessage)) {
            $ticket->messages()->create([
                'user_id' => $agentId ?? auth()->id() ?? $ticket->user_id,
                'sender_type' => 'agent',
                'message' => $responseMessage,
            ]);
        }

        return $ticket;
    }

    /**
     * Get summary metrics for tickets.
     */
    public function getMetrics(): array
    {
        $total = SupportTicket::query()->count();
        $open = SupportTicket::query()->where('status', 'open')->count();
        $inProgress = SupportTicket::query()->where('status', 'in_progress')->count();
        $escalated = SupportTicket::query()->where('status', 'escalated')->count();
        $resolved = SupportTicket::query()->whereIn('status', ['resolved', 'closed'])->count();

        $breached = SupportTicket::query()
            ->whereNotIn('status', ['resolved', 'closed'])
            ->whereNotNull('sla_due_at')
            ->where('sla_due_at', '<', now())
            ->count();

        return compact('total', 'open', 'inProgress', 'escalated', 'resolved', 'breached');
    }

    /**
     * Get list of support agents available for assignment.
     */
    public function getAvailableAgents(): Collection
    {
        return User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'support_agent']))
            ->get(['id', 'name', 'email']);
    }

    /**
     * Calculate SLA deadline based on priority.
     */
    protected function calculateSlaDueAt(string $priority): Carbon
    {
        return match ($priority) {
            'urgent' => now()->addMinutes(15),
            'high' => now()->addMinutes(30),
            'low' => now()->addHours(6),
            default => now()->addHours(2),
        };
    }
}
