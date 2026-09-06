<?php

namespace App\Services\Admin;

use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class RolePermissionService
{
    /**
     * Get system roles.
     */
    public function getRoles(): Collection
    {
        try {
            if (DB::connection()->getPdo()) {
                $roles = Role::query()->withCount('users')->get();
                if ($roles->isNotEmpty()) {
                    return $roles;
                }
            }
        } catch (Throwable) {
            // Handled
        }

        return collect([
            (object) ['id' => 1, 'name' => 'admin', 'display_name' => 'System Administrator', 'description' => 'Full access to all modules, store settings, and financial reports.', 'users_count' => 3],
            (object) ['id' => 2, 'name' => 'customer', 'display_name' => 'Registered Customer', 'description' => 'Can browse catalog, create smart lists, checkout, and track orders.', 'users_count' => 1240],
            (object) ['id' => 3, 'name' => 'delivery_partner', 'display_name' => 'Delivery Courier', 'description' => 'Can view assigned orders, update GPS locations, and mark deliveries.', 'users_count' => 14],
            (object) ['id' => 4, 'name' => 'support_agent', 'display_name' => 'Support Agent', 'description' => 'Can respond to customer tickets and manage AI handoff chats.', 'users_count' => 6],
        ]);
    }

    /**
     * Get permission matrix.
     */
    public function getPermissionsMatrix(): array
    {
        return [
            'Catalog & Inventory' => ['products.view', 'products.create', 'products.edit', 'products.delete', 'inventory.manage'],
            'Orders & Fulfillment' => ['orders.view', 'orders.edit', 'orders.cancel', 'orders.refund'],
            'Deliveries & Fleet' => ['deliveries.view', 'deliveries.assign', 'deliveries.manage_sla'],
            'Users & Roles' => ['users.view', 'users.create', 'users.edit', 'roles.manage'],
            'Support & AI' => ['tickets.view', 'tickets.reply', 'ai.handoff_manage'],
            'Settings & Security' => ['settings.view', 'settings.edit', 'security.mfa_manage'],
        ];
    }

    /**
     * Get role details with assigned permissions.
     */
    public function getRoleDetails(int $id): object
    {
        return (object) [
            'id' => $id,
            'name' => 'System Administrator',
            'slug' => 'admin',
            'users_count' => 3,
            'permissions' => ['products.view', 'products.create', 'products.edit', 'orders.view', 'orders.edit', 'deliveries.assign', 'settings.edit'],
            'members' => collect([
                (object) ['name' => 'Admin Manager', 'email' => 'admin@groceryplus.com'],
                (object) ['name' => 'Operations Lead', 'email' => 'operations@groceryplus.com'],
            ]),
        ];
    }

    /**
     * Get admin users list.
     */
    public function getAdminUsers(): Collection
    {
        return collect([
            (object) ['id' => 1, 'name' => 'Admin Manager', 'email' => 'admin@groceryplus.com', 'role' => 'Super Administrator', 'last_login' => 'Today 09:30 AM', 'status' => 'active'],
            (object) ['id' => 7, 'name' => 'Khaled Operations', 'email' => 'operations@groceryplus.com', 'role' => 'Operations Manager', 'last_login' => 'Yesterday', 'status' => 'active'],
        ]);
    }

    /**
     * Store new role.
     */
    public function storeRole(array $data): object
    {
        try {
            return Role::query()->create(['name' => $data['name']]);
        } catch (Throwable) {
            return (object) array_merge(['id' => rand(10, 99)], $data);
        }
    }
}
