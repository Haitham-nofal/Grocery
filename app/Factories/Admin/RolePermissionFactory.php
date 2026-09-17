<?php

namespace App\Factories\Admin;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

class RolePermissionFactory
{
    /**
     * Get all roles with users count.
     */
    public function getRolesWithUsersCount(): Collection
    {
        return Role::query()->withCount('users')->get();
    }

    /**
     * Get all system roles.
     */
    public function allRoles(): Collection
    {
        return Role::query()->get();
    }

    /**
     * Get all available permissions.
     */
    public function allPermissions(): Collection
    {
        return Permission::query()->get();
    }

    /**
     * Find a role by its primary key ID or return model if already resolved.
     */
    public function findRole(int|Role $role): Role
    {
        return $role instanceof Role ? $role : Role::query()->findOrFail($role);
    }

    /**
     * Find a role with eager-loaded permissions and users.
     */
    public function findRoleWithRelations(int|Role $role): Role
    {
        $model = $role instanceof Role
            ? $role->loadMissing(['permissions', 'users'])
            : Role::query()->with(['permissions', 'users'])->findOrFail($role);

        $model->setRelation('members', $model->users);

        return $model;
    }

    /**
     * Find a role with users count for safety deletion check.
     */
    public function findRoleWithUsersCount(int|Role $role): Role
    {
        if ($role instanceof Role && isset($role->users_count)) {
            return $role;
        }

        $id = $role instanceof Role ? $role->id : $role;

        return Role::query()->withCount('users')->findOrFail($id);
    }

    /**
     * Create and persist a new role.
     */
    public function createRole(array $attributes): Role
    {
        return Role::query()->create([
            'name' => $attributes['name'],
            'guard_name' => $attributes['guard_name'] ?? 'web',
        ]);
    }

    /**
     * Update role details.
     */
    public function updateRole(int|Role $role, array $attributes): Role
    {
        $model = $role instanceof Role ? $role : $this->findRole($role);
        $model->update(['name' => $attributes['name']]);

        return $model;
    }

    /**
     * Sync permissions to a role.
     */
    public function syncPermissions(int|Role $role, array $permissions): Role
    {
        $model = $role instanceof Role ? $role : $this->findRole($role);
        $model->syncPermissions($permissions);

        return $model;
    }

    /**
     * Delete a role.
     */
    public function deleteRole(int|Role $role): bool
    {
        $model = $role instanceof Role ? $role : $this->findRole($role);

        return (bool) $model->delete();
    }

    /**
     * Create a new permission.
     */
    public function createPermission(string $name, string $guardName = 'web'): Permission
    {
        return Permission::query()->create([
            'name' => $name,
            'guard_name' => $guardName,
        ]);
    }
}
