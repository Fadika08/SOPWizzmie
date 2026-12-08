<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sop_video_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sop_video_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at');
            $table->unique(['user_id', 'sop_video_id']);
        });

        // A SOP in the current schema has at most one quiz and one video.
        DB::table('sop_video_progresses')->insertUsing(
            ['user_id', 'sop_video_id', 'completed_at'],
            DB::table('quiz_attempts')
                ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
                ->join('sop_videos', 'sop_videos.sop_id', '=', 'quizzes.sop_id')
                ->whereNotNull('quiz_attempts.video_completed_at')
                ->select('quiz_attempts.user_id', 'sop_videos.id', 'quiz_attempts.video_completed_at'),
        );
    }

    public function down(): void
    {
        DB::table('sop_video_progresses')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $quizId = DB::table('quizzes')
                    ->join('sop_videos', 'sop_videos.sop_id', '=', 'quizzes.sop_id')
                    ->where('sop_videos.id', $row->sop_video_id)->value('quizzes.id');

                if ($quizId) {
                    DB::table('quiz_attempts')->where('quiz_id', $quizId)
                        ->where('user_id', $row->user_id)->whereNull('video_completed_at')
                        ->update(['video_completed_at' => $row->completed_at]);
                }
            }
        });

        Schema::dropIfExists('sop_video_progresses');
    }
};
