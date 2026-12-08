<?php

namespace Tests\Feature;

use App\Models\CrewDivision;
use App\Models\Quiz;
use App\Models\Sop;
use App\Models\SopPage;
use App\Models\SopSection;
use App\Models\SopVideo;
use App\Models\Store;
use App\Models\StoreConcept;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrewMobileTest extends TestCase
{
    use RefreshDatabase;

    public function test_native_training_download_and_sync_use_actual_laravel_data(): void
    {
        $crew = $this->crew();
        [$page, $video, $quiz, $answers] = $this->training('one');
        [, $privateVideo] = $this->training('private', 'production');
        $token = $this->signIn($crew);
        $prefix = '/api/crew/v1/';
        $snapshot = $this->withToken($token)->getJson($prefix.'training')->assertOk()
            ->assertJsonCount(1, 'sops')->assertJsonPath('pages.0.id', $page->id)
            ->assertJsonMissingPath('quizzes.0.questions.0.correct')->json();
        $rev = $snapshot['revision'];

        $this->getJson($prefix."media/video/{$video->id}?revision=$rev")->assertOk()->assertHeader('Content-Type', 'video/mp4');
        $this->getJson($prefix."media/video/{$privateVideo->id}?revision=$rev")->assertNotFound();

        $this->postJson($prefix.'progress', ['revision' => $rev, 'events' => [
            ['kind' => 'video', 'id' => $video->id],
        ]])->assertForbidden();

        $this->postJson($prefix.'progress', ['revision' => $rev, 'events' => [
            ['kind' => 'page', 'id' => $page->id, 'seconds' => 0],
        ]])->assertUnprocessable();

        $events = [
            ['kind' => 'page', 'id' => $page->id, 'seconds' => 2],
            ['kind' => 'video', 'id' => $video->id],
            ['kind' => 'quiz', 'id' => $quiz->id, 'answers' => $answers],
        ];
        foreach (range(1, 2) as $_) {
            $this->postJson($prefix.'progress', ['revision' => $rev, 'events' => $events])
                ->assertOk()->assertJsonPath('quizzes.0.score', '100.00')
                ->assertJsonPath('quizzes.0.questions.0.explanation', 'Ikuti prosedur.');
        }
        $this->assertDatabaseCount('sop_page_progresses', 1);
        $this->assertDatabaseCount('sop_video_progresses', 1);
        $this->assertDatabaseCount('quiz_attempts', 1);
        $this->assertDatabaseCount('quiz_answers', 1);

        $this->postJson($prefix.'progress', ['revision' => $rev, 'events' => [
            ['kind' => 'review', 'id' => $quiz->id],
        ]])->assertOk()->assertJsonPath('quizzes.0.reviewed', true);
        $page->update(['title' => 'Admin mengganti judul']);
        $this->postJson($prefix.'progress', ['revision' => $rev, 'events' => $events])->assertConflict();
        $crew->update(['is_active' => false]);
        $this->getJson($prefix.'training')->assertUnauthorized();
    }

    public function test_quiz_timer_starts_on_server_and_expired_answers_score_zero(): void
    {
        $crew = $this->crew();
        [$page, $video, $quiz, $answers] = $this->training('timed');
        $quiz->update(['time_limit_minutes' => 1]);
        $prefix = '/api/crew/v1/';
        $snapshot = $this->withToken($this->signIn($crew))->getJson($prefix.'training')->assertOk()
            ->assertJsonCount(0, 'quizzes.0.questions')->json();
        $revision = $snapshot['revision'];

        $this->postJson($prefix.'progress', ['revision' => $revision, 'events' => [
            ['kind' => 'page', 'id' => $page->id, 'seconds' => 2],
            ['kind' => 'video', 'id' => $video->id],
        ]])->assertOk();
        $submission = ['revision' => $revision, 'events' => [
            ['kind' => 'quiz', 'id' => $quiz->id, 'answers' => $answers],
        ]];
        $this->postJson($prefix.'progress', $submission)->assertUnprocessable();
        $this->postJson($prefix."quizzes/{$quiz->id}/start", ['revision' => $revision])
            ->assertOk()->assertJsonMissingPath('questions.0.correct');
        $this->travel(61)->seconds();
        $this->postJson($prefix.'progress', $submission)->assertOk()->assertJsonPath('quizzes.0.score', '0.00');
    }

    public function test_web_login_is_admin_only_and_admin_cannot_use_the_crew_api(): void
    {
        $crew = $this->crew();
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->postJson('/api/crew/v1/session', ['email' => $admin->email, 'password' => 'password'])->assertUnprocessable();
        $this->post('/login', ['email' => $crew->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/crew/app')->assertForbidden();
        $this->withoutVite();
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect();
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_pdf_source_is_not_exposed_and_pdf_renamed_as_image_is_rejected(): void
    {
        $crew = $this->crew();
        [$page, $video] = $this->training('protected');
        $disk = Storage::disk('local');
        $disk->put('sops/source-pdfs/training.pdf', "%PDF-1.7\n");
        $disk->put('sops/pages/renamed.png', "%PDF-1.7\n");
        $disk->put('sops/pages/page.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMB/av9qtwAAAAASUVORK5CYII='
        ));
        $page->section->sop->update(['source_pdf' => 'sops/source-pdfs/training.pdf']);
        $page->update(['page_type' => 'image', 'page_image' => 'sops/pages/renamed.png']);
        $video->update(['video_source' => 'google_drive', 'video_url' => 'https://drive.google.com/file/d/example/view']);

        $training = '/api/crew/v1/training';
        $this->withToken($this->signIn($crew));
        $revision = $this->getJson($training)->assertOk()
            ->assertJsonMissingPath('sops.0.source_pdf')
            ->assertJsonPath('videos.0.media', null)
            ->assertJsonMissingPath('videos.0.embed_url')
            ->assertJsonMissingPath('videos.0.external_url')->json('revision');
        $media = "/api/crew/v1/media/page/{$page->id}";
        $this->getJson("$media?revision=$revision")->assertStatus(415);

        $page->update(['page_image' => 'sops/pages/page.png']);
        $revision = $this->getJson($training)->assertOk()->json('revision');
        $this->getJson("$media?revision=$revision")->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_linked_video_player_requires_crew_access_and_completed_sop(): void
    {
        $crew = $this->crew();
        [$page, $video] = $this->training('linked');
        [, $privateVideo] = $this->training('private-linked', 'production');
        $video->update([
            'video_source' => 'google_drive',
            'video_url' => 'https://drive.google.com/file/d/example/view?usp=sharing&resourcekey=0-testKey',
        ]);
        $privateVideo->update([
            'video_source' => 'google_drive',
            'video_url' => 'https://drive.google.com/file/d/private/view',
        ]);

        $prefix = '/api/crew/v1/';
        $embed = $prefix."videos/{$video->id}/embed";
        $this->getJson($embed)->assertUnauthorized();
        $this->withToken($this->signIn($crew));
        $revision = $this->getJson($prefix.'training')->assertOk()
            ->assertJsonPath('videos.0.linked', true)
            ->assertJsonPath('videos.0.media', null)
            ->assertJsonMissingPath('videos.0.embed_url')
            ->assertJsonMissingPath('videos.0.external_url')->json('revision');
        $this->getJson($embed.'?revision='.$revision)->assertForbidden();
        $this->getJson($prefix."videos/{$privateVideo->id}/embed?revision=$revision")->assertNotFound();
        $this->postJson($prefix.'progress', ['revision' => $revision, 'events' => [
            ['kind' => 'page', 'id' => $page->id, 'seconds' => 2],
        ]])->assertOk();
        $this->getJson($embed.'?revision='.$revision)->assertOk()
            ->assertJsonPath('embed_url', 'https://drive.google.com/file/d/example/preview?resourcekey=0-testKey')
            ->assertHeader('Cache-Control', 'no-store, private');

        $video->update([
            'video_source' => 'onedrive',
            'video_url' => 'https://onedrive.live.com/embed?resid=123%21456&authkey=%21Example&em=2',
        ]);
        $this->getJson($embed.'?revision='.$revision)->assertConflict();
        $revision = $this->getJson($prefix.'training')->assertOk()
            ->assertJsonPath('videos.0.linked', true)->json('revision');
        $this->getJson($embed.'?revision='.$revision)->assertOk()
            ->assertJsonPath('embed_url', 'https://onedrive.live.com/embed?resid=123%21456&authkey=%21Example&em=2');

        $video->update(['video_url' => 'https://1drv.ms/v/example']);
        $revision = $this->getJson($prefix.'training')->assertOk()
            ->assertJsonPath('videos.0.linked', false)->json('revision');
        $this->getJson($embed.'?revision='.$revision)->assertNotFound();
    }

    public function test_admin_can_replace_a_sharepoint_link_with_a_crew_video_upload(): void
    {
        Storage::fake('local');
        $crew = $this->crew();
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        [$page, $video] = $this->training('bar-ice');
        $shareUrl = 'https://example-my.sharepoint.com/:v:/g/personal/account/example?e=example';
        $video->update(['video_source' => 'onedrive', 'video_url' => $shareUrl, 'video_path' => null]);

        $prefix = '/api/crew/v1/';
        $this->withToken($this->signIn($crew));
        $revision = $this->getJson($prefix.'training')->assertOk()
            ->assertJsonPath('videos.0.linked', false)
            ->assertJsonPath('videos.0.sharepoint', true)
            ->assertJsonPath('videos.0.source', 'onedrive')
            ->assertJsonPath('videos.0.media', null)
            ->assertDontSee($shareUrl)->json('revision');
        $playback = $prefix."videos/{$video->id}/embed?revision=$revision";
        $this->getJson($playback)->assertForbidden();
        $this->postJson($prefix.'progress', ['revision' => $revision, 'events' => [
            ['kind' => 'page', 'id' => $page->id, 'seconds' => 2],
        ]])->assertOk();
        $this->getJson($playback)->assertOk()->assertJsonPath('sharepoint_url', $shareUrl)
            ->assertHeader('Cache-Control', 'no-store, private');

        $edit = route('admin.sop-videos.update', $video);
        $data = ['sop_id' => $video->sop_id, 'title' => 'Bar Ice', 'is_active' => true];
        $this->actingAs($admin)->putJson($edit, $data + [
            'video_source' => 'onedrive', 'video_url' => $shareUrl.'&download=1',
        ])->assertUnprocessable()->assertJsonValidationErrors('video_url');
        $this->put($edit, $data + [
            'video_source' => 'onedrive', 'video_url' => $shareUrl.'2',
        ])->assertRedirect(route('admin.sop-videos.index'));
        $this->assertSame($shareUrl.'2', $video->refresh()->video_url);

        $this->put($edit, $data + [
            'video_source' => 'upload',
            'video' => UploadedFile::fake()->createWithContent(
                'bar-ice.mp4', pack('N', 24).'ftypisom'.pack('N', 512).'isomiso2',
            ),
        ])->assertRedirect(route('admin.sop-videos.index'));
        $this->assertNull($video->refresh()->video_url);
        $revision = $this->getJson($prefix.'training')->assertOk()
            ->assertJsonPath('videos.0.source', 'upload')
            ->assertJsonPath('videos.0.sharepoint', false)
            ->assertJsonPath('videos.0.media', "video/{$video->id}")->json('revision');
        $this->getJson($prefix."media/video/{$video->id}?revision=$revision")
            ->assertOk()->assertHeader('Content-Type', 'video/mp4');
    }

    private function signIn(User $crew): string
    {
        return $this->postJson('/api/crew/v1/session', ['email' => $crew->email, 'password' => 'password'])
            ->assertOk()->assertJsonPath('user.employee_code', $crew->employee_code)->json('token');
    }

    private function crew(): User
    {
        $concept = StoreConcept::create(['code' => 'TEST', 'name' => 'Test']);
        $store = Store::create(['store_concept_id' => $concept->id, 'code' => 'TEST', 'name' => 'Test']);
        $division = CrewDivision::create(['code' => 'OPERATIONAL', 'name' => 'Operasional']);

        return User::factory()->create([
            'role' => 'crew', 'is_active' => true, 'store_id' => $store->id, 'crew_division_id' => $division->id,
            'employee_code' => 'CREW-TEST-001',
        ]);
    }

    private function training(string $key, string $scope = 'all'): array
    {
        // The container header is sufficient for fileinfo to identify this fixture.
        Storage::disk('local')->put("sop-videos/$key.mp4", pack('N', 24).'ftypisom'.pack('N', 512).'isomiso2');
        $sop = Sop::create(['code' => $key, 'title' => $key, 'slug' => $key, 'status' => 'published', 'audience_scope' => $scope]);
        $section = SopSection::create(['sop_id' => $sop->id, 'title' => 'Bagian', 'is_active' => true]);
        $page = SopPage::create([
            'sop_section_id' => $section->id, 'title' => 'Halaman', 'content' => '<p>Materi</p>',
            'minimum_read_seconds' => 2, 'is_active' => true,
        ]);
        $video = SopVideo::create([
            'sop_id' => $sop->id, 'title' => 'Video', 'is_active' => true,
            'video_source' => 'upload', 'video_path' => "sop-videos/$key.mp4",
        ]);
        $quiz = Quiz::create(['sop_id' => $sop->id, 'title' => 'Quiz', 'is_active' => true]);
        $q = $quiz->questions()->create(['question_text' => 'Cara kerja?', 'explanation' => 'Ikuti prosedur.']);
        $option = $q->options()->create(['option_text' => 'Ikuti SOP', 'is_correct' => true]);

        return [$page, $video, $quiz, [$q->id => $option->id]];
    }
}