<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table
                ->string('pdf_process_status', 20)
                ->default('pending')
                ->after('pdf_total_pages');

            $table
                ->timestamp('pdf_processed_at')
                ->nullable()
                ->after('pdf_process_status');

            $table
                ->text('pdf_processing_error')
                ->nullable()
                ->after('pdf_processed_at');

        });
    }


    public function down(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table->dropColumn([
                'pdf_process_status',
                'pdf_processed_at',
                'pdf_processing_error',
            ]);

        });
    }
};
