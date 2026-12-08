<div x-data="{
    source: @js(old('video_source', $sopVideo?->video_source ?? 'upload')),
    hasExistingUpload: @js((bool) ($sopVideo?->video_source === 'upload' && $sopVideo?->video_path))
}" class="space-y-5">
    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            SOP
        </label>

        <select name="sop_id" required
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">
            <option value="">Pilih SOP</option>

            @foreach ($sops as $sop)
                <option value="{{ $sop->id }}" @selected((string) old('sop_id', $sopVideo?->sop_id) === (string) $sop->id)>
                    {{ $sop->title }}
                </option>
            @endforeach
        </select>

        @error('sop_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Judul Video
        </label>

        <input type="text" name="title" required maxlength="255" value="{{ old('title', $sopVideo?->title) }}"
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">

        @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Deskripsi
        </label>

        <textarea name="description" rows="3"
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">{{ old('description', $sopVideo?->description) }}</textarea>
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Sumber Video
        </label>

        <select name="video_source" x-model="source" required
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">
            <option value="upload">Upload Video</option>
            <option value="google_drive">Google Drive</option>
            <option value="onedrive">OneDrive</option>
        </select>

        @error('video_source')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div x-show="source === 'upload'" x-cloak>
        @if ($sopVideo?->video_source === 'upload' && $sopVideo?->video_path)
            <label class="mb-2 block text-sm font-semibold text-zinc-700">
                Video Saat Ini
            </label>

            <video controls preload="metadata" class="mb-4 w-full max-w-2xl rounded-xl bg-black">
                <source src="{{ route('admin.sop-videos.stream', $sopVideo) }}" type="{{ $sopVideo->mime_type }}">
            </video>
        @endif

        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Pilih File Video
        </label>

        <input type="file" name="video" accept=".mp4,.mov,.webm,video/mp4,video/quicktime,video/webm"
            x-bind:required="source === 'upload' && !hasExistingUpload"
            class="w-full rounded-xl border border-zinc-300 p-3 text-sm">

        <p class="mt-2 text-xs text-zinc-500">
            Format MP4, MOV, atau WebM. Maksimal 500 MB.
            Kosongkan saat edit jika tidak ingin mengganti file yang ada.
        </p>

        @error('video')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div x-show="source === 'google_drive' || source === 'onedrive'" x-cloak>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            Link Video
        </label>

        <input type="url" name="video_url" value="{{ old('video_url', $sopVideo?->video_url) }}"
            x-bind:required="source !== 'upload'" placeholder="https://..."
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">

        <p x-show="source === 'google_drive'" class="mt-2 text-xs text-zinc-500">
            Masukkan tautan file video Google Drive, misalnya drive.google.com/file/d/ID_FILE/view.
        </p>

        <p x-show="source === 'onedrive'" class="mt-2 text-xs text-zinc-500">
            Untuk SharePoint perusahaan, gunakan tautan video dengan izin Anyone with the link dan Can view.
            Untuk OneDrive personal, gunakan alamat pada atribut src dari menu Embed (onedrive.live.com/embed).
        </p>

        @if ($sopVideo?->video_source === 'onedrive' && $sopVideo->crew_embed_url === null && $sopVideo->crew_share_point_url === null)
            <p x-show="source === 'onedrive'" class="mt-2 text-sm text-amber-800">
                Tautan yang tersimpan belum bisa diputar di APK Crew.
            </p>
        @endif

        @error('video_url')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">

        <label class="inline-flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $sopVideo?->is_active ?? true))
                class="rounded border-zinc-300 text-[#8F348E] focus:ring-[#8F348E]">

            <span class="text-sm font-medium text-zinc-700">
                Video aktif
            </span>
        </label>
    </div>
</div>
