<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // أنشئ الأدمن إذا مش موجود
        $admin = User::firstOrCreate(
            ['email' => 'admin@souqwe.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('ChangeMe123!'),
            ]
        );

        // أنشئ صلاحية دخول للوحة
        Permission::firstOrCreate([
            'name' => 'access_admin_panel',
            'guard_name' => 'web',
        ]);

        // أنشئ الدور الخارق
        $role = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        // أعطي الأدمن الدور
        if (!$admin->hasRole('super_admin')) {
            $admin->assignRole($role);
        }

        // أعطيه كمان صلاحية دخول اللوحة
        $admin->givePermissionTo('access_admin_panel');
    }
}
