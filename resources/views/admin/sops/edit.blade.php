<x-layouts.admin
    title="Edit SOP"
    header="Edit SOP"
>

    @php
        /*
        |--------------------------------------------------------------------------
        | CURRENT AUDIENCE
        |--------------------------------------------------------------------------
        |
        | Mendukung jika audience_scope di-cast ke Enum ataupun masih string.
        |
        */

        $currentAudience = old(
            'audience_scope',
            $sop->audience_scope instanceof \BackedEnum
                ? $sop->audience_scope->value
                : $sop->audience_scope
        );


        /*
        |--------------------------------------------------------------------------
        | SELECTED CUSTOM AUDIENCES
        |--------------------------------------------------------------------------
        */

        $selectedAudiences = old(
            'audiences',
            $sop->audiences
                ->map(
                    fn ($audience) =>
                        $audience->store_concept_id
                        . ':'
                        . $audience->crew_division_id
                )
                ->toArray()
        );
    @endphp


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
                {{ $sop->code }}
            </div>

            <h1
                class="
                    text-2xl
                    font-bold
                    text-gray-800
                    mt-1
                "
            >
                Edit SOP
            </h1>

            <p class="text-gray-500 mt-1">
                Perbarui informasi dan target audience SOP.
            </p>

        </div>


        <form
            method="POST"
            action="{{ route(
                'admin.sops.update',
                $sop
            ) }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')


            {{-- ============================================================ --}}
            {{-- INFORMASI SOP --}}
            {{-- ============================================================ --}}

            <div
                class="
                    bg-white
                    border
                    rounded-2xl
                    shadow-sm
                    p-7
                "
            >

                <div class="mb-6">

                    <h2
                        class="
                            text-xl
                            font-bold
                            text-gray-800
                        "
                    >
                        Informasi SOP
                    </h2>

                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        "
                    >
                        Informasi dasar dari SOP.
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

                        <label class="font-medium">
                            SOP Code

                            <span class="text-red-500">
                                *
                            </span>
                        </label>

                        <input
                            type="text"
                            name="code"
                            value="{{ old(
                                'code',
                                $sop->code
                            ) }}"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('code')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- VERSION --}}
                    <div>

                        <label class="font-medium">
                            Version

                            <span class="text-red-500">
                                *
                            </span>
                        </label>

                        <input
                            type="text"
                            name="version"
                            value="{{ old(
                                'version',
                                $sop->version
                            ) }}"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('version')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- TITLE --}}
                    <div class="md:col-span-2">

                        <label class="font-medium">
                            Judul SOP

                            <span class="text-red-500">
                                *
                            </span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old(
                                'title',
                                $sop->title
                            ) }}"
                            class="form-input-sop mt-2"
                            required
                        >

                        @error('title')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="md:col-span-2">

                        <label class="font-medium">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-input-sop mt-2"
                        >{{ old(
                            'description',
                            $sop->description
                        ) }}</textarea>

                        @error('description')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- THUMBNAIL --}}
                    <div>

                        <label class="font-medium">
                            Thumbnail
                        </label>


                        @if($sop->thumbnail)

                            <div class="mt-3">

                                <img
                                    src="{{ asset(
                                        'storage/'
                                        . $sop->thumbnail
                                    ) }}"
                                    alt="{{ $sop->title }}"
                                    class="
                                        w-48
                                        h-28
                                        object-cover
                                        rounded-xl
                                        border
                                    "
                                >

                                <p
                                    class="
                                        text-xs
                                        text-gray-500
                                        mt-2
                                    "
                                >
                                    Thumbnail saat ini
                                </p>

                            </div>

                        @endif


                        <input
                            type="file"
                            name="thumbnail"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-input-sop mt-3"
                        >

                        <p
                            class="
                                text-xs
                                text-gray-500
                                mt-2
                            "
                        >
                            Kosongkan jika thumbnail
                            tidak ingin diganti.
                        </p>

                        @error('thumbnail')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- STATUS --}}
                    <div>

                        <label class="font-medium">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-input-sop mt-2"
                        >

                            <option
                                value="draft"
                                @selected(
                                    old(
                                        'status',
                                        $sop->status
                                    ) === 'draft'
                                )
                            >
                                Draft
                            </option>


                            <option
                                value="published"
                                @selected(
                                    old(
                                        'status',
                                        $sop->status
                                    ) === 'published'
                                )
                            >
                                Published
                            </option>

                        </select>


                        <p
                            class="
                                text-xs
                                text-gray-500
                                mt-2
                            "
                        >
                            SOP hanya dapat dipublish
                            jika sudah memiliki halaman.
                        </p>


                        @error('status')

                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                </div>

            </div>



            {{-- ============================================================ --}}
            {{-- TARGET AUDIENCE --}}
            {{-- ============================================================ --}}

            <div
                x-data="{
                    audience: @js($currentAudience)
                }"

                class="
                    bg-white
                    border
                    rounded-2xl
                    shadow-sm
                    p-7
                    mt-6
                "
            >

                <div class="mb-6">

                    <h2
                        class="
                            text-xl
                            font-bold
                            text-gray-800
                        "
                    >
                        Target Audience
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Tentukan siapa yang wajib
                        mempelajari SOP ini.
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

                    {{-- ==================================================== --}}
                    {{-- SEMUA CREW --}}
                    {{-- ==================================================== --}}

                    <label
                        class="
                            border-2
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

                        <div
                            class="
                                flex
                                items-start
                                gap-3
                            "
                        >

                            <input
                                type="radio"
                                name="audience_scope"
                                value="all"
                                x-model="audience"
                                class="mt-1"
                            >


                            <div>

                                <div
                                    class="
                                        font-semibold
                                        text-gray-800
                                    "
                                >
                                    Semua Crew
                                </div>

                                <div
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    "
                                >
                                    Seluruh crew Produksi
                                    dan Operasional di semua
                                    jenis outlet.
                                </div>

                            </div>

                        </div>

                    </label>



                    {{-- ==================================================== --}}
                    {{-- SEMUA PRODUKSI --}}
                    {{-- ==================================================== --}}

                    <label
                        class="
                            border-2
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

                        <div
                            class="
                                flex
                                items-start
                                gap-3
                            "
                        >

                            <input
                                type="radio"
                                name="audience_scope"
                                value="production"
                                x-model="audience"
                                class="mt-1"
                            >


                            <div>

                                <div
                                    class="
                                        font-semibold
                                        text-gray-800
                                    "
                                >
                                    Semua Produksi
                                </div>

                                <div
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    "
                                >
                                    Semua crew Produksi,
                                    baik Existing Store
                                    maupun New Modern Concept.
                                </div>

                            </div>

                        </div>

                    </label>



                    {{-- ==================================================== --}}
                    {{-- SEMUA OPERASIONAL --}}
                    {{-- ==================================================== --}}

                    <label
                        class="
                            border-2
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

                        <div
                            class="
                                flex
                                items-start
                                gap-3
                            "
                        >

                            <input
                                type="radio"
                                name="audience_scope"
                                value="operational"
                                x-model="audience"
                                class="mt-1"
                            >


                            <div>

                                <div
                                    class="
                                        font-semibold
                                        text-gray-800
                                    "
                                >
                                    Semua Operasional
                                </div>

                                <div
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    "
                                >
                                    Semua crew Operasional,
                                    baik Existing Store
                                    maupun New Modern Concept.
                                </div>

                            </div>

                        </div>

                    </label>



                    {{-- ==================================================== --}}
                    {{-- CUSTOM --}}
                    {{-- ==================================================== --}}

                    <label
                        class="
                            border-2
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

                        <div
                            class="
                                flex
                                items-start
                                gap-3
                            "
                        >

                            <input
                                type="radio"
                                name="audience_scope"
                                value="custom"
                                x-model="audience"
                                class="mt-1"
                            >


                            <div>

                                <div
                                    class="
                                        font-semibold
                                        text-gray-800
                                    "
                                >
                                    Custom
                                </div>

                                <div
                                    class="
                                        text-sm
                                        text-gray-500
                                        mt-1
                                    "
                                >
                                    Pilih Store Concept dan
                                    Division tertentu.
                                </div>

                            </div>

                        </div>

                    </label>

                </div>


                @error('audience_scope')

                    <p
                        class="
                            text-red-500
                            text-sm
                            mt-3
                        "
                    >
                        {{ $message }}
                    </p>

                @enderror



                {{-- ======================================================== --}}
                {{-- CUSTOM TARGET --}}
                {{-- ======================================================== --}}

                <div
                    x-show="audience === 'custom'"
                    x-transition
                    class="
                        mt-7
                        pt-6
                        border-t
                    "
                >

                    <div class="mb-5">

                        <h3
                            class="
                                font-semibold
                                text-gray-800
                            "
                        >
                            Pilih Target Khusus
                        </h3>

                        <p
                            class="
                                text-sm
                                text-gray-500
                                mt-1
                            "
                        >
                            Pilih satu atau beberapa
                            kombinasi target audience.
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

                        @foreach(
                            $concepts
                            as $concept
                        )

                            @foreach(
                                $divisions
                                as $division
                            )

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

                                        flex
                                        items-start
                                        gap-3

                                        cursor-pointer
                                        transition

                                        hover:bg-purple-50
                                        hover:border-[#8F348E]
                                    "
                                >

                                    <input
                                        type="checkbox"
                                        name="audiences[]"
                                        value="{{ $value }}"

                                        @checked(
                                            in_array(
                                                $value,
                                                $selectedAudiences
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

                        <p
                            class="
                                text-red-500
                                text-sm
                                mt-3
                            "
                        >
                            {{ $message }}
                        </p>

                    @enderror


                    @error('audiences.*')

                        <p
                            class="
                                text-red-500
                                text-sm
                                mt-3
                            "
                        >
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>



            {{-- ============================================================ --}}
            {{-- BUTTON --}}
            {{-- ============================================================ --}}

            <div
                class="
                    flex
                    flex-col-reverse
                    sm:flex-row
                    justify-end
                    gap-3
                    mt-6
                "
            >

                <a
                    href="{{ route(
                        'admin.sops.index'
                    ) }}"
                    class="
                        px-5
                        py-3
                        border
                        rounded-xl
                        bg-white

                        text-center
                        font-medium

                        hover:bg-gray-50
                    "
                >
                    Batal
                </a>


                <a
                    href="{{ route(
                        'admin.sops.show',
                        $sop
                    ) }}"
                    class="
                        px-5
                        py-3
                        border
                        border-[#8F348E]
                        rounded-xl

                        text-[#8F348E]
                        text-center
                        font-semibold

                        hover:bg-purple-50
                    "
                >
                    Manage Content
                </a>


                <button
                    type="submit"
                    class="btn-primary"
                >
                    Update SOP
                </button>

            </div>

        </form>

    </div>

</x-layouts.admin>
