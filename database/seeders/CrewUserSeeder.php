<?php

namespace Database\Seeders;

use App\Enums\UserRole;

use App\Models\User;
use App\Models\Store;
use App\Models\CrewDivision;

use Illuminate\Database\Seeder;

class CrewUserSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | GET STORE
        |--------------------------------------------------------------------------
        */

        $existingStore = Store::where(
            'code',
            'OUTLET-EX-001'
        )->firstOrFail();


        $nmcStore = Store::where(
            'code',
            'OUTLET-NMC-001'
        )->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | GET DIVISION
        |--------------------------------------------------------------------------
        */

        $production = CrewDivision::where(
            'code',
            'PRODUCTION'
        )->firstOrFail();


        $operational = CrewDivision::where(
            'code',
            'OPERATIONAL'
        )->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | CREW 1
        | EXISTING STORE + PRODUKSI
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            [
                'email' => 'crew.production.existing@sop.local',
            ],
            [
                'employee_code' => 'CRW001',

                'name' => 'Crew Produksi Existing',

                'password' => 'Crew123!',

                'role' => UserRole::CREW,

                'store_id' => $existingStore->id,

                'crew_division_id' => $production->id,

                'phone' => null,

                'is_active' => true,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | CREW 2
        | EXISTING STORE + OPERASIONAL
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            [
                'email' => 'crew.operational.existing@sop.local',
            ],
            [
                'employee_code' => 'CRW002',

                'name' => 'Crew Operasional Existing',

                'password' => 'Crew123!',

                'role' => UserRole::CREW,

                'store_id' => $existingStore->id,

                'crew_division_id' => $operational->id,

                'phone' => null,

                'is_active' => true,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | CREW 3
        | NMC + PRODUKSI
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            [
                'email' => 'crew.production.nmc@sop.local',
            ],
            [
                'employee_code' => 'CRW003',

                'name' => 'Crew Produksi NMC',

                'password' => 'Crew123!',

                'role' => UserRole::CREW,

                'store_id' => $nmcStore->id,

                'crew_division_id' => $production->id,

                'phone' => null,

                'is_active' => true,
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | CREW 4
        | NMC + OPERASIONAL
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            [
                'email' => 'crew.operational.nmc@sop.local',
            ],
            [
                'employee_code' => 'CRW004',

                'name' => 'Crew Operasional NMC',

                'password' => 'Crew123!',

                'role' => UserRole::CREW,

                'store_id' => $nmcStore->id,

                'crew_division_id' => $operational->id,

                'phone' => null,

                'is_active' => true,
            ]
        );
    }
}
