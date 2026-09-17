<?php

namespace App\Services\Admin;

use App\Factories\Admin\SupportAgentFactory;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SupportAgentService
{
    public function __construct(
        protected SupportAgentFactory $supportAgentFactory
    ) {}

    /**
     * Get all support agents.
     */
    public function getSupportAgents(): Collection
    {
        return $this->supportAgentFactory->all();
    }

    /**
     * Get details of a single support agent.
     */
    public function getSupportAgent(int $id): User
    {
        return $this->supportAgentFactory->find($id);
    }

    /**
     * Store a new support agent and their profile.
     */
    public function storeSupportAgent(array $data): User
    {
        return $this->supportAgentFactory->create($data);
    }

    /**
     * Update a support agent.
     */
    public function updateSupportAgent(int|User $user, array $data): bool
    {
        return $this->supportAgentFactory->update($user, $data);
    }
}
