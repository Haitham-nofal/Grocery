<?php

namespace App\Http\Controllers\Admin;

use App\Factories\Admin\SupportTicketFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignTicketRequest;
use App\Http\Requests\Admin\ProcessRefundRequest;
use App\Http\Requests\Admin\ReplyTicketRequest;
use App\Http\Requests\Admin\UpdateTicketStatusRequest;
use App\Services\Admin\SupportTicketService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function __construct(
        protected SupportTicketFactory $ticketFactory,
        protected SupportTicketService $supportService
    ) {}

    public function overview(): View
    {
        $metrics = $this->ticketFactory->getMetrics();
        $overview = array_merge($this->supportService->getSupportOverview(), [
            'open_tickets' => $metrics['open'] + $metrics['inProgress'],
            'escalated_tickets' => $metrics['escalated'],
            'breached_sla_tickets' => $metrics['breached'],
        ]);
        $handoffs = $this->supportService->getHumanHandoffs();

        return view('admin.support.overview', compact('overview', 'handoffs', 'metrics'));
    }

    public function aiConversations(): View
    {
        $conversations = $this->supportService->getAiConversations();

        return view('admin.support.ai-conversations', compact('conversations'));
    }

    public function humanHandoffs(): View
    {
        $handoffs = $this->supportService->getHumanHandoffs();

        return view('admin.support.human-handoffs', compact('handoffs'));
    }

    public function tickets(Request $request): View
    {
        $filters = [
            'status' => $request->query('status', 'all'),
            'priority' => $request->query('priority', 'all'),
            'assigned_to' => $request->query('assigned_to', 'all'),
            'search' => $request->query('search'),
        ];

        $tickets = $this->ticketFactory->paginate($filters);
        $metrics = $this->ticketFactory->getMetrics();
        $agents = $this->ticketFactory->getAvailableAgents();

        return view('admin.support.tickets', compact('tickets', 'filters', 'metrics', 'agents'));
    }

    public function showTicket(int $id): View
    {
        $ticket = $this->ticketFactory->findWithDetails($id);
        $agents = $this->ticketFactory->getAvailableAgents();

        return view('admin.support.show', compact('ticket', 'agents'));
    }

    public function reply(ReplyTicketRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $agentId = auth()->id() ?? 1;

        $this->ticketFactory->addReply(
            $id,
            $agentId,
            'agent',
            $validated['message'],
            $validated['status'] ?? null
        );

        return back()->with('success', 'Reply sent to customer successfully.');
    }

    public function assign(AssignTicketRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $this->ticketFactory->assignTo($id, $validated['agent_id'] ?? null);

        return back()->with('success', 'Ticket assignment updated successfully.');
    }

    public function escalate(Request $request, int $id): RedirectResponse
    {
        $reason = $request->input('reason', 'Customer requested manager escalation.');
        $this->ticketFactory->escalate($id, $reason);

        return back()->with('success', "Ticket #{$id} has been escalated to Operations Management with urgent SLA.");
    }

    public function updateTicketStatus(UpdateTicketStatusRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $this->ticketFactory->updateStatus(
            $id,
            $validated['status'],
            $validated['response_message'] ?? null,
            auth()->id()
        );

        return back()->with('success', "Ticket #{$id} status updated to {$validated['status']}.");
    }

    public function refundsCompensation(): View
    {
        $refunds = $this->supportService->getRefundsAndCompensation();

        return view('admin.support.refunds', compact('refunds'));
    }

    public function processRefund(ProcessRefundRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->supportService->processRefund(
            $validated['ticket_id'],
            $validated['order_id'],
            (float) $validated['amount'],
            $validated['reason'],
            $validated['refund_type']
        );

        return back()->with('success', 'Refund/Compensation processed successfully.');
    }
}
