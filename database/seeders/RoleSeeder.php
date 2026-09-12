<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Catalog & Inventory
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'inventory.manage',

            // Orders & Fulfillment
            'orders.view',
            'orders.edit',
            'orders.cancel',
            'orders.refund',

            // Deliveries & Fleet
            'deliveries.view',
            'deliveries.assign',
            'deliveries.manage_sla',

            // Users & Roles
            'users.view',
            'users.create',
            'users.edit',
            'roles.manage',

            // Support & AI
            'tickets.view',
            'tickets.reply',
            'ai.handoff_manage',

            // Promotions & Coupons
            'coupons.manage',
            'promotions.manage',

            // Reports
            'reports.view',

            // Settings & Security
            'settings.view',
            'settings.edit',
            'security.mfa_manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 3. إنشاء الأدوار وتوزيع الصلاحيات

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['is_system' => true]);
        $adminRole->update(['is_system' => true]);
        $adminRole->givePermissionTo(Permission::all());

        $supportRole = Role::firstOrCreate(['name' => 'support_agent'], ['is_system' => true]);
        $supportRole->update(['is_system' => true]);
        $supportRole->givePermissionTo([
            'orders.view',
            'orders.refund',
            'tickets.view',
            'tickets.reply',
            'ai.handoff_manage',
        ]);

        $deliveryRole = Role::firstOrCreate(['name' => 'delivery_partner'], ['is_system' => true]);
        $deliveryRole->update(['is_system' => true]);
        $deliveryRole->givePermissionTo([
            'orders.view',
            'deliveries.view',
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer'], ['is_system' => true]);
        $customerRole->update(['is_system' => true]);
    }
}
