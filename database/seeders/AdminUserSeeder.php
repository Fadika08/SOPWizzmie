<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@sop.local',
            ],
            [
                'employee_code' => 'ADM001',
                'name' => 'Administrator SOP',
                'password' => 'Admin123!',
                'role' => UserRole::ADMIN,

                'store_id' => null,
                'crew_division_id' => null,

                'phone' => null,
                'is_active' => true,
            ]
        );
    }
}
