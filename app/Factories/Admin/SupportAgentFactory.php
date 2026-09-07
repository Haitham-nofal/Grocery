<?php

namespace App\Factories\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SupportAgentFactory
{
    /**
     * Get all customer support agents with profiles.
     */
    public function all(): Collection
    {
        return User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'support_agent'))
            ->with(['role', 'supportProfile'])
            ->withCount('supportTickets')
            ->latest('id')
            ->get();
    }

    /**
     * Find a customer support agent by ID with their relations.
     */
    public function find(int $id): User
    {
        return User::query()
            ->whereHas('role', fn ($q) => $q->where('name', 'support_agent'))
            ->with(['role', 'supportProfile'])
            ->withCount('supportTickets')
            ->findOrFail($id);
    }

    /**
     * Create and persist a new customer support agent along with their profile.
     */
    public function create(array $data): User
    {
        $role = $this->findRole();

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role_id' => $role->id,
            'mfa_enabled' => false,
        ]);

        $user->supportProfile()->create([
            'department' => $data['department'] ?? 'general',
            'max_concurrent_chats' => $data['max_concurrent_chats'] ?? 4,
            'status' => $data['status'] ?? 'available',
            'shift_start' => $data['shift_start'] ?? '09:00:00',
            'shift_end' => $data['shift_end'] ?? '17:00:00',
            'internal_extension' => $data['internal_extension'] ?? null,
        ]);

        return $user;
    }

    /**
     * Update a support agent and/or their profile.
     */
    public function update(int|User $user, array $data): bool
    {
        $model = $user instanceof User ? $user : $this->find($user);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $userData = array_intersect_key($data, array_flip(['name', 'email', 'phone', 'password']));
        if (! empty($userData)) {
            $model->update($userData);
        }

        $profileData = array_intersect_key($data, array_flip([
            'department', 'max_concurrent_chats', 'status',
            'shift_start', 'shift_end', 'internal_extension',
        ]));

        if (! empty($profileData) && $model->supportProfile) {
            $model->supportProfile->update($profileData);
        }

        return true;
    }

    /**
     * Get or create the support agent role.
     */
    public function findRole(): Role
    {
        return Role::firstOrCreate(['name' => 'support_agent']);
    }
}
