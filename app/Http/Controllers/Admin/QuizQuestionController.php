<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizQuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $quiz->load('sop', 'questions.options');

        $locked = $quiz->attempts()->exists();

        return view(
            'admin.quizzes.questions.index',
            compact('quiz', 'locked')
        );
    }

    public function create(Quiz $quiz)
    {
        if ($quiz->attempts()->exists()) {
            return redirect()
                ->route('admin.quizzes.questions.index', $quiz)
                ->with('error', 'Soal tidak dapat diubah karena quiz sudah pernah dikerjakan.');
        }

        return view('admin.quizzes.questions.create', [
            'quiz' => $quiz,
            'question' => null,
        ]);
    }

    public function store(Request $request, Quiz $quiz)
    {
        if ($quiz->attempts()->exists()) {
            return back()->with(
                'error',
                'Quiz sudah memiliki riwayat pengerjaan. Soal tidak dapat ditambahkan.'
            );
        }

        $data = $this->validateQuestion($request);

        DB::transaction(function () use ($quiz, $data) {
            $question = $quiz->questions()->create([
                'question_text' => trim($data['question_text']),
                'explanation' => $data['explanation'] ?? null,
                'sort_order' => ((int) $quiz->questions()->max('sort_order')) + 1,
            ]);

            $this->saveOptions($question, $data);
        });

        return redirect()
            ->route('admin.quizzes.questions.index', $quiz)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz, QuizQuestion $question)
    {
        abort_unless((int) $question->quiz_id === (int) $quiz->id, 404);

        if ($quiz->attempts()->exists()) {
            return redirect()
                ->route('admin.quizzes.questions.index', $quiz)
                ->with('error', 'Soal tidak dapat diubah karena quiz sudah pernah dikerjakan.');
        }

        $question->load('options');

        return view(
            'admin.quizzes.questions.edit',
            compact('quiz', 'question')
        );
    }

    public function update(
        Request $request,
        Quiz $quiz,
        QuizQuestion $question
    ) {
        abort_unless((int) $question->quiz_id === (int) $quiz->id, 404);

        if ($quiz->attempts()->exists()) {
            return back()->with(
                'error',
                'Soal tidak dapat diubah karena quiz sudah memiliki riwayat pengerjaan.'
            );
        }

        $data = $this->validateQuestion($request);

        DB::transaction(function () use ($question, $data) {
            $question->update([
                'question_text' => trim($data['question_text']),
                'explanation' => $data['explanation'] ?? null,
            ]);

            $question->options()->delete();

            $this->saveOptions($question, $data);
        });

        return redirect()
            ->route('admin.quizzes.questions.index', $quiz)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, QuizQuestion $question)
    {
        abort_unless((int) $question->quiz_id === (int) $quiz->id, 404);

        if ($quiz->attempts()->exists()) {
            return back()->with(
                'error',
                'Soal tidak dapat dihapus karena quiz sudah memiliki riwayat pengerjaan.'
            );
        }

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    private function validateQuestion(Request $request): array
    {
        return $request->validate([
            'question_text' => ['required', 'string', 'max:10000'],
            'explanation' => ['nullable', 'string', 'max:5000'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string', 'max:500'],
            'correct_option' => ['required', 'integer', 'between:0,3'],
        ]);
    }

    private function saveOptions(
        QuizQuestion $question,
        array $data
    ): void {
        foreach ($data['options'] as $index => $text) {
            $question->options()->create([
                'option_text' => trim($text),
                'is_correct' => (int) $index === (int) $data['correct_option'],
                'sort_order' => (int) $index + 1,
            ]);
        }
    }
}