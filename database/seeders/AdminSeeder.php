<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin =Admin::updateOrCreate([
            'email' => 'admin@example.com'
        ],[
            'name' => 'Admin',
            'password' => Hash::make('123456789'),
        ]);

        $admin->assignRole(RoleEnum::ADMIN->value);
    }
}
