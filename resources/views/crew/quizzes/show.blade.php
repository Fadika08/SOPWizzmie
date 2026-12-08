<x-layouts.crew title="Quiz SOP">
    <div x-data="{
        remaining: @js($remainingSeconds),
        timer: null,
    
        get displayTime() {
            const menit = Math.floor(this.remaining / 60);
            const detik = this.remaining % 60;
    
            return String(menit).padStart(2, '0') +
                ':' + String(detik).padStart(2, '0');
        },
    
        init() {
            if (this.remaining === null) return;
    
            this.timer = setInterval(() => {
                if (this.remaining > 0) {
                    this.remaining--;
                }
    
                if (this.remaining <= 0) {
                    clearInterval(this.timer);
                    this.$refs.quizForm.requestSubmit();
                }
            }, 1000);
        },
    
        destroy() {
            clearInterval(this.timer);
        }
    }" class="mx-auto max-w-4xl space-y-6">
        <div>
            <p class="text-sm font-medium text-[#8F348E]">
                Pembelajaran SOP
            </p>

            <h1 class="mt-2 text-2xl font-bold text-zinc-800">
                {{ $quiz->title }}
            </h1>

            <p class="mt-2 text-sm text-zinc-500">
                {{ $quiz->description }}
            </p>
        </div>

        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Quiz hanya dapat disubmit satu kali. Periksa jawaban sebelum mengirim.
        </div>

        @if (!is_null($remainingSeconds))
            <div class="sticky top-3 z-10 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-medium text-zinc-600">
                        Sisa waktu
                    </span>

                    <span class="font-mono text-lg font-bold text-[#8F348E]" x-text="displayTime">
                    </span>
                </div>
            </div>
        @endif

        <form x-ref="quizForm" method="POST" action="{{ route('crew.quizzes.submit', $quiz) }}" class="space-y-5">
            @csrf

            @foreach ($quiz->questions as $question)
                <section class="rounded-2xl border border-zinc-200 bg-white p-5 sm:p-6">
                    <div class="flex items-start gap-3">
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-sm font-bold text-[#8F348E]">
                            {{ $loop->iteration }}
                        </span>

                        <h2 class="font-semibold leading-6 text-zinc-800">
                            {{ $question->question_text }}
                        </h2>
                    </div>

                    <div class="mt-5 space-y-3">
                        @foreach ($question->options as $option)
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-xl border border-zinc-200 p-4 transition hover:border-[#8F348E] hover:bg-purple-50">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                                    @checked(old('answers.' . $question->id) == $option->id)
                                    class="mt-1 border-zinc-300 text-[#8F348E] focus:ring-[#8F348E]">

                                <span class="text-sm leading-6 text-zinc-700">
                                    {{ $option->option_text }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error('answers.' . $question->id)
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </section>
            @endforeach

            @error('answers')
                <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                    {{ $message }}
                </div>
            @enderror

            <div class="flex justify-end rounded-2xl border border-zinc-200 bg-white p-4">
                <button type="submit"
                    onclick="return confirm('Yakin ingin mengumpulkan jawaban? Quiz tidak dapat dikerjakan ulang.')"
                    class="rounded-xl bg-[#8F348E] px-6 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                    Kumpulkan Jawaban
                </button>
            </div>
        </form>
    </div>
</x-layouts.crew>
