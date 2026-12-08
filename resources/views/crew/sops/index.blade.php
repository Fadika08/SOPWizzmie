<x-layouts.crew title="SOP Saya">
    @php
        $user = auth()->user();
    @endphp

    {{-- Hero --}}
    <section
        class="mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-[#8F348E] to-[#DF3C95] p-7 text-white lg:p-10">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-white/75">
                Halo, {{ $user->name }}
            </p>

            <h1 class="mt-2 text-3xl font-bold lg:text-4xl">
                SOP Pembelajaran Saya
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/85 sm:text-base">
                Pelajari SOP yang ditentukan untuk outlet dan divisi Anda.
                Selesaikan setiap tahap secara berurutan agar pembelajaran tercatat dengan benar.
            </p>

            <div class="mt-6 flex flex-wrap gap-2">
                @if ($user->store)
                    <span class="rounded-xl border border-white/20 bg-white/10 px-3 py-2 text-sm">
                        {{ $user->store->name }}
                    </span>
                @endif

                @if ($user->crewDivision)
                    <span class="rounded-xl border border-white/20 bg-white/10 px-3 py-2 text-sm">
                        {{ $user->crewDivision->name }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    {{-- Header daftar SOP --}}
    <section>
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    SOP Tersedia
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pantau status dan progres membaca setiap SOP.
                </p>
            </div>

            <span
                class="shrink-0 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-600">
                {{ $sops->count() }} SOP
            </span>
        </div>

        {{-- Daftar kartu SOP --}}
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($sops as $sop)
                @php
                    $scope =
                        $sop->audience_scope instanceof \BackedEnum
                            ? $sop->audience_scope->value
                            : $sop->audience_scope;

                    $scopeLabel = match ($scope) {
                        'all' => 'Semua Crew',
                        'production' => 'Produksi',
                        'operational' => 'Operasional',
                        'custom' => 'Khusus',
                        default => 'Crew',
                    };

                    $sectionCount = $sop->sections_count ?? 0;

                    // Data progres dikirim dari SopController.
                    $totalPages = (int) ($sop->total_pages ?? 0);
                    $completedPages = min((int) ($sop->completed_pages ?? 0), $totalPages);

                    $progressPercent = $totalPages > 0 ? (int) round(($completedPages / $totalPages) * 100) : 0;

                    // Status membaca SOP.
                    $readingStatus = match ($sop->reading_status ?? 'unread') {
                        'read' => [
                            'label' => 'Sudah Dibaca',
                            'icon' => '✓',
                            'classes' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                            'bar' => 'bg-emerald-500',
                        ],
                        'in_progress' => [
                            'label' => 'Sedang Dibaca',
                            'icon' => '◷',
                            'classes' => 'bg-amber-50 text-amber-700 ring-amber-200',
                            'bar' => 'bg-[#DF3C95]',
                        ],
                        'no_pages' => [
                            'label' => 'Belum Ada Halaman',
                            'icon' => '!',
                            'classes' => 'bg-gray-50 text-gray-500 ring-gray-200',
                            'bar' => 'bg-gray-300',
                        ],
                        default => [
                            'label' => 'Belum Dibaca',
                            'icon' => '○',
                            'classes' => 'bg-gray-100 text-gray-600 ring-gray-200',
                            'bar' => 'bg-gray-300',
                        ],
                    };

                    // SOP yang sudah selesai dibaca akan dibuka ulang dari halaman pertama.
                    $isRead = ($sop->reading_status ?? 'unread') === 'read';

                    $cardUrl = $isRead
                        ? route('crew.learning.continue', [
                            'sop' => $sop->id,
                            'read_again' => 1,
                        ])
                        : route('crew.learning.continue', $sop);
                @endphp

                <a href="{{ $cardUrl }}" aria-label="Mulai atau lanjutkan pembelajaran SOP {{ $sop->title }}"
                    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#8F348E]/30 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2">
                    {{-- Thumbnail --}}
                    <div class="relative aspect-[16/9] overflow-hidden bg-gray-100">
                        @if ($sop->thumbnail)
                            <img src="{{ asset('storage/' . ltrim($sop->thumbnail, '/')) }}"
                                alt="Thumbnail {{ $sop->title }}" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        @else
                            <div
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-purple-50 to-pink-50">
                                <div class="text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#8F348E] shadow-sm">
                                        <span class="text-xl font-bold">SOP</span>
                                    </div>

                                    <p class="mt-2 text-xs font-medium text-[#8F348E]/75">
                                        Panduan Operasional
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Label cakupan SOP --}}
                        <span
                            class="absolute left-3 top-3 rounded-full border border-white/70 bg-white/95 px-3 py-1.5 text-xs font-semibold text-[#8F348E] shadow-sm">
                            {{ $scopeLabel }}
                        </span>

                        {{-- Status baca pada thumbnail --}}
                        <span
                            class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold shadow-sm ring-1 ring-inset {{ $readingStatus['classes'] }}">
                            <span aria-hidden="true">{{ $readingStatus['icon'] }}</span>
                            {{ $readingStatus['label'] }}
                        </span>
                    </div>

                    {{-- Informasi SOP --}}
                    <div class="flex flex-1 flex-col p-5">
                        <div class="text-xs font-semibold text-[#DF3C95]">
                            {{ $sop->code ?: 'SOP' }}
                            <span class="mx-1 text-gray-300">•</span>
                            Versi {{ $sop->version ?? '1.0' }}
                        </div>

                        <h3
                            class="mt-2 text-lg font-bold leading-snug text-gray-800 transition group-hover:text-[#8F348E]">
                            {{ $sop->title }}
                        </h3>

                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-500">
                            {{ $sop->description ?: 'Pelajari panduan ini sampai seluruh tahap pembelajaran selesai.' }}
                        </p>

                        {{-- Progres membaca --}}
                        <div class="mt-5 rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-sm font-semibold text-gray-700">
                                    Progres membaca
                                </span>

                                @if ($totalPages > 0)
                                    <span class="text-sm font-bold text-[#8F348E]">
                                        {{ $progressPercent }}%
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">
                                        Belum tersedia
                                    </span>
                                @endif
                            </div>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200" role="progressbar"
                                aria-label="Progres membaca {{ $sop->title }}" aria-valuemin="0" aria-valuemax="100"
                                aria-valuenow="{{ $progressPercent }}">
                                <div class="h-full rounded-full transition-all duration-300 {{ $readingStatus['bar'] }}"
                                    style="width: {{ $progressPercent }}%"></div>
                            </div>

                            <div class="mt-2 flex items-center justify-between gap-2 text-xs text-gray-500">
                                <span>
                                    {{ $completedPages }} dari {{ $totalPages }} halaman selesai
                                </span>

                                @if ($totalPages > 0 && $completedPages >= $totalPages)
                                    <span class="font-semibold text-emerald-600">
                                        Selesai
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Footer kartu --}}
                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-gray-100 pt-4 mt-5">
                            <span class="text-xs text-gray-500">
                                {{ $sectionCount }} bagian
                            </span>

                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#8F348E]">
                                @if (($sop->reading_status ?? 'unread') === 'read')
                                    Baca Kembali
                                @elseif (($sop->reading_status ?? 'unread') === 'in_progress')
                                    Lanjutkan
                                @else
                                    Mulai Membaca
                                @endif

                                <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">
                                    →
                                </span>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="sm:col-span-2 xl:col-span-3">
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-purple-50 text-[#8F348E]">
                            <span class="text-xl font-bold">SOP</span>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-gray-800">
                            Belum Ada SOP
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-500">
                            Belum ada SOP yang tersedia untuk outlet dan divisi Anda.
                            Silakan hubungi Admin jika seharusnya sudah mendapatkan SOP.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.crew>
