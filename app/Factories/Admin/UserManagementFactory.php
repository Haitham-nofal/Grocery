<?php

namespace App\Factories\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserManagementFactory
{
    /**
     * Get users filtered by role and/or search term.
     */
    public function getUsers(?string $role = null, ?string $search = null): Collection
    {
        $query = User::query()
            ->with(['roles', 'deliveryProfile', 'supportProfile'])
            ->withCount('orders')
            ->latest('id');

        if ($role && $role !== 'all') {
            $query->role($role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    /**
     * Get a single user with role-specific eager-loaded relations.
     */
    public function getUserWithRelations(int $id): User
    {
        $user = User::query()
            ->with(['roles', 'deliveryProfile', 'supportProfile'])
            ->withCount(['orders', 'addresses', 'deliveries', 'supportTickets', 'chats'])
            ->withSum('orders as total_spent', 'total')
            ->findOrFail($id);

        $user->setRelation(
            'addresses',
            $user->addresses()->get()
        );

        $user->setRelation(
            'recent_orders',
            $user->orders()->latest('id')->limit(10)->get()
        );

        $user->setRelation(
            'recent_deliveries',
            $user->deliveries()->with('order')->latest('id')->limit(10)->get()
        );

        $user->setRelation(
            'recent_tickets',
            $user->supportTickets()->latest('id')->limit(10)->get()
        );

        return $user;
    }

    /**
     * Find a user by ID.
     */
    public function find(int $id): User
    {
        return User::query()->findOrFail($id);
    }

    /**
     * Create and persist a new user in the database.
     */
    public function create(array $attributes): User
    {
        $roleId = $attributes['role_id'] ?? null;
        unset($attributes['role_id']);

        $user = User::query()->create($attributes);

        if ($roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $user->assignRole($role);
            }
        }

        return $user;
    }

    /**
     * Update an existing user in the database.
     */
    public function update(int|User $user, array $attributes): bool
    {
        $model = $user instanceof User ? $user : $this->find($user);

        if (empty($attributes['password'])) {
            unset($attributes['password']);
        }

        if (isset($attributes['role_id'])) {
            $role = Role::find($attributes['role_id']);
            if ($role) {
                $model->syncRoles([$role]);
            }
            unset($attributes['role_id']);
        }

        return (bool) $model->update($attributes);
    }

    /**
     * Get or create a role by name.
     */
    public function findRoleByName(string $name): Role
    {
        return Role::firstOrCreate(['name' => $name]);
    }

    /**
     * Get all available system roles.
     */
    public function getAvailableRoles(): Collection
    {
        return Role::query()->get();
    }
}
