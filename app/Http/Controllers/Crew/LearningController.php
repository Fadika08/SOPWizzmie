<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Sop;
use App\Models\SopVideo;
use App\Models\User;
use App\Models\SopVideoProgress;
use App\Services\CrewTrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LearningController extends Controller
{
    /**
     * Mengarahkan Crew ke tahap pembelajaran berikutnya.
     */
    public function continue(Request $request, Sop $sop)
    {
        $user = auth()->user();

        $this->ensureSopAccessible($sop, $user);
        $progress = CrewTrainingProgress::forCrew($user);

        // Jika crew memilih "Baca Kembali", buka halaman SOP pertama yang aktif.
        // Jangan lanjutkan ke quiz, review, atau video.
        if ($request->boolean('read_again')) {
            $firstPageId = DB::table('sop_pages')
                ->join(
                    'sop_sections',
                    'sop_sections.id',
                    '=',
                    'sop_pages.sop_section_id'
                )
                ->where('sop_sections.sop_id', $sop->id)
                ->where('sop_sections.is_active', true)
                ->where('sop_pages.is_active', true)
                ->orderBy('sop_sections.sort_order')
                ->orderBy('sop_pages.sort_order')
                ->value('sop_pages.id');

            if ($firstPageId) {
                return redirect()->route('crew.sops.pages.show', [
                    'sop' => $sop,
                    'page' => $firstPageId,
                ]);
            }

            return redirect()
                ->route('crew.sops.show', $sop)
                ->with('error', 'SOP ini belum memiliki halaman aktif untuk dibaca kembali.');
        }

        if ($page = $progress->nextUnreadPage($sop)) {
            return redirect()->route('crew.sops.pages.show', [$sop, $page]);
        }

        if (!$progress->pagesCompleted()) {
            return redirect()->route('crew.sops.index')
                ->with('error', 'Selesaikan semua halaman SOP terlebih dahulu.');
        }

        if (!$progress->videoCompleted()) {
            $video = $progress->videos->firstWhere('sop_id', $sop->id);

            return $video && !$progress->completedVideoIds->contains($video->id)
                ? redirect()->route('crew.videos.show', $video)
                : redirect()->route('crew.videos.index');
        }

        $quiz = $progress->quizzes->firstWhere('sop_id', $sop->id);

        if (!$quiz) {
            return redirect()->route('crew.quizzes.index');
        }

        return $progress->reviewUnlocked()
            ? redirect()->route('crew.quizzes.review', $quiz)
            : redirect()->route('crew.quizzes.show', $quiz);
    }

    public function indexQuizzes()
    {
        $progress = CrewTrainingProgress::forCrew(auth()->user());
        $items = $progress->quizzes->map(function (Quiz $quiz) use ($progress) {
            $attempt = $progress->attempts->get($quiz->id);

            [$status, $statusClass, $url, $action] = match (true) {
                !$progress->pagesCompleted() => ['Terkunci · SOP belum selesai', 'bg-gray-100 text-gray-600', route('crew.sops.index'), 'Buka SOP'],
                !$progress->quizUnlocked() => ['Terkunci · Video belum selesai', 'bg-gray-100 text-gray-600', route('crew.videos.index'), 'Buka Video'],
                $progress->reviewUnlocked() => ['Quiz selesai', 'bg-green-100 text-green-700', route('crew.quizzes.review', $quiz), 'Lihat hasil'],
                $attempt?->status === 'submitted' => ['Quiz selesai · Selesaikan quiz lainnya', 'bg-green-100 text-green-700', null, null],
                $attempt !== null => ['Sedang dikerjakan', 'bg-amber-100 text-amber-700', route('crew.quizzes.show', $quiz), 'Lanjutkan Quiz'],
                default => ['Belum dikerjakan', 'bg-purple-100 text-[#8F348E]', route('crew.quizzes.show', $quiz), 'Mulai Quiz'],
            };

            return compact('quiz', 'attempt', 'status', 'statusClass', 'url', 'action') + [
                'showScore' => $progress->reviewUnlocked(),
            ];
        });

        return view('crew.quizzes.index', compact('items'));
    }

    public function indexReviews()
    {
        $progress = CrewTrainingProgress::forCrew(auth()->user());
        $items = $progress->quizzes->map(function (Quiz $quiz) use ($progress) {
            $attempt = $progress->attempts->get($quiz->id);

            [$status, $statusClass, $url, $action] = match (true) {
                !$progress->reviewUnlocked() => ['Menunggu semua Quiz dikumpulkan', 'bg-gray-100 text-gray-600', route('crew.quizzes.index'), 'Daftar Quiz'],
                $attempt?->reviewed_at !== null => ['Review sudah dibuka', 'bg-green-100 text-green-700', route('crew.quizzes.review', $quiz), 'Buka Review'],
                default => ['Review tersedia', 'bg-purple-100 text-[#8F348E]', route('crew.quizzes.review', $quiz), 'Lihat Review'],
            };

            return compact('quiz', 'attempt', 'status', 'statusClass', 'url', 'action') + [
                'showScore' => $progress->reviewUnlocked(),
            ];
        });

        return view('crew.reviews.index', compact('items'));
    }

    public function indexVideos()
    {
        $progress = CrewTrainingProgress::forCrew(auth()->user());
        $items = $progress->videos->map(function (SopVideo $video) use ($progress) {
            [$status, $statusClass, $url, $action] = match (true) {
                !$progress->videoUnlocked() => ['Terkunci · SOP belum selesai', 'bg-gray-100 text-gray-600', route('crew.sops.index'), 'Buka SOP'],
                $progress->completedVideoIds->contains($video->id) => ['Video selesai', 'bg-green-100 text-green-700', route('crew.videos.show', $video), 'Tonton kembali'],
                default => ['Siap ditonton', 'bg-purple-100 text-[#8F348E]', route('crew.videos.show', $video), 'Tonton Video'],
            };

            return compact('video', 'status', 'statusClass', 'url', 'action');
        });

        return view('crew.videos.index', compact('items'));
    }

    /**
     * Halaman pengerjaan quiz.
     */
    public function showQuiz(Quiz $quiz)
    {
        $user = auth()->user();

        $quiz->load('sop');

        abort_unless($quiz->sop && $quiz->is_active, 404);

        $this->ensureSopAccessible($quiz->sop, $user);

        abort_unless(CrewTrainingProgress::forCrew($user)->quizUnlocked(), 403, 'Selesaikan seluruh Video SOP terlebih dahulu.');

        if (!$quiz->questions()->exists()) {
            return redirect()
                ->route('crew.sops.show', $quiz->sop)
                ->with('error', 'Quiz belum memiliki soal.');
        }

        // Unique index quiz_id + user_id mencegah attempt kedua.
        $attempt = QuizAttempt::firstOrCreate(
            [
                'quiz_id' => $quiz->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'started',
                'started_at' => now(),
            ]
        );

        if ($attempt->status === 'submitted') {
            return $this->afterQuiz($quiz, $user);
        }

        if (!$attempt->started_at) {
            $attempt->update(['started_at' => now()]);
            $attempt->refresh();
        }

        if ($this->isExpired($quiz, $attempt)) {
            $this->finalizeExpiredAttempt($quiz, $attempt);

            return $this->afterQuiz($quiz, $user)->with('error', 'Waktu quiz telah habis.');
        }

        $quiz->load([
            'questions' => fn ($query) => $query->orderBy('sort_order'),
            'questions.options' => fn ($query) => $query
                ->select('id', 'question_id', 'option_text', 'sort_order')
                ->orderBy('sort_order'),
        ]);

        $remainingSeconds = null;

        if ($quiz->time_limit_minutes && $attempt->started_at) {
            $deadline = $attempt->started_at
                ->copy()
                ->addMinutes($quiz->time_limit_minutes);

            $remainingSeconds = max(
                0,
                $deadline->timestamp - now()->timestamp
            );
        }

        return view('crew.quizzes.show', compact(
            'quiz',
            'attempt',
            'remainingSeconds'
        ));
    }

    /**
     * Memeriksa jawaban dan menghitung nilai di server.
     */
    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $user = auth()->user();

        $quiz->load('sop');

        abort_unless($quiz->sop && $quiz->is_active, 404);

        $this->ensureSopAccessible($quiz->sop, $user);

        abort_unless(CrewTrainingProgress::forCrew($user)->quizUnlocked(), 403, 'Selesaikan seluruh Video SOP terlebih dahulu.');

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$attempt) {
            return redirect()->route('crew.quizzes.show', $quiz);
        }

        if ($attempt->status === 'submitted') {
            return $this->afterQuiz($quiz, $user);
        }

        // Jika waktu sudah habis, quiz langsung dikunci.
        if ($this->isExpired($quiz, $attempt)) {
            $this->finalizeExpiredAttempt($quiz, $attempt);

            return $this->afterQuiz($quiz, $user)->with('error', 'Waktu quiz telah habis.');
        }

        $data = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $result = DB::transaction(function () use ($quiz, $user, $data) {
            $attempt = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah dua request submit menghasilkan dua penilaian.
            if ($attempt->status === 'submitted') {
                return 'submitted';
            }

            if ($this->isExpired($quiz, $attempt)) {
                $this->recordExpiredAttempt($quiz, $attempt);

                return 'expired';
            }

            $questions = $quiz->questions()
                ->with('options')
                ->orderBy('sort_order')
                ->get();

            if ($questions->isEmpty()) {
                throw ValidationException::withMessages([
                    'answers' => 'Quiz belum memiliki soal.',
                ]);
            }

            $jawabanBenar = 0;

            foreach ($questions as $question) {
                $opsiBenar = $question->options
                    ->where('is_correct', true);

                if ($opsiBenar->count() !== 1) {
                    throw ValidationException::withMessages([
                        'answers' => 'Ada soal yang belum memiliki tepat satu jawaban benar. Hubungi Admin.',
                    ]);
                }

                $selectedId = $data['answers'][$question->id] ?? null;
                $selectedOption = null;

                if ($selectedId !== null && $selectedId !== '') {
                    $selectedOption = $question->options->firstWhere(
                        'id',
                        (int) $selectedId
                    );

                    if (!$selectedOption) {
                        throw ValidationException::withMessages([
                            'answers.' . $question->id =>
                                'Pilihan jawaban tidak valid.',
                        ]);
                    }
                }

                $benar = $selectedOption
                    && $selectedOption->is_correct;

                if ($benar) {
                    $jawabanBenar++;
                }

                QuizAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_id' => $selectedOption?->id,
                    'is_correct' => (bool) $benar,
                ]);
            }

            $totalSoal = $questions->count();
            $nilai = round(($jawabanBenar / $totalSoal) * 100, 2);

            $attempt->update([
                'status' => 'submitted',
                'score' => $nilai,
                'correct_answers' => $jawabanBenar,
                'wrong_answers' => $totalSoal - $jawabanBenar,
                'submitted_at' => now(),
            ]);

            return 'completed';
        });

        if ($result === 'expired') {
            return $this->afterQuiz($quiz, $user)->with('error', 'Waktu quiz telah habis.');
        }

        return $this->afterQuiz($quiz, $user);
    }

    /**
     * Review hanya tersedia setelah quiz disubmit.
     */
    public function reviewQuiz(Quiz $quiz)
    {
        $user = auth()->user();
        $quiz->load('sop', 'questions.options');

        abort_unless($quiz->sop && $quiz->is_active, 404);
        $this->ensureSopAccessible($quiz->sop, $user);

        $progress = CrewTrainingProgress::forCrew($user);
        abort_unless($progress->reviewUnlocked(), 403, 'Kumpulkan seluruh Quiz terlebih dahulu.');

        $attempt = $progress->attempts->get($quiz->id);
        if (!$attempt->reviewed_at) {
            $attempt->forceFill(['reviewed_at' => now()])->save();
        }

        $answers = $attempt->answers()->with('selectedOption')->get()->keyBy('question_id');

        return view('crew.quizzes.review', compact('quiz', 'attempt', 'answers'));
    }

    /**
     * Halaman video SOP.
     */
    public function showVideo(SopVideo $sopVideo)
    {
        $user = auth()->user();

        $sopVideo->load('sop');

        abort_unless(
            $sopVideo->sop && $sopVideo->is_active,
            404
        );

        $this->ensureSopAccessible($sopVideo->sop, $user);

        $progress = CrewTrainingProgress::forCrew($user);
        abort_unless($progress->videoUnlocked(), 403, 'Selesaikan seluruh halaman SOP terlebih dahulu.');

        if ($sopVideo->video_source === 'upload') {
            abort_unless(
                $sopVideo->video_path
                && Storage::disk('local')->exists($sopVideo->video_path),
                404
            );
        } else {
            abort_unless($sopVideo->video_url, 404);
        }

        return view('crew.videos.show', [
            'sopVideo' => $sopVideo,
            'completed' => $progress->completedVideoIds->contains($sopVideo->id),
            'quizUnlocked' => $progress->quizUnlocked(),
        ]);
    }

    /**
     * Streaming video upload privat.
     */
    public function streamVideo(SopVideo $sopVideo)
    {
        $user = auth()->user();

        $sopVideo->load('sop');

        abort_unless(
            $sopVideo->sop && $sopVideo->is_active,
            404
        );

        $this->ensureSopAccessible($sopVideo->sop, $user);

        abort_unless(
            CrewTrainingProgress::forCrew($user)->videoUnlocked(),
            403,
            'Selesaikan seluruh halaman SOP terlebih dahulu.'
        );

        abort_unless(
            $sopVideo->video_source === 'upload'
            && $sopVideo->video_path
            && Storage::disk('local')->exists($sopVideo->video_path),
            404
        );

        return response()->file(
            Storage::disk('local')->path($sopVideo->video_path),
            [
                'Content-Type' => $sopVideo->mime_type ?: 'video/mp4',
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Crew mengonfirmasi bahwa video sudah ditonton.
     */
    public function completeVideo(SopVideo $sopVideo)
    {
        $user = auth()->user();
        $sopVideo->load('sop');

        abort_unless($sopVideo->sop && $sopVideo->is_active, 404);
        $this->ensureSopAccessible($sopVideo->sop, $user);
        abort_unless(CrewTrainingProgress::forCrew($user)->videoUnlocked(), 403, 'Selesaikan seluruh halaman SOP terlebih dahulu.');
        abort_unless($sopVideo->video_source === 'upload'
            ? $sopVideo->video_path && Storage::disk('local')->exists($sopVideo->video_path)
            : $sopVideo->video_url, 404);

        SopVideoProgress::firstOrCreate(
            ['user_id' => $user->id, 'sop_video_id' => $sopVideo->id],
            ['completed_at' => now()],
        );

        $nextRoute = CrewTrainingProgress::forCrew($user)->quizUnlocked()
            ? 'crew.quizzes.index'
            : 'crew.videos.index';

        return redirect()->route($nextRoute)->with('success', 'Video SOP ditandai selesai.');
    }

    private function afterQuiz(Quiz $quiz, User $user)
    {
        return CrewTrainingProgress::forCrew($user)->reviewUnlocked()
            ? redirect()->route('crew.quizzes.review', $quiz)
            : redirect()->route('crew.quizzes.index');
    }

    private function isExpired(
        Quiz $quiz,
        QuizAttempt $attempt
    ): bool {
        if (!$quiz->time_limit_minutes || !$attempt->started_at) {
            return false;
        }

        return now()->greaterThanOrEqualTo(
            $attempt->started_at->copy()
                ->addMinutes($quiz->time_limit_minutes)
        );
    }

    private function finalizeExpiredAttempt(
        Quiz $quiz,
        QuizAttempt $attempt
    ): void {
        DB::transaction(function () use ($quiz, $attempt) {
            $locked = QuizAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === 'submitted') {
                return;
            }

            $this->recordExpiredAttempt($quiz, $locked);
        });
    }

    private function recordExpiredAttempt(
        Quiz $quiz,
        QuizAttempt $attempt
    ): void {
        $questions = $quiz->questions()->get();

        foreach ($questions as $question) {
            QuizAnswer::firstOrCreate(
                [
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'selected_option_id' => null,
                    'is_correct' => false,
                ]
            );
        }

        $attempt->update([
            'status' => 'submitted',
            'score' => 0,
            'correct_answers' => 0,
            'wrong_answers' => $questions->count(),
            'submitted_at' => now(),
        ]);
    }

    private function ensureSopAccessible(Sop $sop, User $user): void
    {
        abort_unless($sop->isPublished(), 404);
        abort_unless(Sop::query()->forUser($user)->whereKey($sop->id)->exists(), 403);
    }
}
