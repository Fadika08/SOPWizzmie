<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table->string('source_pdf')
                ->nullable()
                ->after('thumbnail');

            $table->unsignedInteger('pdf_total_pages')
                ->nullable()
                ->after('source_pdf');

        });
    }


    public function down(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table->dropColumn([
                'source_pdf',
                'pdf_total_pages',
            ]);

        });
    }
};
