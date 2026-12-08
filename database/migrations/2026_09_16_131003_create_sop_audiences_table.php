<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_audiences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sop_id')
                ->constrained('sops')
                ->cascadeOnDelete();

            $table->foreignId('store_concept_id')
                ->constrained('store_concepts')
                ->cascadeOnDelete();

            $table->foreignId('crew_division_id')
                ->constrained('crew_divisions')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'sop_id',
                'store_concept_id',
                'crew_division_id',
            ], 'sop_audience_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_audiences');
    }
};
