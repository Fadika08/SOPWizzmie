<x-layouts.admin title="Kelola Soal Quiz">
    <div class="space-y-6">

        <div>
            <a href="{{ route('admin.quizzes.index') }}" class="text-sm font-medium text-[#8F348E]">
                ← Kembali ke Manajemen Quiz
            </a>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-800">
                        Kelola Soal
                    </h1>

                    <p class="mt-1 text-sm text-zinc-500">
                        {{ $quiz->title }}
                    </p>
                </div>

                @if (!$locked)
                    <a href="{{ route('admin.quizzes.questions.create', $quiz) }}"
                        class="rounded-xl bg-[#8F348E] px-4 py-3 text-center text-sm font-semibold text-white">
                        + Tambah Soal
                    </a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($locked)
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Quiz sudah memiliki riwayat pengerjaan. Soal dan pilihan jawaban dikunci untuk menjaga konsistensi hasil
                Crew.
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($quiz->questions as $question)
                <div class="rounded-2xl border border-zinc-200 bg-white p-5">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#8F348E]">
                                Soal {{ $loop->iteration }}
                            </p>

                            <h2 class="mt-2 font-semibold text-zinc-800">
                                {{ $question->question_text }}
                            </h2>
                        </div>

                        @if (!$locked)
                            <div class="flex gap-2">
                                <a href="{{ route('admin.quizzes.questions.edit', [$quiz, $question]) }}"
                                    class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                                    Edit
                                </a>

                                <form method="POST"
                                    action="{{ route('admin.quizzes.questions.destroy', [$quiz, $question]) }}"
                                    onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($question->options as $option)
                            <div
                                class="rounded-xl border p-3 text-sm
                                {{ $option->is_correct
                                    ? 'border-green-200 bg-green-50 text-green-800'
                                    : 'border-zinc-200 bg-zinc-50 text-zinc-700' }}">

                                {{ chr(64 + $loop->iteration) }}.
                                {{ $option->option_text }}

                                @if ($option->is_correct)
                                    <span class="ml-1 font-semibold">
                                        — Jawaban benar
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($question->explanation)
                        <div class="mt-4 rounded-xl bg-purple-50 p-4 text-sm text-zinc-700">
                            <p class="mb-1 font-semibold text-[#8F348E]">
                                Pembahasan
                            </p>
                            {{ $question->explanation }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-zinc-300 bg-white p-12 text-center">
                    <h2 class="font-semibold text-zinc-800">
                        Belum ada soal
                    </h2>
                    <p class="mt-2 text-sm text-zinc-500">
                        Tambahkan soal pertama untuk quiz ini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
