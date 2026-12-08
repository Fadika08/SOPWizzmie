<x-layouts.admin title="Tambah Halaman SOP" header="Tambah Halaman SOP">

    <div class="
            max-w-5xl
            mx-auto
        " x-data="{
            pageType: '{{ old('page_type', 'image') }}',
            imagePreview: null,
        
            previewImage(event) {
        
                const file =
                    event.target.files[0];
        
                if (!file) {
                    this.imagePreview = null;
                    return;
                }
        
                this.imagePreview =
                    URL.createObjectURL(file);
            }
        }">

        {{-- ============================================================ --}}
        {{-- HEADER --}}
        {{-- ============================================================ --}}

        <div class="
                mb-6
            ">

            <a href="{{ route('admin.sops.show', $sop) }}"
                class="
                    inline-flex
                    items-center
                    gap-2

                    text-sm
                    font-semibold
                    text-[#8F348E]

                    hover:underline

                    mb-3
                ">
                ← Kembali ke Manage SOP
            </a>


            <div
                class="
                    text-sm
                    font-semibold
                    text-[#DF3C95]
                ">
                {{ $sop->code }}
            </div>


            <h1
                class="
                    text-2xl
                    font-bold
                    text-gray-800

                    mt-1
                ">
                Tambah Halaman SOP
            </h1>


            <p class="
                    text-gray-500
                    mt-1
                ">
                Section:
                <span
                    class="
                        font-semibold
                        text-gray-700
                    ">
                    {{ $section->title }}
                </span>
            </p>

        </div>



        {{-- ============================================================ --}}
        {{-- ERROR --}}
        {{-- ============================================================ --}}

        @if ($errors->any())

            <div
                class="
                    mb-6

                    rounded-xl

                    bg-red-50
                    border
                    border-red-200

                    p-5
                ">

                <div
                    class="
                        font-semibold
                        text-red-700
                    ">
                    Data belum dapat disimpan:
                </div>


                <ul
                    class="
                        list-disc
                        pl-5
                        mt-2

                        text-sm
                        text-red-600

                        space-y-1
                    ">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>

        @endif



        {{-- ============================================================ --}}
        {{-- FORM --}}
        {{-- ============================================================ --}}

        <form method="POST" action="{{ route('admin.sops.pages.store', [$sop, $section]) }}"
            enctype="multipart/form-data">

            @csrf



            {{-- ======================================================== --}}
            {{-- INFORMASI PAGE --}}
            {{-- ======================================================== --}}

            <div
                class="
                    bg-white

                    border
                    rounded-2xl
                    shadow-sm

                    p-6
                    lg:p-7
                ">

                <div class="
                        mb-6
                    ">

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        ">
                        Informasi Halaman
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        ">
                        Tentukan judul dan jenis konten halaman.
                    </p>

                </div>



                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2

                        gap-5
                    ">

                    {{-- TITLE --}}
                    <div class="
                            md:col-span-2
                        ">

                        <label
                            class="
                                block
                                text-sm
                                font-semibold
                                text-gray-700
                            ">
                            Judul Halaman

                            <span
                                class="
                                    text-red-500
                                ">
                                *
                            </span>
                        </label>


                        <input type="text" name="title" value="{{ old('title') }}"
                            placeholder="Contoh: Persiapan BAR ICE" required
                            class="
                                form-input-sop
                                mt-2
                            ">


                        @error('title')
                            <p
                                class="
                                    text-sm
                                    text-red-500
                                    mt-1
                                ">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>



                    {{-- MINIMUM READ --}}
                    <div>

                        <label
                            class="
                                block
                                text-sm
                                font-semibold
                                text-gray-700
                            ">
                            Minimum Waktu Baca

                            <span
                                class="
                                    text-red-500
                                ">
                                *
                            </span>
                        </label>


                        <div
                            class="
                                flex
                                items-center
                                gap-3

                                mt-2
                            ">

                            <input type="number" name="minimum_read_seconds"
                                value="{{ old('minimum_read_seconds', 0) }}" min="5" max="3600" required
                                class="
                                    form-input-sop
                                ">


                            <span
                                class="
                                    text-sm
                                    text-gray-500
                                ">
                                detik
                            </span>

                        </div>


                        <p
                            class="
                                text-xs
                                text-gray-400
                                mt-2
                            ">
                            Crew nantinya harus berada di halaman
                            minimal selama waktu ini.
                        </p>


                        @error('minimum_read_seconds')
                            <p
                                class="
                                    text-sm
                                    text-red-500
                                    mt-1
                                ">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

            </div>



            {{-- ======================================================== --}}
            {{-- PAGE TYPE --}}
            {{-- ======================================================== --}}

            <div
                class="
                    bg-white

                    border
                    rounded-2xl
                    shadow-sm

                    p-6
                    lg:p-7

                    mt-6
                ">

                <div class="
                        mb-5
                    ">

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        ">
                        Jenis Halaman
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        ">
                        Pilih format halaman yang akan ditampilkan
                        kepada Crew.
                    </p>

                </div>



                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2

                        gap-4
                    ">

                    {{-- IMAGE --}}
                    <label
                        class="
                            cursor-pointer

                            border-2
                            rounded-2xl

                            p-5

                            transition
                        "
                        :class="pageType === 'image'
                            ?
                            'border-[#8F348E] bg-purple-50' :
                            'border-gray-200 hover:border-purple-200'">

                        <div
                            class="
                                flex
                                items-start
                                gap-4
                            ">

                            <input type="radio" name="page_type" value="image" x-model="pageType"
                                class="
                                    mt-1
                                ">


                            <div>

                                <div
                                    class="
                                        font-bold
                                        text-gray-800
                                    ">
                                    Gambar / Dokumen A4
                                </div>


                                <p
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    ">
                                    Gunakan gambar JPG, PNG atau WEBP
                                    sebagai satu halaman SOP.
                                </p>

                            </div>

                        </div>

                    </label>



                    {{-- RICH TEXT --}}
                    <label
                        class="
                            cursor-pointer

                            border-2
                            rounded-2xl

                            p-5

                            transition
                        "
                        :class="pageType === 'rich_text'
                            ?
                            'border-[#DF3C95] bg-pink-50' :
                            'border-gray-200 hover:border-pink-200'">

                        <div
                            class="
                                flex
                                items-start
                                gap-4
                            ">

                            <input type="radio" name="page_type" value="rich_text" x-model="pageType"
                                class="
                                    mt-1
                                ">


                            <div>

                                <div
                                    class="
                                        font-bold
                                        text-gray-800
                                    ">
                                    Text / Artikel
                                </div>


                                <p
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    ">
                                    Gunakan teks jika halaman SOP
                                    tidak berupa dokumen gambar.
                                </p>

                            </div>

                        </div>

                    </label>

                </div>


                @error('page_type')
                    <p
                        class="
                            text-sm
                            text-red-500
                            mt-3
                        ">
                        {{ $message }}
                    </p>
                @enderror

            </div>



            {{-- ======================================================== --}}
            {{-- IMAGE PAGE --}}
            {{-- ======================================================== --}}

            <div x-show="
                    pageType === 'image'
                " x-transition
                class="
                    bg-white

                    border
                    rounded-2xl
                    shadow-sm

                    p-6
                    lg:p-7

                    mt-6
                ">

                <div class="
                        mb-5
                    ">

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        ">
                        Upload Halaman SOP
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        ">
                        Satu gambar akan menjadi satu halaman
                        SOP untuk Crew.
                    </p>

                </div>



                <label
                    class="
                        block

                        border-2
                        border-dashed
                        border-gray-300

                        rounded-2xl

                        p-7

                        text-center

                        cursor-pointer

                        hover:border-[#8F348E]
                        hover:bg-purple-50/50

                        transition
                    ">

                    <input type="file" name="page_image"
                        accept="
                            image/jpeg,
                            image/png,
                            image/webp
                        "
                        @change="
                            previewImage($event)
                        "
                        class="
                            block
                            w-full

                            text-sm
                            text-gray-600
                        ">


                    <div
                        class="
                            mt-4

                            text-sm
                            text-gray-500
                        ">
                        JPG, JPEG, PNG atau WEBP.
                    </div>


                    <div
                        class="
                            text-xs
                            text-gray-400
                            mt-1
                        ">
                        Maksimal 10 MB.
                    </div>

                </label>



                {{-- IMAGE PREVIEW --}}
                <div x-show="
                        imagePreview
                    "
                    class="
                        mt-6
                    ">

                    <div
                        class="
                            text-sm
                            font-semibold
                            text-gray-700

                            mb-3
                        ">
                        Preview
                    </div>


                    <div
                        class="
                            max-w-md

                            bg-gray-100

                            rounded-xl
                            overflow-hidden

                            border
                        ">

                        <img :src="imagePreview"
                            class="
                                block
                                w-full
                                h-auto
                            ">

                    </div>

                </div>


                @error('page_image')
                    <p
                        class="
                            text-sm
                            text-red-500
                            mt-2
                        ">
                        {{ $message }}
                    </p>
                @enderror

            </div>



            {{-- ======================================================== --}}
            {{-- RICH TEXT --}}
            {{-- ======================================================== --}}

            <div x-show="
                    pageType === 'rich_text'
                " x-transition
                class="
                    bg-white

                    border
                    rounded-2xl
                    shadow-sm

                    p-6
                    lg:p-7

                    mt-6
                ">

                <div class="
                        mb-5
                    ">

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        ">
                        Konten Halaman
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        ">
                        Isi materi SOP dalam bentuk teks.
                    </p>

                </div>



                <textarea name="content" rows="15" placeholder="
Tuliskan konten SOP di sini...
                    "
                    class="
                        form-input-sop
                        min-h-[350px]
                    ">{{ old('content') }}</textarea>


                @error('content')
                    <p
                        class="
                            text-sm
                            text-red-500
                            mt-2
                        ">
                        {{ $message }}
                    </p>
                @enderror

            </div>



            {{-- ======================================================== --}}
            {{-- ADDITIONAL IMAGES --}}
            {{-- ======================================================== --}}

            <div
                class="
                    bg-white

                    border
                    rounded-2xl
                    shadow-sm

                    p-6
                    lg:p-7

                    mt-6
                ">

                <div class="
                        mb-5
                    ">

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        ">
                        Gambar Tambahan
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        ">
                        Opsional. Tambahkan beberapa gambar
                        pendukung pada halaman ini.
                    </p>

                </div>



                <input type="file" name="images[]" multiple
                    accept="
                        image/jpeg,
                        image/png,
                        image/webp
                    "
                    class="
                        form-input-sop
                    ">


                <div
                    class="
                        text-xs
                        text-gray-400
                        mt-2
                    ">
                    Maksimal 10 gambar tambahan.
                    Maksimal 4 MB per gambar.
                </div>


                @error('images')
                    <p
                        class="
                            text-sm
                            text-red-500
                            mt-2
                        ">
                        {{ $message }}
                    </p>
                @enderror


                @error('images.*')
                    <p
                        class="
                            text-sm
                            text-red-500
                            mt-2
                        ">
                        {{ $message }}
                    </p>
                @enderror

            </div>



            {{-- ======================================================== --}}
            {{-- INFORMATION --}}
            {{-- ======================================================== --}}

            <div
                class="
                    mt-6

                    rounded-2xl

                    bg-purple-50
                    border
                    border-purple-100

                    p-5
                ">

                <div
                    class="
                        font-semibold
                        text-[#8F348E]
                    ">
                    Catatan
                </div>


                <p
                    class="
                        text-sm
                        text-gray-600

                        mt-1
                        leading-relaxed
                    ">
                    Jika dokumen SOP terdiri dari banyak
                    halaman gambar, gunakan fitur
                    <strong>Upload Banyak Page</strong>
                    dari halaman Manage SOP agar tidak
                    perlu membuat halaman satu per satu.
                </p>

            </div>



            {{-- ======================================================== --}}
            {{-- BUTTON --}}
            {{-- ======================================================== --}}

            <div
                class="
                    flex
                    flex-col-reverse
                    sm:flex-row

                    sm:items-center
                    sm:justify-end

                    gap-3

                    mt-6
                ">

                <a href="{{ route('admin.sops.show', $sop) }}"
                    class="
                        px-5
                        py-3

                        rounded-xl

                        bg-white
                        border

                        text-center
                        text-sm
                        font-semibold
                        text-gray-600

                        hover:bg-gray-50
                    ">
                    Batal
                </a>


                <button type="submit"
                    class="
                        btn-primary

                        px-6
                        py-3
                    ">
                    Simpan Halaman
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin>
