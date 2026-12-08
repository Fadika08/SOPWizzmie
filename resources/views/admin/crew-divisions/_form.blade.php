@php
    $isActive = (bool) old('is_active', $division?->is_active ?? true);
@endphp

<div class="space-y-6">

    <div>
        <label for="code" class="mb-2 block text-sm font-semibold text-gray-700">
            Kode Divisi <span class="text-red-500">*</span>
        </label>

        <input id="code" type="text" name="code" value="{{ old('code', $division?->code) }}"
            placeholder="Contoh: PRODUCTION" maxlength="50" required
            class="w-full rounded-xl border-gray-300 uppercase text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">

        <p class="mt-2 text-xs text-gray-500">
            Gunakan huruf kapital, angka, garis bawah, atau tanda hubung.
        </p>

        @error('code')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
            Nama Divisi <span class="text-red-500">*</span>
        </label>

        <input id="name" type="text" name="name" value="{{ old('name', $division?->name) }}"
            placeholder="Contoh: Produksi" maxlength="100" required
            class="w-full rounded-xl border-gray-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">

        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="rounded-xl border border-gray-200 p-4">
        <input type="hidden" name="is_active" value="0">

        <label class="flex cursor-pointer items-start gap-3">
            <input type="checkbox" name="is_active" value="1" @checked($isActive)
                class="mt-1 rounded border-gray-300 text-[#8F348E] focus:ring-[#8F348E]">

            <span>
                <span class="block text-sm font-semibold text-gray-800">
                    Divisi aktif
                </span>
                <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                    Divisi aktif dapat dipilih sebagai target audience SOP.
                    Divisi nonaktif tidak tersedia untuk pilihan target baru.
                </span>
            </span>
        </label>

        @error('is_active')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>
