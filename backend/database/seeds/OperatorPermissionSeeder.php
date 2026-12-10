<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;

use App\Models\Kpi\Auth\OperatorPermission;

class OperatorPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [

            /*
            |--------------------------------------------------------------------------
            | Marketplace Categories
            |--------------------------------------------------------------------------
            */
            ['categories.view', 'View Categories'],
            ['categories.create', 'Create Categories'],
            ['categories.update', 'Update Categories'],
            ['categories.delete', 'Delete Categories'],

            /*
            |--------------------------------------------------------------------------
            | Vendors
            |--------------------------------------------------------------------------
            */
            ['vendors.view', 'View Vendors'],
            ['vendors.create', 'Create Vendors'],
            ['vendors.approve', 'Approve Vendors'],
            ['vendors.reject', 'Reject Vendors'],
            ['vendors.delete', 'Delete Vendors'],

            /*
            |--------------------------------------------------------------------------
            | Customers
            |--------------------------------------------------------------------------
            */
            ['customers.view', 'View Customers'],
            ['customers.enable', 'Enable Customers'],
            ['customers.disable', 'Disable Customers'],

            /*
            |--------------------------------------------------------------------------
            | Vendor Items
            |--------------------------------------------------------------------------
            */
            ['vendor_items.view', 'View Vendor Items'],
            ['vendor_items.create', 'Create Vendor Items'],
            ['vendor_items.update', 'Update Vendor Items'],
            ['vendor_items.delete', 'Delete Vendor Items'],

            /*
            |--------------------------------------------------------------------------
            | Ticketing
            |--------------------------------------------------------------------------
            */
            ['ticketing.view', 'View Tickets'],
            ['ticketing.reply', 'Reply to Tickets'],
            ['ticketing.update', 'Update Tickets'],
            ['ticketing.delete', 'Delete Tickets'],
            ['ticketing.configure', 'Configure Ticketing'],

            /*
            |--------------------------------------------------------------------------
            | System
            |--------------------------------------------------------------------------
            */
            ['smtp.configure', 'Configure SMTP'],
            ['payment.configure', 'Configure Payments'],
            ['notification.configure', 'Configure Notifications'],
            ['roles.manage', 'Manage Roles'],
            ['users.manage', 'Manage Users'],
        ];

        foreach ($permissions as [$name, $display]) {
            OperatorPermission::updateOrCreate(
                ['name' => $name],
                [
                    'display_name' => $display,
                    'description'  => $display,
                ]
            );
        }
    }
}
