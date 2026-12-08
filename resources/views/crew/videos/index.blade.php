<x-layouts.crew title="Video SOP">
    <section class="mb-6 rounded-3xl bg-gradient-to-br from-[#8F348E] to-[#DF3C95] p-7 text-white lg:p-9">
        <p class="text-sm text-white/70">Crew Learning</p>
        <h1 class="mt-1 text-2xl font-bold sm:text-3xl">Video SOP</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80">Video terbuka setelah semua halaman SOP selesai dibaca.</p>
    </section>


    <section class="rounded-3xl border bg-white p-6 shadow-sm lg:p-8">
        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Video</h2>
                <p class="mt-1 text-sm text-gray-500">Status akses dan penyelesaian video SOP.</p>
            </div>
            <span class="rounded-full bg-purple-50 px-3 py-1 text-sm font-bold text-[#8F348E]">{{ $items->count() }}
                Video</span>
        </div>

        @forelse ($items as $item)
            <article
                class="mb-3 flex flex-col gap-4 rounded-2xl border border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="font-semibold text-gray-800">{{ $item['video']->sop?->title ?? 'SOP tidak tersedia' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">Video pembelajaran SOP</p>
                    <span
                        class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item['statusClass'] }}">{{ $item['status'] }}</span>
                </div>
                <a href="{{ $item['url'] }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#8F348E] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#762875]">{{ $item['action'] }}
                    →</a>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 px-5 py-12 text-center">
                <h3 class="font-semibold text-gray-700">Belum ada Video SOP</h3>
                <p class="mt-2 text-sm text-gray-500">Video aktif akan muncul di sini setelah disiapkan Admin.</p>
            </div>
        @endforelse
    </section>
</x-layouts.crew>
