<x-layouts.admin
    title="Tambah SOP"
    header="Tambah SOP"
>

    <div class="max-w-5xl">

        {{-- HEADER --}}
        <div class="mb-6">

            <h1 class="text-2xl font-bold text-gray-800">
                Tambah SOP
            </h1>

            <p class="text-gray-500 mt-1">
                Buat SOP baru dan tentukan target crew
                yang wajib mempelajarinya.
            </p>

        </div>


        <form
            method="POST"
            action="{{ route('admin.sops.store') }}"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- ============================== --}}
            {{-- INFORMASI SOP --}}
            {{-- ============================== --}}

            <div
                class="
                    bg-white
                    rounded-2xl
                    border
                    shadow-sm
                    p-7
                "
            >

                <div class="mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        Informasi SOP
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan informasi dasar SOP.
                    </p>

                </div>


                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2
                        gap-5
                    "
                >

                    {{-- CODE --}}
                    <div>

                        <label class="font-medium text-gray-700">
                            SOP Code
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="code"
                            value="{{ old('code') }}"
                            placeholder="Contoh: SOP-BAR-ICE-001"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('code')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- VERSION --}}
                    <div>

                        <label class="font-medium text-gray-700">
                            Version
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="version"
                            value="{{ old('version', '1.0') }}"
                            placeholder="1.0"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('version')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- TITLE --}}
                    <div class="md:col-span-2">

                        <label class="font-medium text-gray-700">
                            Judul SOP
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Contoh: BAR ICE"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('title')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="md:col-span-2">

                        <label class="font-medium text-gray-700">
                            Deskripsi SOP
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            placeholder="Masukkan deskripsi singkat SOP..."
                            class="form-input-sop mt-2"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- THUMBNAIL --}}
                    <div>

                        <label class="font-medium text-gray-700">
                            Thumbnail
                        </label>

                        <input
                            type="file"
                            name="thumbnail"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-input-sop mt-2"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            JPG, PNG atau WEBP. Maksimal 2 MB.
                        </p>

                        @error('thumbnail')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- STATUS --}}
                    <div>

                        <label class="font-medium text-gray-700">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-input-sop mt-2"
                        >

                            <option
                                value="draft"
                                @selected(
                                    old('status', 'draft') === 'draft'
                                )
                            >
                                Draft
                            </option>

                            <option
                                value="published"
                                @selected(
                                    old('status') === 'published'
                                )
                            >
                                Published
                            </option>

                        </select>

                        <p class="text-xs text-gray-500 mt-2">
                            Sebaiknya gunakan Draft sampai
                            seluruh halaman SOP selesai.
                        </p>

                    </div>

                </div>

            </div>



            {{-- ============================== --}}
            {{-- TARGET AUDIENCE --}}
            {{-- ============================== --}}

            <div
                x-data="{
                    audience:
                    '{{ old('audience_scope', 'all') }}'
                }"

                class="
                    bg-white
                    rounded-2xl
                    border
                    shadow-sm
                    p-7
                    mt-6
                "
            >

                <div class="mb-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        Target Audience
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Tentukan siapa yang wajib membaca SOP ini.
                    </p>

                </div>


                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2
                        gap-4
                    "
                >

                    {{-- ALL --}}
                    <label
                        class="
                            border
                            rounded-xl
                            p-5
                            cursor-pointer
                            transition
                        "

                        :class="
                            audience === 'all'
                                ? 'border-[#8F348E] bg-purple-50'
                                : 'border-gray-200 hover:border-[#8F348E]'
                        "
                    >

                        <div class="flex items-start gap-3">

                            <input
                                type="radio"
                                name="audience_scope"
                                value="all"
                                x-model="audience"
                                class="mt-1"
                            >

                            <div>

                                <div class="font-semibold text-gray-800">
                                    Semua Crew
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    SOP berlaku untuk seluruh crew,
                                    semua jenis outlet dan semua divisi.
                                </p>

                            </div>

                        </div>

                    </label>


                    {{-- PRODUCTION --}}
                    <label
                        class="
                            border
                            rounded-xl
                            p-5
                            cursor-pointer
                            transition
                        "

                        :class="
                            audience === 'production'
                                ? 'border-[#8F348E] bg-purple-50'
                                : 'border-gray-200 hover:border-[#8F348E]'
                        "
                    >

                        <div class="flex items-start gap-3">

                            <input
                                type="radio"
                                name="audience_scope"
                                value="production"
                                x-model="audience"
                                class="mt-1"
                            >

                            <div>

                                <div class="font-semibold text-gray-800">
                                    Semua Produksi
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    Berlaku untuk semua crew Produksi
                                    di seluruh outlet.
                                </p>

                            </div>

                        </div>

                    </label>


                    {{-- OPERATIONAL --}}
                    <label
                        class="
                            border
                            rounded-xl
                            p-5
                            cursor-pointer
                            transition
                        "

                        :class="
                            audience === 'operational'
                                ? 'border-[#DF3C95] bg-pink-50'
                                : 'border-gray-200 hover:border-[#DF3C95]'
                        "
                    >

                        <div class="flex items-start gap-3">

                            <input
                                type="radio"
                                name="audience_scope"
                                value="operational"
                                x-model="audience"
                                class="mt-1"
                            >

                            <div>

                                <div class="font-semibold text-gray-800">
                                    Semua Operasional
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    Berlaku untuk semua crew Operasional
                                    di seluruh outlet.
                                </p>

                            </div>

                        </div>

                    </label>


                    {{-- CUSTOM --}}
                    <label
                        class="
                            border
                            rounded-xl
                            p-5
                            cursor-pointer
                            transition
                        "

                        :class="
                            audience === 'custom'
                                ? 'border-[#FAAC3F] bg-orange-50'
                                : 'border-gray-200 hover:border-[#FAAC3F]'
                        "
                    >

                        <div class="flex items-start gap-3">

                            <input
                                type="radio"
                                name="audience_scope"
                                value="custom"
                                x-model="audience"
                                class="mt-1"
                            >

                            <div>

                                <div class="font-semibold text-gray-800">
                                    Custom
                                </div>

                                <p class="text-sm text-gray-500 mt-1">
                                    Tentukan kombinasi Store Concept
                                    dan Division tertentu.
                                </p>

                            </div>

                        </div>

                    </label>

                </div>


                @error('audience_scope')

                    <p class="text-red-500 text-sm mt-3">
                        {{ $message }}
                    </p>

                @enderror



                {{-- CUSTOM AUDIENCE --}}
                <div
                    x-show="audience === 'custom'"
                    x-transition
                    class="
                        mt-7
                        pt-6
                        border-t
                    "
                >

                    <h3 class="font-semibold text-gray-800">
                        Target Khusus
                    </h3>

                    <p class="text-sm text-gray-500 mt-1 mb-5">
                        Pilih satu atau beberapa kombinasi target.
                    </p>


                    <div
                        class="
                            grid
                            grid-cols-1
                            md:grid-cols-2
                            gap-4
                        "
                    >

                        @foreach($concepts as $concept)

                            @foreach($divisions as $division)

                                @php

                                    $value =
                                        $concept->id
                                        . ':'
                                        . $division->id;

                                @endphp


                                <label
                                    class="
                                        border
                                        rounded-xl
                                        p-4
                                        cursor-pointer

                                        flex
                                        items-start
                                        gap-3

                                        hover:bg-purple-50
                                        hover:border-[#8F348E]
                                        transition
                                    "
                                >

                                    <input
                                        type="checkbox"
                                        name="audiences[]"
                                        value="{{ $value }}"

                                        @checked(
                                            in_array(
                                                $value,
                                                old(
                                                    'audiences',
                                                    []
                                                )
                                            )
                                        )

                                        class="mt-1"
                                    >


                                    <div>

                                        <div
                                            class="
                                                font-semibold
                                                text-gray-800
                                            "
                                        >
                                            {{ $concept->name }}
                                        </div>

                                        <div
                                            class="
                                                text-sm
                                                text-gray-500
                                                mt-1
                                            "
                                        >
                                            {{ $division->name }}
                                        </div>

                                    </div>

                                </label>

                            @endforeach

                        @endforeach

                    </div>


                    @error('audiences')

                        <p class="text-red-500 text-sm mt-3">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>



            {{-- ============================== --}}
            {{-- BUTTON --}}
            {{-- ============================== --}}

            <div
                class="
                    flex
                    justify-end
                    gap-3
                    mt-6
                "
            >

                <a
                    href="{{ route('admin.sops.index') }}"

                    class="
                        px-5
                        py-3
                        border
                        rounded-xl

                        bg-white
                        hover:bg-gray-50

                        font-medium
                    "
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan SOP
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin>
