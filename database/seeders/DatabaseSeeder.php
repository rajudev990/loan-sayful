<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\InstallmentPercentage;
use App\Models\Investment;
use App\Models\LoanLimit;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default setting
        Setting::firstOrCreate([
            'header_logo' => ''
        ]);

        LoanLimit::firstOrCreate([
            'limit' => '46'
        ]);

        Investment::firstOrCreate([
            'amount' => '200000'
        ]);

        InstallmentPercentage::firstOrCreate([
            'amount' => '15'
        ]);

        // // Create test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Create Super Admin
        $admin = Admin::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // Change it in production
            ]
        );

        // Create super-admin role
        $role = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'admin']
        );

        // Define all permissions
        $permissions = [
            'create dashboard',
            'edit dashboard',
            'view dashboard',
            'delete dashboard',

            // role permissions
            'create role',
            'edit role',
            'view role',
            'delete role',

            // permission permissions
            'create permission',
            'edit permission',
            'view permission',
            'delete permission',


            // user permissions
            'create user',
            'edit user',
            'view user',
            'delete user',


            // setting permissions
            'create setting',
            'edit setting',
            'view setting',
            'delete setting',


            
             // groups permissions
            'create group',
            'edit group',
            'view group',
            'delete group',


            // salary permissions
            'create salary',
            'edit salary',
            'view salary',
            'delete salary',

            // expense permissions
            'create expense',
            'edit expense',
            'view expense',
            'delete expense',

            // percentage permissions
            'create percentage',
            'edit percentage',
            'view percentage',
            'delete percentage',

            // investment permissions
            'create investment',
            'edit investment',
            'view investment',
            'delete investment',

            // loanlimit permissions
            'create loanlimit',
            'edit loanlimit',
            'view loanlimit',
            'delete loanlimit',


            
            // loan-member permissions
            'create loan-member',
            'edit loan-member',
            'view loan-member',
            'delete loan-member',

           

            // loan permissions
            'create loan',
            'edit loan',
            'view loan',
            'delete loan',

            // loan-receive permissions
            'create loan-receive',
            'edit loan-receive',
            'view loan-receive',
            'delete loan-receive',

            // loan-savings permissions
            'create loan-savings',
            'edit loan-savings',
            'view loan-savings',
            'delete loan-savings',


            // loan-report permissions
            'create loan-report',
            'edit loan-report',
            'view loan-report',
            'delete loan-report',


             // dps-member permissions
            'create dps-member',
            'edit dps-member',
            'view dps-member',
            'delete dps-member',


            // dps permissions
            'create dps',
            'edit dps',
            'view dps',
            'delete dps',

            // dps-receive permissions
            'create dps-receive',
            'edit dps-receive',
            'view dps-receive',
            'delete dps-receive',

            // dps-withdrawal permissions
            'create dps-withdrawal',
            'edit dps-withdrawal',
            'view dps-withdrawal',
            'delete dps-withdrawal',

            // dps-reports permissions
            'create dps-reports',
            'edit dps-reports',
            'view dps-reports',
            'delete dps-reports',


            // dps-close permissions
            'create dps-close',
            'edit dps-close',
            'view dps-close',
            'delete dps-close',


            // reports permissions
            'create reports',
            'edit reports',
            'view reports',
            'delete reports',

             // auto-loan permissions
            'create auto-loan',
            'edit auto-loan',
            'view auto-loan',
            'delete auto-loan',


             // auto-dps permissions
            'create auto-dps',
            'edit auto-dps',
            'view auto-dps',
            'delete auto-dps',


        ];

        // Create and assign permissions to role
        foreach ($permissions as $perm) {
            $permission = Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'admin'
            ]);

            // Assign permission to role if not already assigned
            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }
        }

        // Assign role to admin
        if (!$admin->hasRole($role)) {
            $admin->assignRole($role);
        }
    }
}
