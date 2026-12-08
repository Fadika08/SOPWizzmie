<x-layouts.admin title="Edit Halaman SOP" header="Edit Halaman SOP">
    <div class="max-w-5xl mx-auto space-y-6" x-data="{
        pageType: @js(old('page_type', $page->page_type)),
        imagePreview: null,
        previewImage(event) {
            const file = event.target.files[0];
            this.imagePreview = file ? URL.createObjectURL(file) : null;
        }
    }">
        {{-- Header --}}
        <div>
            <a href="{{ route('admin.sops.show', $sop) }}"
                class="inline-flex items-center gap-2 mb-3 text-sm font-semibold text-[#8F348E] hover:underline">
                ← Kembali ke Manage SOP
            </a>

            <div class="text-sm font-semibold text-[#DF3C95]">
                {{ $sop->code ?? 'SOP' }}
            </div>

            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Edit Halaman SOP
            </h1>

            <p class="mt-1 text-gray-500">
                Section:
                <span class="font-semibold text-gray-700">{{ $section->title }}</span>
            </p>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="p-5 border border-red-200 rounded-xl bg-red-50">
                <div class="font-semibold text-red-700">Data belum dapat disimpan:</div>
                <ul class="mt-2 space-y-1 pl-5 text-sm text-red-600 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.sops.pages.update', [$sop, $section, $page]) }}"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Page details --}}
            <section class="p-6 bg-white border rounded-2xl shadow-sm lg:p-7">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-gray-800">Informasi Halaman</h2>
                    <p class="mt-1 text-sm text-gray-500">Ubah judul, jenis konten, dan waktu minimum membaca halaman.
                    </p>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="title" class="block mb-2 text-sm font-semibold text-gray-700">Judul halaman <span
                                class="text-red-500">*</span></label>
                        <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}"
                            required maxlength="255"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#8F348E] focus:ring-[#8F348E]">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="page_type" class="block mb-2 text-sm font-semibold text-gray-700">Jenis halaman
                                <span class="text-red-500">*</span></label>
                            <select id="page_type" name="page_type" x-model="pageType" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#8F348E] focus:ring-[#8F348E]">
                                <option value="image">Gambar halaman</option>
                                <option value="rich_text">Teks / konten</option>
                            </select>
                            @error('page_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="minimum_read_seconds"
                                class="block mb-2 text-sm font-semibold text-gray-700">Minimum waktu membaca (detik)
                                <span class="text-red-500">*</span></label>
                            <input id="minimum_read_seconds" type="number" name="minimum_read_seconds" min="10"
                                max="3600" step="1" required
                                value="{{ old('minimum_read_seconds', $page->minimum_read_seconds ?? 10) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#8F348E] focus:ring-[#8F348E]">
                            <p class="mt-1 text-xs text-gray-500">Masukkan minimal 10 detik. Contoh: 10.</p>
                            @error('minimum_read_seconds')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Main image --}}
                    <div x-show="pageType === 'image'" x-cloak>
                        <label for="page_image" class="block mb-2 text-sm font-semibold text-gray-700">Gambar utama
                            halaman</label>
                        <input id="page_image" type="file" name="page_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            @change="previewImage($event)"
                            class="block w-full text-sm text-gray-700 file:mr-4 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-[#8F348E] file:text-white hover:file:opacity-90">
                        <p class="mt-1 text-xs text-gray-500">Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                            Kosongkan jika tetap menggunakan gambar saat ini.</p>
                        @error('page_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="mt-4" x-show="imagePreview" x-cloak>
                            <p class="mb-2 text-sm font-medium text-gray-700">Pratinjau gambar baru</p>
                            <img :src="imagePreview" alt="Pratinjau gambar baru"
                                class="max-h-96 rounded-xl border object-contain">
                        </div>

                        @if ($page->page_image)
                            <div class="mt-4" x-show="!imagePreview">
                                <p class="mb-2 text-sm font-medium text-gray-700">Gambar saat ini</p>
                                <img src="{{ asset('storage/' . $page->page_image) }}" alt="Gambar halaman saat ini"
                                    class="max-h-96 rounded-xl border object-contain">
                            </div>
                        @endif
                    </div>

                    {{-- Rich text --}}
                    <div x-show="pageType === 'rich_text'" x-cloak>
                        <label for="content" class="block mb-2 text-sm font-semibold text-gray-700">Konten halaman
                            <span class="text-red-500">*</span></label>
                        <textarea id="content" name="content" rows="10" x-bind:required="pageType === 'rich_text'"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:border-[#8F348E] focus:ring-[#8F348E]"
                            placeholder="Tulis konten SOP di sini...">{{ old('content', $page->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Additional images --}}
            <section class="p-6 bg-white border rounded-2xl shadow-sm lg:p-7">
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-gray-800">Gambar Tambahan</h2>
                    <p class="mt-1 text-sm text-gray-500">Gambar yang sudah ada tetap disimpan. File baru akan
                        ditambahkan ke halaman ini.</p>
                </div>

                @if ($page->images->isNotEmpty())
                    <div class="grid grid-cols-2 gap-4 mb-5 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($page->images as $image)
                            <div class="p-3 border rounded-xl">
                                <img src="{{ asset('storage/' . $image->path) }}"
                                    alt="Gambar tambahan {{ $loop->iteration }}"
                                    class="object-contain w-full h-36 rounded-lg">
                                <p class="mt-2 text-xs text-gray-500">Gambar {{ $loop->iteration }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mb-5 text-sm text-gray-500">Belum ada gambar tambahan.</p>
                @endif

                <label for="images" class="block mb-2 text-sm font-semibold text-gray-700">Tambah gambar
                    baru</label>
                <input id="images" type="file" name="images[]" multiple
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                <p class="mt-1 text-xs text-gray-500">Maksimal 10 gambar tambahan per pengiriman. Format JPG, JPEG,
                    PNG, atau WEBP; maksimal 4 MB per gambar.</p>
                @error('images')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </section>

            {{-- Status --}}
            <section class="p-6 bg-white border rounded-2xl shadow-sm">
                <label class="inline-flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))
                        class="w-5 h-5 mt-0.5 rounded border-gray-300 text-[#8F348E] focus:ring-[#8F348E]">
                    <span>
                        <span class="block font-semibold text-gray-800">Aktifkan halaman SOP</span>
                        <span class="block mt-1 text-sm text-gray-500">Jika dinonaktifkan, halaman tidak akan
                            ditampilkan sebagai halaman aktif kepada Crew.</span>
                    </span>
                </label>
            </section>

            {{-- Actions --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.sops.show', $sop) }}"
                    class="inline-flex items-center justify-center px-5 py-3 font-semibold text-gray-700 bg-white border rounded-xl hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center px-5 py-3 font-semibold text-white bg-[#8F348E] rounded-xl hover:opacity-90">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
