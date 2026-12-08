<?php

namespace Database\Seeders;

use App\Models\StoreConcept;
use Illuminate\Database\Seeder;

class StoreConceptSeeder extends Seeder
{
    public function run(): void
    {
        StoreConcept::updateOrCreate(
            [
                'code' => 'EXISTING',
            ],
            [
                'name' => 'Existing Store',
                'description' => 'Konsep outlet existing.',
                'is_active' => true,
            ]
        );

        StoreConcept::updateOrCreate(
            [
                'code' => 'NMC',
            ],
            [
                'name' => 'New Modern Concept',
                'description' => 'Konsep outlet New Modern Concept.',
                'is_active' => true,
            ]
        );
    }
}
