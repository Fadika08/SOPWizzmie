@php
    $opsiDefault = $question
        ? $question->options->sortBy('sort_order')->values()->pluck('option_text')->all()
        : ['', '', '', ''];

    $opsi = old('options', $opsiDefault);

    while (count($opsi) < 4) {
        $opsi[] = '';
    }

    $opsi = array_slice(array_values($opsi), 0, 4);

    $jawabanDefault = 0;

    if ($question) {
        $posisiBenar = $question->options->sortBy('sort_order')->values()->search(fn($option) => $option->is_correct);

        if ($posisiBenar !== false) {
            $jawabanDefault = $posisiBenar;
        }
    }

    $jawabanBenar = (int) old('correct_option', $jawabanDefault);
@endphp

<div class="space-y-6">

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Pertanyaan
        </label>

        <textarea name="question_text" rows="4" required
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">{{ old('question_text', $question?->question_text) }}</textarea>

        @error('question_text')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <div class="mb-3">
            <h2 class="text-sm font-semibold text-zinc-800">
                Pilihan Jawaban
            </h2>
            <p class="mt-1 text-xs text-zinc-500">
                Isi empat pilihan dan pilih satu jawaban yang benar.
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($opsi as $index => $teks)
                <div class="rounded-xl border border-zinc-200 p-4">
                    <div class="flex items-center gap-3">
                        <input type="radio" name="correct_option" value="{{ $index }}" required
                            @checked($jawabanBenar === $index) class="border-zinc-300 text-[#8F348E] focus:ring-[#8F348E]">

                        <label class="text-sm font-semibold text-zinc-700">
                            Pilihan {{ chr(65 + $index) }}
                        </label>

                        <span class="ml-auto text-xs text-zinc-400">
                            Pilih lingkaran untuk menandai jawaban benar
                        </span>
                    </div>

                    <input type="text" name="options[{{ $index }}]" value="{{ $teks }}" required
                        maxlength="500" placeholder="Masukkan pilihan jawaban"
                        class="mt-3 w-full rounded-xl border-zinc-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">

                    @if ($errors->has('options.' . $index))
                        <p class="mt-1 text-sm text-red-600">
                            {{ $errors->first('options.' . $index) }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>

        @error('options')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @error('correct_option')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Pembahasan Jawaban
        </label>

        <textarea name="explanation" rows="4" placeholder="Jelaskan mengapa jawaban tersebut benar."
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">{{ old('explanation', $question?->explanation) }}</textarea>

        @error('explanation')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
