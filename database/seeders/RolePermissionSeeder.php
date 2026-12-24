<?php

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $AdminRole = Role::create([
            'name'=> RoleEnum::ADMIN->value,
            'guard_name'=> 'api-admin'
        ]);

        $AdminRole->syncPermissions([
            Permission::create([
                'name'=> PermissionEnum::MANAGE_DOCTORS->value,
                'guard_name'=> 'api-admin'
            ]),
            Permission::create([
                'name'=> PermissionEnum::MANAGE_PATIENTS->value,
                'guard_name'=> 'api-admin'
            ]),
        ]);
    }
}
