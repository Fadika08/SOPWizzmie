<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Sop;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $quizzes = Quiz::query()
            ->with('sop')
            ->withCount('questions')
            ->when($request->filled('q'), function ($query) use ($request) {
                $kataKunci = trim($request->q);

                $query->where(function ($subQuery) use ($kataKunci) {
                    $subQuery->where('title', 'like', "%{$kataKunci}%")
                        ->orWhereHas('sop', function ($sopQuery) use ($kataKunci) {
                            $sopQuery->where('title', 'like', "%{$kataKunci}%");
                        });
                });
            })
            ->when($request->status === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        $sops = Sop::query()
            ->whereNotIn('id', Quiz::query()->select('sop_id'))
            ->orderBy('title')
            ->get();

        return view('admin.quizzes.create', compact('sops'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sop_id' => [
                'required',
                'integer',
                'exists:sops,id',
                Rule::unique('quizzes', 'sop_id'),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'passing_score' => ['required', 'integer', 'between:1,100'],
            'time_limit_minutes' => ['nullable', 'integer', 'between:1,180'],
            'is_active' => ['required', 'boolean'],
        ]);

        $quiz = Quiz::create($data);

        return redirect()
            ->route('admin.quizzes.questions.index', $quiz)
            ->with('success', 'Quiz berhasil dibuat. Silakan tambahkan soal.');
    }

    public function edit(Quiz $quiz)
    {
        $sops = Sop::query()
            ->whereNotIn(
                'id',
                Quiz::query()
                    ->where('id', '!=', $quiz->id)
                    ->select('sop_id')
            )
            ->orderBy('title')
            ->get();

        return view('admin.quizzes.edit', compact('quiz', 'sops'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'sop_id' => [
                'required',
                'integer',
                'exists:sops,id',
                Rule::unique('quizzes', 'sop_id')->ignore($quiz->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'passing_score' => ['required', 'integer', 'between:1,100'],
            'time_limit_minutes' => ['nullable', 'integer', 'between:1,180'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($quiz->attempts()->exists()) {
            $batasWaktuBaru = $data['time_limit_minutes'] ?? null;

            $isiBerubah =
                (int) $data['sop_id'] !== (int) $quiz->sop_id ||
                (int) $data['passing_score'] !== (int) $quiz->passing_score ||
                $batasWaktuBaru != $quiz->time_limit_minutes;

            if ($isiBerubah) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'SOP, nilai kelulusan, dan batas waktu tidak dapat diubah setelah quiz memiliki riwayat pengerjaan.'
                    );
            }
        }

        $quiz->update($data);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz)
    {
        if ($quiz->attempts()->exists()) {
            return back()->with(
                'error',
                'Quiz memiliki riwayat pengerjaan dan tidak dapat dihapus. Nonaktifkan quiz jika sudah tidak digunakan.'
            );
        }

        $quiz->delete();

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Quiz berhasil dihapus.');
    }
}