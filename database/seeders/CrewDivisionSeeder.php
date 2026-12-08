<?php

namespace Database\Seeders;

use App\Models\CrewDivision;
use Illuminate\Database\Seeder;

class CrewDivisionSeeder extends Seeder
{
    public function run(): void
    {
        CrewDivision::updateOrCreate(
            [
                'code' => 'PRODUCTION',
            ],
            [
                'name' => 'Produksi',
                'description' => 'Crew bagian produksi.',
                'is_active' => true,
            ]
        );

        CrewDivision::updateOrCreate(
            [
                'code' => 'OPERATIONAL',
            ],
            [
                'name' => 'Operasional',
                'description' => 'Crew bagian operasional.',
                'is_active' => true,
            ]
        );
    }
}
