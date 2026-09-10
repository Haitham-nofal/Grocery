<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessRefundRequest;
use App\Http\Requests\Admin\UpdateTicketStatusRequest;
use App\Services\Admin\SupportTicketService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function __construct(
        protected SupportTicketService $supportService
    ) {}

    public function overview(): View
    {
        $overview = $this->supportService->getSupportOverview();
        $handoffs = $this->supportService->getHumanHandoffs();

        return view('admin.support.overview', compact('overview', 'handoffs'));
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
        $status = $request->query('status', 'all');
        $tickets = $this->supportService->getSupportTickets($status);

        return view('admin.support.tickets', compact('tickets', 'status'));
    }

    public function showTicket(int $id): View
    {
        $ticket = $this->supportService->getTicketDetails($id);

        return view('admin.support.show', compact('ticket'));
    }

    public function updateTicketStatus(UpdateTicketStatusRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $this->supportService->updateTicketStatus(
            $id,
            $validated['status'],
            $validated['response_message'] ?? null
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
