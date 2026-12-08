<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sop_id')
                ->constrained('sops')
                ->cascadeOnDelete();

            $table->string('title');

            $table->text('description')
                ->nullable();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            $table->index([
                'sop_id',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_sections');
    }
};
