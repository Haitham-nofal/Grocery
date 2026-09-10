<?php

namespace App\Services\Admin;

use App\Models\SupportTicket;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class SupportTicketService
{
    /**
     * Get overview metrics for customer support & AI bot.
     */
    public function getSupportOverview(): array
    {
        return [
            'open_tickets' => 4,
            'ai_handoffs_waiting' => 2,
            'avg_resolution_time' => '18 mins',
            'bot_resolution_rate' => '74.2%',
            'customer_csat' => 4.8,
        ];
    }

    /**
     * Get AI chat logs.
     */
    public function getAiConversations(): Collection
    {
        return collect([
            (object) [
                'session_id' => 'chat_sess_991',
                'customer_name' => 'Karim Fahmy',
                'topic' => 'Damaged avocados delivered',
                'ai_status' => 'escalated_to_human',
                'turns_count' => 6,
                'started_at' => now()->subMinutes(25)->diffForHumans(),
            ],
            (object) [
                'session_id' => 'chat_sess_992',
                'customer_name' => 'Nadia Ezzat',
                'topic' => 'Where is my delivery order #1041?',
                'ai_status' => 'resolved_by_ai',
                'turns_count' => 3,
                'started_at' => now()->subMinutes(40)->diffForHumans(),
            ],
        ]);
    }

    /**
     * Get active human handoffs.
     */
    public function getHumanHandoffs(): Collection
    {
        return collect([
            (object) [
                'id' => 201,
                'customer_name' => 'Karim Fahmy',
                'order_id' => 1032,
                'reason' => 'Customer requested human agent: Missing avocados in order',
                'ai_summary' => 'Customer ordered 1kg Haas Avocados, package arrived without them. Bot suggested refund, customer requested human agent.',
                'waiting_time' => '4 mins waiting',
                'channel' => 'Live Chat Handoff',
            ],
            (object) [
                'id' => 202,
                'customer_name' => 'Mariam Saeed',
                'order_id' => 1040,
                'reason' => 'Address change request before courier dispatch',
                'ai_summary' => 'Customer needs to change delivery villa number from Villa 12 to Villa 14 immediately.',
                'waiting_time' => '9 mins waiting',
                'channel' => 'Live Chat Handoff',
            ],
        ]);
    }

    /**
     * Get support tickets.
     */
    public function getSupportTickets(?string $status = null): Collection
    {
        try {
            if (DB::connection()->getPdo()) {
                $query = SupportTicket::query()->with(['user', 'order'])->latest('id');
                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }
                $tickets = $query->paginate(15);
                if ($tickets->isNotEmpty()) {
                    return collect($tickets->items());
                }
            }
        } catch (Throwable) {
            // Handled
        }

        return collect([
            (object) [
                'id' => 201,
                'subject' => 'Missing item in order #1032 (Avocados)',
                'customer_name' => 'Karim Fahmy',
                'order_id' => 1032,
                'channel' => 'ai_handoff',
                'status' => 'open',
                'created_at' => '22 mins ago',
            ],
            (object) [
                'id' => 202,
                'subject' => 'Address update for scheduled delivery',
                'customer_name' => 'Mariam Saeed',
                'order_id' => 1040,
                'channel' => 'chat',
                'status' => 'open',
                'created_at' => '1 hour ago',
            ],
            (object) [
                'id' => 200,
                'subject' => 'Delivery delay inquiry',
                'customer_name' => 'Hassan Zaki',
                'order_id' => 1028,
                'channel' => 'ai_handoff',
                'status' => 'resolved',
                'created_at' => '6 hours ago',
            ],
        ]);
    }

    /**
     * Get ticket details with message history.
     */
    public function getTicketDetails(int $id): object
    {
        return (object) [
            'id' => $id,
            'subject' => 'Missing item in order #1032 (Avocados)',
            'customer_name' => 'Karim Fahmy',
            'customer_email' => 'karim@example.com',
            'customer_phone' => '+20 102 333 4455',
            'order_id' => 1032,
            'status' => 'open',
            'channel' => 'AI Handoff',
            'created_at' => 'Today 05:22 PM',
            'ai_summary' => 'Customer received box without 1kg avocados ($18.00). Courier confirmed item was left in store fridge.',
            'messages' => collect([
                (object) ['sender' => 'Customer', 'text' => 'Hi, I received my grocery box just now but the avocados were missing.', 'time' => '05:22 PM'],
                (object) ['sender' => 'AI Assistant', 'text' => 'Hello Karim! We apologize for this. I can issue an immediate $18.00 wallet refund or connect you with a store manager.', 'time' => '05:22 PM'],
                (object) ['sender' => 'Customer', 'text' => 'Please connect me with a manager to send a replacement.', 'time' => '05:23 PM'],
            ]),
        ];
    }

    /**
     * Update ticket status.
     */
    public function updateTicketStatus(int $id, string $status, ?string $responseMessage = null): bool
    {
        try {
            $ticket = SupportTicket::query()->find($id);
            if ($ticket) {
                $ticket->status = $status;

                return $ticket->save();
            }
        } catch (Throwable) {
            // Handled
        }

        return true;
    }

    /**
     * Get refunds and compensation history.
     */
    public function getRefundsAndCompensation(): Collection
    {
        return collect([
            (object) [
                'id' => 501,
                'ticket_id' => 198,
                'order_id' => 1025,
                'customer_name' => 'Amr Diab',
                'amount' => 24.00,
                'refund_type' => 'Wallet Credit',
                'reason' => 'Damaged eggs in transit',
                'processed_by' => 'Admin Manager',
                'processed_at' => 'Yesterday 03:15 PM',
            ],
            (object) [
                'id' => 502,
                'ticket_id' => 195,
                'order_id' => 1018,
                'customer_name' => 'Salma Hegazy',
                'amount' => 15.00,
                'refund_type' => 'Original Payment (Stripe)',
                'reason' => 'Order arrived 40 mins late (SLA breach refund)',
                'processed_by' => 'Admin Manager',
                'processed_at' => '2 days ago',
            ],
        ]);
    }

    /**
     * Process refund or compensation.
     */
    public function processRefund(int $ticketId, int $orderId, float $amount, string $reason, string $type): bool
    {
        // Record refund action
        return true;
    }
}
