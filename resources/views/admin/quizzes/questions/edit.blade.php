<x-layouts.admin title="Edit Soal">
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route('admin.quizzes.questions.index', $quiz) }}" class="text-sm font-medium text-[#8F348E]">
                ← Kembali ke Daftar Soal
            </a>

            <h1 class="mt-3 text-2xl font-bold text-zinc-800">
                Edit Soal
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                {{ $quiz->title }}
            </p>
        </div>

        <form method="POST" action="{{ route('admin.quizzes.questions.update', [$quiz, $question]) }}"
            class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6">
            @csrf
            @method('PUT')

            @include('admin.quizzes.questions._form', [
                'quiz' => $quiz,
                'question' => $question,
            ])

            <div class="flex justify-end gap-3 border-t border-zinc-100 pt-5">
                <a href="{{ route('admin.quizzes.questions.index', $quiz) }}"
                    class="rounded-xl border border-zinc-300 px-5 py-3 text-sm font-semibold text-zinc-700">
                    Batal
                </a>

                <button type="submit" class="rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
