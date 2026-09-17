<?php

namespace App\Services\Admin;

use App\Factories\Admin\UserManagementFactory;
use App\Models\User;
use Illuminate\Support\Collection;

class UserManagementService
{
    public function __construct(
        protected UserManagementFactory $userFactory
    ) {}

    /**
     * Get users filtered by role and/or search term.
     */
    public function getUsers(?string $role = null, ?string $search = null): Collection
    {
        return $this->userFactory->getUsers($role, $search);
    }

    /**
     * Get a single user with role-specific relations.
     */
    public function getUserDetails(int $id): User
    {
        return $this->userFactory->getUserWithRelations($id);
    }

    /**
     * Store a new user.
     */
    public function storeUser(array $data): User
    {
        return $this->userFactory->create($data);
    }

    /**
     * Update an existing user.
     */
    public function updateUser(int $id, array $data): bool
    {
        return $this->userFactory->update($id, $data);
    }

    /**
     * Get all available system roles.
     */
    public function getAvailableRoles(): Collection
    {
        return $this->userFactory->getAvailableRoles();
    }
}
