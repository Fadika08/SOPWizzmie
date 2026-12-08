<x-layouts.admin title="Preview Video SOP">
    <div class="mx-auto max-w-5xl space-y-6">

        <div>
            <a href="{{ route('admin.sop-videos.index') }}" class="text-sm font-medium text-[#8F348E]">
                ← Kembali ke Video Management
            </a>

            <h1 class="mt-3 text-2xl font-bold text-zinc-800">
                {{ $sopVideo->title }}
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                SOP: {{ $sopVideo->sop?->title }}
            </p>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-5">
            @if ($sopVideo->video_source === 'upload')
                <video controls class="w-full rounded-xl bg-black">
                    <source src="{{ route('admin.sop-videos.stream', $sopVideo) }}" type="{{ $sopVideo->mime_type }}">
                    Browser tidak mendukung pemutaran video.
                </video>
            @elseif ($sopVideo->embed_url)
                <div class="aspect-video overflow-hidden rounded-xl bg-black">
                    <iframe src="{{ $sopVideo->embed_url }}" class="h-full w-full"
                        allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin" title="{{ $sopVideo->title }}">
                    </iframe>
                </div>
            @else
                <div class="rounded-xl bg-zinc-50 p-6 text-center">
                    <p class="text-sm text-zinc-600">
                        Link ini tidak dapat ditampilkan langsung di halaman.
                        Buka video melalui penyedia aslinya.
                    </p>

                    <a href="{{ $sopVideo->video_url }}" target="_blank" rel="noopener noreferrer"
                        class="mt-4 inline-flex rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white">
                        Buka Video Eksternal
                    </a>
                </div>
            @endif

            @if ($sopVideo->description)
                <p class="mt-5 text-sm leading-6 text-zinc-600">
                    {{ $sopVideo->description }}
                </p>
            @endif
        </div>
    </div>
</x-layouts.admin>
