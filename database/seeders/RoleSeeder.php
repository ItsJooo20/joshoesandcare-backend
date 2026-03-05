<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Shield-compatible permission prefixes
        $prefixes = [
            'view_any', 'view', 'create', 'update', 'delete', 'delete_any',
            'force_delete', 'force_delete_any', 'restore', 'restore_any',
            'replicate', 'reorder',
        ];

        // Resource identifiers (Shield uses :: for multi-word models)
        $resources = [
            'category', 'product', 'price::list', 'banner', 'promotion',
            'delivery::zone', 'store::location', 'order', 'user', 'transaction',
        ];

        // Generate all resource permissions
        $allPermissions = [];
        foreach ($resources as $resource) {
            foreach ($prefixes as $prefix) {
                $allPermissions[] = "{$prefix}_{$resource}";
            }
        }

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Admin (super_admin) — full access, Shield Gate::before bypasses all checks
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Owner — reports, pricing, promotions, banners, delivery, view orders/products/users
        $owner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $owner->givePermissionTo([
            // Orders - view only
            'view_any_order', 'view_order',
            // Products - view only
            'view_any_product', 'view_product',
            // Categories - view only
            'view_any_category', 'view_category',
            // Users - view only
            'view_any_user', 'view_user',
            // Transactions - view only
            'view_any_transaction', 'view_transaction',
            // Promotions - full CRUD
            'view_any_promotion', 'view_promotion', 'create_promotion',
            'update_promotion', 'delete_promotion',
            // Price Lists - full CRUD
            'view_any_price::list', 'view_price::list', 'create_price::list',
            'update_price::list', 'delete_price::list',
            // Banners - full CRUD
            'view_any_banner', 'view_banner', 'create_banner',
            'update_banner', 'delete_banner',
            // Delivery Zones - view + update
            'view_any_delivery::zone', 'view_delivery::zone', 'update_delivery::zone',
            // Store Locations - view + update
            'view_any_store::location', 'view_store::location', 'update_store::location',
        ]);

        // Staff — process orders, view products/categories
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->givePermissionTo([
            // Orders - view + update (process orders, change status)
            'view_any_order', 'view_order', 'update_order',
            // Products - view only
            'view_any_product', 'view_product',
            // Categories - view only
            'view_any_category', 'view_category',
            // Delivery Zones - view only
            'view_any_delivery::zone', 'view_delivery::zone',
        ]);

        // User/Customer — no panel access
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
    }
}
