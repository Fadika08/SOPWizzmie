<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_page_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sop_page_id')
                ->constrained('sop_pages')
                ->cascadeOnDelete();

            $table->string('path');

            $table->string('caption')
                ->nullable();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();

            $table->index([
                'sop_page_id',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_page_images');
    }
};
