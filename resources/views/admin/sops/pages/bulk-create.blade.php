<x-layouts.admin
    title="Bulk Upload SOP"
    header="Bulk Upload SOP"
>

    <div class="max-w-5xl">

        {{-- HEADER --}}
        <div class="mb-6">

            <div
                class="
                    text-sm
                    font-semibold
                    text-[#8F348E]
                "
            >
                {{ $sop->title }}
            </div>


            <h1
                class="
                    text-2xl
                    font-bold
                    mt-1
                "
            >
                Bulk Upload Halaman SOP
            </h1>


            <p class="text-gray-500 mt-1">

                Section:
                <span class="font-medium">
                    {{ $section->title }}
                </span>

            </p>

        </div>



        <form
            method="POST"

            action="{{ route(
                'admin.sops.pages.bulk-store',
                [
                    $sop,
                    $section
                ]
            ) }}"

            enctype="multipart/form-data"
        >

            @csrf


            <div
                class="
                    bg-white
                    border
                    rounded-2xl
                    shadow-sm
                    p-7
                "
            >

                <div class="mb-7">

                    <h2
                        class="
                            text-lg
                            font-bold
                        "
                    >
                        Upload Banyak Halaman
                    </h2>

                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        "
                    >
                        Kamu dapat mengupload maksimal
                        50 halaman SOP sekaligus.
                    </p>

                </div>



                {{-- PAGE FILES --}}
                <div>

                    <label
                        class="
                            font-medium
                            text-gray-700
                        "
                    >
                        File Halaman SOP
                        <span class="text-red-500">
                            *
                        </span>
                    </label>


                    <div
                        class="
                            mt-3
                            border-2
                            border-dashed
                            border-gray-300
                            rounded-2xl
                            p-8

                            text-center

                            hover:border-[#8F348E]

                            transition
                        "
                    >

                        <input
                            type="file"

                            name="pages[]"

                            accept="
                                image/jpeg,
                                image/png,
                                image/webp
                            "

                            multiple

                            required

                            class="
                                block
                                w-full
                                text-sm
                            "
                        >


                        <p
                            class="
                                text-sm
                                text-gray-500
                                mt-4
                            "
                        >
                            Pilih page-01.jpg,
                            page-02.jpg,
                            page-03.jpg,
                            dan seterusnya.
                        </p>


                        <p
                            class="
                                text-xs
                                text-gray-400
                                mt-1
                            "
                        >
                            JPG, JPEG, PNG, WEBP.
                            Maksimal 10 MB per halaman.
                        </p>

                    </div>


                    @error('pages')

                        <p
                            class="
                                text-red-500
                                text-sm
                                mt-2
                            "
                        >
                            {{ $message }}
                        </p>

                    @enderror


                    @error('pages.*')

                        <p
                            class="
                                text-red-500
                                text-sm
                                mt-2
                            "
                        >
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                <div
                    class="
                        grid
                        md:grid-cols-2
                        gap-5
                        mt-7
                    "
                >

                    {{-- PREFIX --}}
                    <div>

                        <label class="font-medium">
                            Prefix Judul
                        </label>


                        <input
                            type="text"

                            name="title_prefix"

                            value="{{ old(
                                'title_prefix'
                            ) }}"

                            placeholder="
                                Contoh: BAR ICE Halaman
                            "

                            class="
                                form-input-sop
                                mt-2
                            "
                        >


                        <p
                            class="
                                text-xs
                                text-gray-500
                                mt-2
                            "
                        >
                            Opsional. Jika diisi,
                            judul otomatis menjadi
                            BAR ICE Halaman 1,
                            BAR ICE Halaman 2, dst.
                        </p>

                    </div>



                    {{-- READ TIME --}}
                    <div>

                        <label class="font-medium">
                            Minimum Waktu Baca
                        </label>


                        <div
                            class="
                                flex
                                gap-3
                                items-center
                                mt-2
                            "
                        >

                            <input
                                type="number"

                                name="minimum_read_seconds"

                                value="{{ old(
                                    'minimum_read_seconds',
                                    30
                                ) }}"

                                min="5"
                                max="3600"

                                class="
                                    form-input-sop
                                "

                                required
                            >


                            <span
                                class="
                                    text-sm
                                    text-gray-500
                                "
                            >
                                detik
                            </span>

                        </div>


                        <p
                            class="
                                text-xs
                                text-gray-500
                                mt-2
                            "
                        >
                            Nilai ini diterapkan ke
                            seluruh halaman yang diupload.
                        </p>

                    </div>

                </div>



                {{-- INFO --}}
                <div
                    class="
                        mt-7
                        bg-purple-50
                        border
                        border-purple-100
                        rounded-xl
                        p-5
                    "
                >

                    <div
                        class="
                            font-semibold
                            text-[#8F348E]
                        "
                    >
                        Penting
                    </div>

                    <p
                        class="
                            text-sm
                            text-gray-600
                            mt-1
                        "
                    >
                        Sebaiknya nama file sudah
                        berurutan seperti
                        page-01.jpg sampai
                        page-40.jpg.
                        Sistem akan mengurutkan
                        file menggunakan urutan
                        angka secara otomatis.
                    </p>

                </div>

            </div>



            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 mt-6">

                <a
                    href="{{ route(
                        'admin.sops.show',
                        $sop
                    ) }}"

                    class="
                        px-5
                        py-3
                        border
                        rounded-xl
                        bg-white
                        hover:bg-gray-50
                    "
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="btn-primary"
                >
                    Upload Halaman
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin>
