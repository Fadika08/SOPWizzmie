<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_pages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sop_section_id')
                ->constrained('sop_sections')
                ->cascadeOnDelete();

            $table->string('title');

            $table->longText('content');

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->unsignedInteger(
                'minimum_read_seconds'
            )->default(15);

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();

            $table->index([
                'sop_section_id',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_pages');
    }
};
