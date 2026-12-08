<x-layouts.crew title="Review Quiz">
    <div class="mx-auto max-w-4xl space-y-6">

        <div>
            <p class="text-sm font-medium text-[#8F348E]">
                Hasil Pembelajaran
            </p>

            <h1 class="mt-2 text-2xl font-bold text-zinc-800">
                Review Quiz
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                {{ $quiz->title }}
            </p>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <p class="text-sm text-zinc-500">Nilai kamu</p>

            <div class="mt-2 flex flex-wrap items-end gap-3">
                <span class="text-4xl font-bold text-[#8F348E]">
                    {{ number_format((float) $attempt->score, 2) }}
                </span>

                <span class="mb-1 text-sm text-zinc-500">/ 100</span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-green-50 p-4">
                    <p class="text-xs text-green-700">Jawaban benar</p>
                    <p class="mt-1 text-xl font-bold text-green-800">
                        {{ $attempt->correct_answers }}
                    </p>
                </div>

                <div class="rounded-xl bg-red-50 p-4">
                    <p class="text-xs text-red-700">Jawaban salah</p>
                    <p class="mt-1 text-xl font-bold text-red-800">
                        {{ $attempt->wrong_answers }}
                    </p>
                </div>

                <div class="col-span-2 rounded-xl bg-purple-50 p-4 sm:col-span-1">
                    <p class="text-xs text-[#8F348E]">Nilai kelulusan</p>
                    <p class="mt-1 text-xl font-bold text-[#8F348E]">
                        {{ $quiz->passing_score }}
                    </p>
                </div>
            </div>

            @if ((float) $attempt->score >= $quiz->passing_score)
                <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-semibold text-green-700">
                    Kamu mencapai nilai kelulusan.
                </p>
            @else
                <p class="mt-5 rounded-xl bg-amber-50 p-4 text-sm font-semibold text-amber-800">
                    Nilai belum mencapai batas kelulusan. Pelajari kembali pembahasan di bawah.
                </p>
            @endif
        </div>

        <div class="space-y-4">
            @foreach ($quiz->questions as $question)
                @php
                    $jawaban = $answers->get($question->id);
                    $opsiDipilih = $jawaban?->selectedOption;
                    $opsiBenar = $question->options->firstWhere('is_correct', true);
                @endphp

                <section class="rounded-2xl border border-zinc-200 bg-white p-5">
                    <h2 class="font-semibold leading-6 text-zinc-800">
                        {{ $loop->iteration }}. {{ $question->question_text }}
                    </h2>

                    <div class="mt-4 space-y-2">
                        @foreach ($question->options as $option)
                            <div
                                class="rounded-xl border p-3 text-sm
                                @if ($option->is_correct) border-green-200 bg-green-50 text-green-800
                                @elseif ($opsiDipilih?->id === $option->id)
                                    border-red-200 bg-red-50 text-red-800
                                @else
                                    border-zinc-200 bg-white text-zinc-600 @endif">

                                {{ chr(64 + $loop->iteration) }}.
                                {{ $option->option_text }}

                                @if ($option->is_correct)
                                    <span class="font-semibold">
                                        — Jawaban benar
                                    </span>
                                @elseif ($opsiDipilih?->id === $option->id)
                                    <span class="font-semibold">
                                        — Jawaban kamu
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 rounded-xl bg-zinc-50 p-4 text-sm">
                        <p class="font-semibold text-zinc-800">
                            Jawaban kamu
                        </p>

                        <p class="mt-1 text-zinc-600">
                            {{ $opsiDipilih?->option_text ?? 'Tidak dijawab' }}
                        </p>

                        <p class="mt-4 font-semibold text-zinc-800">
                            Jawaban yang benar
                        </p>

                        <p class="mt-1 text-green-700">
                            {{ $opsiBenar?->option_text ?? 'Belum tersedia' }}
                        </p>

                        @if ($question->explanation)
                            <p class="mt-4 font-semibold text-zinc-800">
                                Pembahasan
                            </p>

                            <p class="mt-1 leading-6 text-zinc-600">
                                {{ $question->explanation }}
                            </p>
                        @endif
                    </div>
                </section>
            @endforeach
        </div>

        <a href="{{ route('crew.reviews.index') }}"
            class="inline-flex rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
            Kembali ke Daftar Review
        </a>
    </div>
</x-layouts.crew>
