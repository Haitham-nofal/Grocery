<?php

namespace App\Services\Admin;

use App\Factories\Admin\RolePermissionFactory;
use App\Models\Role;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;

class RolePermissionService
{
    public function __construct(
        protected RolePermissionFactory $roleFactory
    ) {}

    /**
     * Get system roles with assigned users count.
     */
    public function getRoles(): Collection
    {
        return $this->roleFactory->getRolesWithUsersCount();
    }

    /**
     * Get all available permissions.
     */
    public function getAllPermissions(): Collection
    {
        return $this->roleFactory->allPermissions();
    }

    /**
     * Get role details with permissions and users.
     */
    public function getRoleDetails(int|Role $role): Role
    {
        return $this->roleFactory->findRoleWithRelations($role);
    }

    /**
     * Store new role with selected permissions.
     */
    public function storeRole(array $data): Role
    {
        $role = $this->roleFactory->createRole([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($data['permissions'])) {
            $this->roleFactory->syncPermissions($role, $data['permissions']);
        }

        return $role;
    }

    /**
     * Update an existing role and its permissions.
     */
    public function updateRole(int|Role $role, array $data): Role
    {
        $role = $this->roleFactory->updateRole($role, ['name' => $data['name']]);
        $this->roleFactory->syncPermissions($role, $data['permissions'] ?? []);

        return $role;
    }

    /**
     * Delete a role if it is not a protected system role and has no active users.
     *
     * @return array{success: bool, message: string}
     */
    public function deleteRole(int|Role $role): array
    {
        $role = $this->roleFactory->findRoleWithUsersCount($role);

        $protectedRoles = ['admin', 'customer', 'delivery_partner', 'support_agent'];
        if (in_array($role->name, $protectedRoles)) {
            return [
                'success' => false,
                'message' => "The '{$role->name}' role is a protected system role and cannot be deleted.",
            ];
        }

        if ($role->users_count > 0) {
            return [
                'success' => false,
                'message' => "Cannot delete role '{$role->name}' because it currently has {$role->users_count} assigned user(s).",
            ];
        }

        $this->roleFactory->deleteRole($role);

        return [
            'success' => true,
            'message' => "Role '{$role->name}' was deleted successfully.",
        ];
    }

    /**
     * Store a new permission.
     */
    public function storePermission(string $name): Permission
    {
        return $this->roleFactory->createPermission($name, 'web');
    }
}
