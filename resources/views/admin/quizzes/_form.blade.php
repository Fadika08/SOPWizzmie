<div class="space-y-5">

    <div>
        <label class="mb-2 block text-sm font-semibold text-zinc-700">
            SOP
        </label>

        <select name="sop_id" required
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">
            <option value="">Pilih SOP</option>

            @foreach ($sops as $sop)
                <option value="{{ $sop->id }}" @selected((string) old('sop_id', $quiz?->sop_id) === (string) $sop->id)>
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
            Nama Quiz
        </label>

        <input type="text" name="title" required value="{{ old('title', $quiz?->title) }}"
            placeholder="Contoh: Quiz SOP Produksi Mie"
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
            class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">{{ old('description', $quiz?->description) }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-semibold text-zinc-700">
                Nilai Kelulusan
            </label>

            <input type="number" name="passing_score" required min="1" max="100"
                value="{{ old('passing_score', $quiz?->passing_score ?? 70) }}"
                class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">

            @error('passing_score')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-zinc-700">
                Batas Waktu (menit)
            </label>

            <input type="number" name="time_limit_minutes" min="1" max="180"
                value="{{ old('time_limit_minutes', $quiz?->time_limit_minutes) }}"
                placeholder="Kosongkan jika tanpa batas waktu"
                class="w-full rounded-xl border-zinc-300 focus:border-[#8F348E] focus:ring-[#8F348E]">

            @error('time_limit_minutes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <input type="hidden" name="is_active" value="0">

        <label class="inline-flex items-center gap-3">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $quiz?->is_active ?? true))
                class="rounded border-zinc-300 text-[#8F348E] focus:ring-[#8F348E]">

            <span class="text-sm font-medium text-zinc-700">
                Quiz aktif
            </span>
        </label>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
            Periksa kembali data yang belum valid.
        </div>
    @endif

</div>
