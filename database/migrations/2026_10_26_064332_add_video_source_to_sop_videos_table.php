<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sop_videos', function (Blueprint $table) {
            $table->string('video_source', 30)
                ->default('upload');

            $table->text('video_url')->nullable();

            $table->string('video_path')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('sop_videos', function (Blueprint $table) {
            $table->dropColumn(['video_source', 'video_url']);

            // video_path tetap nullable agar rollback tidak gagal
            // jika ada record yang sebelumnya memakai link eksternal.
        });
    }
};
