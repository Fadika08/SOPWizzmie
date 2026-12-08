<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SopPageProgress;
use App\Models\SopVideoProgress;
use App\Models\User;
use App\Services\CrewMobileTraining;
use App\Services\CrewTrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CrewTrainingController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:1024'],
        ]);
        $key = 'crew-login:'.hash('sha256', Str::lower($data['email']).'|'.$request->ip());
        abort_if(RateLimiter::tooManyAttempts($key, 5), 429, 'Terlalu banyak percobaan. Coba lagi sebentar.');

        $user = User::where('email', $data['email'])->first();
        if (!$user?->isCrew() || !$user->is_active || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'Email atau password Crew tidak sesuai, atau akun tidak aktif.']);
        }

        RateLimiter::clear($key);
        $token = bin2hex(random_bytes(32));
        DB::table('crew_mobile_tokens')->where('user_id', $user->id)->where('expires_at', '<=', now())->delete();
        $expires = now()->addDays(30);
        DB::table('crew_mobile_tokens')->insert([
            'user_id' => $user->id, 'token_hash' => hash('sha256', $token), 'expires_at' => $expires,
        ]);
        $user->forceFill(['last_login_at' => now()])->save();

        return response()->json([
            'token' => $token,
            'expires_at' => $expires->timestamp,
            'user' => [
                'id' => $user->id, 'name' => $user->name,
                'employee_code' => $user->employee_code,
                'store' => $user->store?->name, 'division' => $user->crewDivision?->name,
            ],
        ])->header('Cache-Control', 'private, no-store');
    }

    public function logout(Request $request)
    {
        DB::table('crew_mobile_tokens')->where('token_hash', hash('sha256', $request->bearerToken()))->delete();

        return response()->json(['ok' => true]);
    }

    public function training(Request $request)
    {
        return response()->json(
            (new CrewMobileTraining(CrewTrainingProgress::forCrew($request->user())))->snapshot()
        );
    }

    public function media(Request $request, string $kind, int $id)
    {
        $mobile = new CrewMobileTraining(CrewTrainingProgress::forCrew($request->user()));
        $this->checkRevision($mobile, (string) $request->query('revision'));
        $asset = $mobile->asset($kind, $id);
        abort_unless($asset, 404);
        [$disk, $path] = $asset;
        $storage = Storage::disk($disk);
        abort_unless($storage->exists($path), 404, 'File materi tidak tersedia.');

        $file = $storage->path($path);
        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($file);
        $supported = $kind === 'video'
            ? ['video/mp4', 'video/quicktime', 'video/webm']
            : ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        abort_unless(
            strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf'
                && in_array($type, $supported, true),
            415,
            'Materi Crew hanya mendukung gambar halaman dan video. Proses PDF menjadi gambar di web admin.',
        );

        return response()->file($file, [
            'Content-Type' => $type,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function embed(Request $request, int $id)
    {
        $state = CrewTrainingProgress::forCrew($request->user());
        $video = $state->videos->find($id);
        $url = $video?->crew_embed_url;
        $sharePointUrl = $video?->crew_share_point_url;
        abort_unless($url || $sharePointUrl, 404, 'Pemutar untuk tautan ini belum tersedia.');
        $this->checkRevision(new CrewMobileTraining($state), (string) $request->query('revision'));
        abort_unless($state->videoUnlocked(), 403, 'Sinkronkan progres baca SOP sebelum memutar video tautan.');

        return response()->json($sharePointUrl ? ['sharepoint_url' => $sharePointUrl] : ['embed_url' => $url]);
    }

    public function startQuiz(Request $request, int $id)
    {
        $data = $request->validate(['revision' => ['required', 'string', 'size:64']]);

        return DB::transaction(function () use ($request, $id, $data) {
            $user = $this->lockCrew($request);
            $state = CrewTrainingProgress::forCrew($user);
            $mobile = new CrewMobileTraining($state);
            $this->checkRevision($mobile, $data['revision']);
            abort_unless($state->quizUnlocked(), 403, 'Selesaikan semua Video SOP terlebih dahulu.');
            $quiz = $state->quizzes->find($id);
            abort_unless($quiz, 404);
            abort_unless($quiz->questions->isNotEmpty(), 422, 'Quiz belum memiliki soal.');
            $attempt = $state->attempts->get($quiz->id);
            abort_if($attempt?->status === 'submitted', 409, 'Quiz sudah dikumpulkan.');
            $attempt ??= QuizAttempt::create([
                'user_id' => $user->id, 'quiz_id' => $quiz->id, 'status' => 'started', 'started_at' => now(),
            ]);
            if (!$attempt->started_at) {
                $attempt->update(['started_at' => now()]);
            }

            return response()->json([
                'seconds' => $quiz->time_limit_minutes
                    ? max(0, $attempt->started_at->timestamp + $quiz->time_limit_minutes * 60 - now()->timestamp)
                    : null,
                'questions' => $mobile->questions($quiz),
            ]);
        }, 3);
    }

    public function sync(Request $request)
    {
        $data = $request->validate([
            'revision' => ['required', 'string', 'size:64'],
            'events' => ['required', 'array', 'max:100'],
            'events.*.kind' => ['required', 'in:page,video,quiz,review'],
            'events.*.id' => ['required', 'integer', 'min:1'],
            'events.*.seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
            'events.*.answers' => ['nullable', 'array', 'max:500'],
            'events.*.answers.*' => ['nullable', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($request, $data) {
            $user = $this->lockCrew($request);
            $state = CrewTrainingProgress::forCrew($user);
            $mobile = new CrewMobileTraining($state);
            $this->checkRevision($mobile, $data['revision']);

            foreach ($data['events'] as $event) {
                $this->record($state, $user, $event);
            }

            return response()->json((new CrewMobileTraining(CrewTrainingProgress::forCrew($user)))->snapshot());
        }, 3);
    }

    private function lockCrew(Request $request): User
    {
        $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
        abort_unless($user->isCrew() && $user->is_active, 401, 'Akun Crew tidak aktif.');

        return $user;
    }

    private function checkRevision(CrewMobileTraining $training, string $revision): void
    {
        abort_unless(hash_equals($training->revision(), $revision), 409, 'Admin memperbarui materi. Perbarui paket untuk melanjutkan.');
    }

    private function record(CrewTrainingProgress $state, User $user, array $event): void
    {
        $id = (int) $event['id'];

        if ($event['kind'] === 'page') {
            $page = $state->pages->firstWhere('id', $id);
            abort_unless($page, 404);
            if ($state->completedPageIds->contains($id)) {
                return;
            }
            $sop = $state->sops->find($page->section->sop_id);
            abort_unless($state->nextUnreadPage($sop)?->id === $id, 403, 'Baca halaman SOP secara berurutan.');
            $seconds = max(0, (int) $page->minimum_read_seconds);
            abort_if(($event['seconds'] ?? 0) < $seconds, 422, 'Waktu minimum membaca belum terpenuhi.');
            $progress = SopPageProgress::firstOrNew([
                'user_id' => $user->id, 'sop_page_id' => $id, 'sop_id' => $sop->id,
            ]);
            $progress->started_at ??= now()->subSeconds($seconds);
            $progress->scrolled_to_bottom_at ??= now();
            $progress->completed_at ??= now();
            $progress->save();
            $state->completedPageIds->push($id);

            return;
        }

        if ($event['kind'] === 'video') {
            abort_unless($state->videoUnlocked(), 403, 'Baca semua halaman SOP terlebih dahulu.');
            abort_unless($state->videos->find($id), 404);
            if (!$state->completedVideoIds->contains($id)) {
                SopVideoProgress::firstOrCreate(
                    ['user_id' => $user->id, 'sop_video_id' => $id],
                    ['completed_at' => now()],
                );
                $state->completedVideoIds->push($id);
            }

            return;
        }

        $quiz = $state->quizzes->find($id);
        abort_unless($quiz, 404);
        if ($event['kind'] === 'review') {
            abort_unless($state->reviewUnlocked(), 403, 'Kumpulkan semua Quiz terlebih dahulu.');
            $attempt = $state->attempts->get($id);
            if (!$attempt->reviewed_at) {
                $attempt->update(['reviewed_at' => now()]);
            }

            return;
        }

        abort_unless($state->quizUnlocked(), 403, 'Selesaikan semua Video SOP terlebih dahulu.');
        $attempt = $state->attempts->get($id);
        if ($attempt?->status === 'submitted') {
            return;
        }

        if ($quiz->time_limit_minutes) {
            abort_unless($attempt?->started_at, 422, 'Mulai quiz berbatas waktu saat online.');
        }
        $attempt ??= QuizAttempt::create([
            'user_id' => $user->id, 'quiz_id' => $id, 'status' => 'started', 'started_at' => now(),
        ]);
        $this->grade($quiz, $attempt, $event['answers'] ?? []);
        $state->attempts->put($id, $attempt);
    }

    private function grade(Quiz $quiz, QuizAttempt $attempt, array $answers): void
    {
        abort_if($quiz->questions->isEmpty(), 422, 'Quiz belum memiliki soal.');
        $expired = $quiz->time_limit_minutes
            && now()->timestamp >= $attempt->started_at->timestamp + $quiz->time_limit_minutes * 60;
        $questionIds = $quiz->questions->modelKeys();
        abort_if(array_diff(array_keys($answers), $questionIds), 422, 'Daftar soal sudah berubah.');
        $correct = 0;
        foreach ($quiz->questions as $question) {
            abort_unless($question->options->where('is_correct', true)->count() === 1, 422, 'Hubungi admin untuk memeriksa kunci jawaban.');
            $selectedId = $expired ? null : ($answers[$question->id] ?? null);
            $selected = $selectedId === null ? null : $question->options->find($selectedId);
            abort_if($selectedId !== null && !$selected, 422, 'Pilihan jawaban tidak sesuai dengan soal.');
            $isCorrect = $selected?->is_correct === true;
            $correct += (int) $isCorrect;
            $attempt->answers()->create([
                'question_id' => $question->id, 'selected_option_id' => $selected?->id, 'is_correct' => $isCorrect,
            ]);
        }
        $total = $quiz->questions->count();
        $attempt->update([
            'status' => 'submitted', 'score' => round($correct / $total * 100, 2),
            'correct_answers' => $correct, 'wrong_answers' => $total - $correct, 'submitted_at' => now(),
        ]);
    }
}