<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sop_pages', function (Blueprint $table) {

            $table->string(
                'page_type',
                20
            )
            ->default('image')
            ->after('title');


            $table->string(
                'page_image'
            )
            ->nullable()
            ->after('page_type');

        });


        Schema::table('sop_pages', function (Blueprint $table) {

            $table->longText('content')
                ->nullable()
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('sop_pages', function (Blueprint $table) {

            $table->dropColumn([
                'page_type',
                'page_image',
            ]);

        });
    }
};
