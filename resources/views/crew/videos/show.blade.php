<x-layouts.crew title="Video SOP">
    <div class="mx-auto max-w-5xl space-y-6">

        <div>
            <p class="text-sm font-medium text-[#8F348E]">
                Video Pembelajaran
            </p>

            <h1 class="mt-2 text-2xl font-bold text-zinc-800">
                {{ $sopVideo->title }}
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                SOP: {{ $sopVideo->sop->title }}
            </p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white p-4 sm:p-6">

            @if ($sopVideo->video_source === 'upload')
                <video controls controlsList="nodownload" disablepictureinpicture preload="metadata"
                    class="w-full rounded-xl bg-black">
                    <source src="{{ route('crew.videos.stream', $sopVideo) }}"
                        type="{{ $sopVideo->mime_type ?: 'video/mp4' }}">

                    Browser kamu tidak mendukung pemutaran video.
                </video>
            @elseif ($sopVideo->embed_url)
                <div class="aspect-video overflow-hidden rounded-xl bg-black">
                    <iframe src="{{ $sopVideo->embed_url }}" class="h-full w-full"
                        allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin" title="{{ $sopVideo->title }}">
                    </iframe>
                </div>
            @else
                <div class="rounded-xl bg-zinc-50 p-8 text-center">
                    <p class="font-semibold text-zinc-800">
                        Video tersedia melalui penyedia eksternal
                    </p>

                    <p class="mt-2 text-sm text-zinc-500">
                        Buka video menggunakan akun yang memiliki izin akses.
                    </p>

                    <a href="{{ $sopVideo->video_url }}" target="_blank" rel="noopener noreferrer"
                        class="mt-4 inline-flex rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white">
                        Buka Video
                    </a>
                </div>
            @endif

            @if ($sopVideo->description)
                <div class="mt-5">
                    <h2 class="font-semibold text-zinc-800">
                        Deskripsi
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-zinc-600">
                        {{ $sopVideo->description }}
                    </p>
                </div>
            @endif

            <div class="mt-6 border-t border-zinc-100 pt-5">
                @if ($completed)
                    <div class="rounded-xl bg-green-50 p-4">
                        <p class="font-semibold text-green-800">
                            <icon name="check-circle" inline size="sm" />
                            Video telah ditandai selesai
                        </p>

                        <p class="mt-1 text-sm text-green-700">
                            Setelah semua video selesai, Quiz akan terbuka.
                        </p>
                    </div>
                @else
                    <p class="text-sm leading-6 text-zinc-600">
                        Setelah selesai menonton, tekan tombol berikut untuk mencatat penyelesaian pembelajaran video.
                    </p>

                    <form method="POST" action="{{ route('crew.videos.complete', $sopVideo) }}" class="mt-4">
                        @csrf

                        <button type="submit"
                            onclick="return confirm('Konfirmasi bahwa kamu telah menonton video SOP ini?')"
                            class="w-full rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875] sm:w-auto">
                            Saya Sudah Menonton Video
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            @if ($quizUnlocked)
                <a href="{{ route('crew.quizzes.index') }}"
                    class="rounded-xl bg-[#8F348E] px-4 py-3 text-sm font-semibold text-white">
                    Lanjutkan ke Quiz
                </a>
            @else
                <a href="{{ route('crew.videos.index') }}"
                    class="rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm font-semibold text-zinc-700">
                    Daftar Video
                </a>
            @endif

            <a href="{{ route('crew.sops.index') }}"
                class="rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                Daftar SOP
            </a>
        </div>
    </div>
</x-layouts.crew>
