<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table->string(
                'audience_scope',
                30
            )
            ->default('all')
            ->after('status');

        });
    }


    public function down(): void
    {
        Schema::table('sops', function (Blueprint $table) {

            $table->dropColumn(
                'audience_scope'
            );

        });
    }
};
