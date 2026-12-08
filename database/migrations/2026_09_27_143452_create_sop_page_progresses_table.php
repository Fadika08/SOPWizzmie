<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_page_progresses', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table
                ->foreignId('sop_id')
                ->constrained('sops')
                ->cascadeOnDelete();

            $table
                ->foreignId('sop_page_id')
                ->constrained('sop_pages')
                ->cascadeOnDelete();

            $table
                ->timestamp('started_at')
                ->nullable();

            $table
                ->timestamp('scrolled_to_bottom_at')
                ->nullable();

            $table
                ->timestamp('completed_at')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'user_id',
                'sop_page_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'sop_page_progresses'
        );
    }
};
