<x-layouts.crew title="Soal / Quiz">
    <section class="mb-6 rounded-3xl bg-gradient-to-br from-[#8F348E] to-[#DF3C95] p-7 text-white lg:p-9">
        <p class="text-sm text-white/70">Crew Learning</p>
        <h1 class="mt-1 text-2xl font-bold sm:text-3xl">Soal / Quiz</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80">Pilih quiz yang tersedia. Quiz hanya dapat
            dikerjakan setelah semua video SOP selesai ditonton.</p>
    </section>


    <section class="rounded-3xl border bg-white p-6 shadow-sm lg:p-8">
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Quiz</h2>
                <p class="mt-1 text-sm text-gray-500">Status pengerjaan untuk akun Crew kamu.</p>
            </div>
            <span class="rounded-full bg-purple-50 px-3 py-1 text-sm font-bold text-[#8F348E]">{{ $items->count() }}
                Quiz</span>
        </div>

        @forelse ($items as $item)
            <article
                class="mb-3 flex flex-col gap-4 rounded-2xl border border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="font-semibold text-gray-800">{{ $item['quiz']->sop?->title ?? 'SOP tidak tersedia' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">Quiz SOP</p>
                    <span
                        class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item['statusClass'] }}">{{ $item['status'] }}</span>
                    @if ($item['showScore'] && $item['attempt']?->status === 'submitted')
                        <p class="mt-2 text-sm text-gray-500">Nilai: {{ $item['attempt']->score ?? 0 }}</p>
                    @endif
                </div>
                @if ($item['url'])
                    <a href="{{ $item['url'] }}"
                        class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#8F348E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#762875]">{{ $item['action'] }}
                        →</a>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 px-5 py-12 text-center">
                <h3 class="font-semibold text-gray-700">Belum ada Quiz</h3>
                <p class="mt-2 text-sm text-gray-500">Quiz aktif akan muncul di sini setelah disiapkan Admin.</p>
            </div>
        @endforelse
    </section>
</x-layouts.crew>
