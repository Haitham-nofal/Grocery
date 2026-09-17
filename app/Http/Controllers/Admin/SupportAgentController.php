<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSupportAgentRequest;
use App\Services\Admin\SupportAgentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SupportAgentController extends Controller
{
    public function __construct(
        protected SupportAgentService $supportAgentService
    ) {}

    /**
     * Display a listing of all customer support agents.
     */
    public function index(): View
    {
        $users = $this->supportAgentService->getSupportAgents();

        return view('admin.users.support-agents', compact('users'));
    }

    /**
     * Store a newly created customer support agent.
     */
    public function store(StoreSupportAgentRequest $request): RedirectResponse
    {
        $this->supportAgentService->storeSupportAgent($request->validated());

        return redirect()->route('admin.users.support-agents')->with('success', 'Customer Support Agent added successfully.');
    }
}
