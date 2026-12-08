<?php

namespace Tests\Feature;

use App\Models\CrewDivision;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Sop;
use App\Models\SopPage;
use App\Models\SopPageProgress;
use App\Models\SopSection;
use App\Models\SopVideo;
use App\Models\Store;
use App\Models\StoreConcept;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrewTrainingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['crew.web_enabled' => true]);
    }

    public function test_crew_must_finish_each_stage_across_all_assigned_sops(): void
    {
        $this->withoutVite();
        Storage::fake('local')->put('sop-videos/training.mp4', 'video fixture');

        $crew = $this->createCrew();
        [$firstSop, $firstPage, $firstVideo, $firstQuiz, $firstAnswers] = $this->createTraining('first');
        [$lastSop, $lastPage, $lastVideo, $lastQuiz, $lastAnswers] = $this->createTraining('last');
        [, , $unassignedVideo] = $this->createTraining('other', 'production');

        $this->actingAs($crew);
        $this->get(route('crew.dashboard'))->assertOk()->assertViewHas('videoUnlocked', false)
            ->assertSeeInOrder(['Baca Semua SOP', 'Video SOP', 'Quiz', 'Review Quiz']);
        $this->finishPage($crew, $firstSop, $firstPage);

        $this->get(route('crew.videos.show', $firstVideo))->assertForbidden();
        $this->get(route('crew.videos.stream', $firstVideo))->assertForbidden();
        $this->post(route('crew.videos.complete', $firstVideo))->assertForbidden();
        $this->get(route('crew.quizzes.show', $firstQuiz))->assertForbidden();
        $this->post(route('crew.quizzes.submit', $firstQuiz), $firstAnswers)->assertForbidden();

        $this->finishPage($crew, $lastSop, $lastPage);
        $this->get(route('crew.learning.continue', $firstSop))->assertRedirect(route('crew.videos.show', $firstVideo));
        $this->get(route('crew.videos.show', $firstVideo))->assertOk();
        $this->get(route('crew.videos.stream', $firstVideo))->assertOk();
        $this->post(route('crew.videos.complete', $unassignedVideo))->assertForbidden();
        $this->post(route('crew.videos.complete', $firstVideo))->assertRedirect(route('crew.videos.index'));
        $this->post(route('crew.videos.complete', $firstVideo))->assertRedirect(route('crew.videos.index'));
        $this->assertDatabaseCount('sop_video_progresses', 1);
        $this->assertDatabaseCount('quiz_attempts', 0);
        $this->get(route('crew.quizzes.show', $firstQuiz))->assertForbidden();

        $this->post(route('crew.videos.complete', $lastVideo))->assertRedirect(route('crew.quizzes.index'));
        $this->get(route('crew.quizzes.show', $firstQuiz))->assertOk();
        $this->post(route('crew.quizzes.submit', $firstQuiz), $firstAnswers)->assertRedirect(route('crew.quizzes.index'));
        $this->get(route('crew.quizzes.review', $firstQuiz))->assertForbidden();

        $this->get(route('crew.quizzes.show', $lastQuiz))->assertOk();
        $this->post(route('crew.quizzes.submit', $lastQuiz), $lastAnswers)
            ->assertRedirect(route('crew.quizzes.review', $lastQuiz));
        $this->get(route('crew.quizzes.review', $firstQuiz))->assertOk();
        $this->get(route('crew.quizzes.review', $lastQuiz))->assertOk();
        $this->get(route('crew.dashboard'))->assertOk()->assertViewHas('trainingCompleted', true);
    }

    public function test_migration_copies_legacy_video_completion(): void
    {
        $crew = $this->createCrew();
        [, , $video, $quiz] = $this->createTraining('legacy');
        QuizAttempt::create([
            'user_id' => $crew->id,
            'quiz_id' => $quiz->id,
            'status' => 'submitted',
            'video_completed_at' => '2026-11-10 09:00:00',
        ]);
        Schema::drop('sop_video_progresses');

        (require database_path('migrations/2026_12_01_000001_create_sop_video_progresses_table.php'))->up();

        $this->assertDatabaseHas('sop_video_progresses', [
            'user_id' => $crew->id,
            'sop_video_id' => $video->id,
            'completed_at' => '2026-11-10 09:00:00',
        ]);
        $this->assertDatabaseCount('quiz_attempts', 1);
    }

    private function createCrew(): User
    {
        $concept = StoreConcept::create(['code' => 'TEST', 'name' => 'Test']);
        $store = Store::create(['store_concept_id' => $concept->id, 'code' => 'TEST', 'name' => 'Test']);
        $division = CrewDivision::create(['code' => 'OPERATIONAL', 'name' => 'Operasional']);

        return User::factory()->create([
            'role' => 'crew',
            'is_active' => true,
            'store_id' => $store->id,
            'crew_division_id' => $division->id,
        ]);
    }

    private function createTraining(string $key, string $audience = 'all'): array
    {
        $sop = Sop::create([
            'code' => $key, 'title' => $key, 'slug' => $key,
            'status' => 'published', 'audience_scope' => $audience,
        ]);
        $section = SopSection::create(['sop_id' => $sop->id, 'title' => 'Bagian', 'is_active' => true]);
        $page = SopPage::create([
            'sop_section_id' => $section->id, 'title' => 'Halaman',
            'content' => 'Materi', 'is_active' => true,
        ]);
        $video = SopVideo::create([
            'sop_id' => $sop->id, 'title' => 'Video', 'is_active' => true,
            'video_source' => 'upload', 'video_path' => 'sop-videos/training.mp4',
        ]);
        $quiz = Quiz::create(['sop_id' => $sop->id, 'title' => 'Quiz', 'is_active' => true]);
        $question = $quiz->questions()->create(['question_text' => 'Bagaimana prosedurnya?']);
        $option = $question->options()->create(['option_text' => 'Ikuti SOP', 'is_correct' => true]);

        return [$sop, $page, $video, $quiz, ['answers' => [$question->id => $option->id]]];
    }

    private function finishPage(User $crew, Sop $sop, SopPage $page): void
    {
        SopPageProgress::create([
            'user_id' => $crew->id, 'sop_id' => $sop->id,
            'sop_page_id' => $page->id, 'completed_at' => now(),
        ]);
    }
}
