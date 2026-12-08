<x-layouts.crew
    :title="$sop->title"
>

    {{-- ============================================================ --}}
    {{-- BACK --}}
    {{-- ============================================================ --}}

    <div class="mb-5">

        <a
            href="{{ route('crew.sops.index') }}"
            class="
                inline-flex
                items-center
                gap-2

                text-sm
                font-semibold
                text-gray-500

                hover:text-[#8F348E]

                transition
            "
        >
            ← Kembali ke SOP Saya
        </a>

    </div>



    {{-- ============================================================ --}}
    {{-- HERO --}}
    {{-- ============================================================ --}}

    <div
        class="
            bg-white
            border
            rounded-3xl
            overflow-hidden
            shadow-sm
        "
    >

        <div
            class="
                grid
                lg:grid-cols-[360px_minmax(0,1fr)]
            "
        >

            {{-- ==================================================== --}}
            {{-- THUMBNAIL --}}
            {{-- ==================================================== --}}

            <div
                class="
                    min-h-[250px]
                    bg-gray-100
                "
            >

                @if($sop->thumbnail)

                    <img
                        src="{{ asset(
                            'storage/' . $sop->thumbnail
                        ) }}"
                        alt="{{ $sop->title }}"

                        class="
                            w-full
                            h-full
                            min-h-[250px]

                            object-cover
                        "
                    >

                @else

                    <div
                        class="
                            min-h-[250px]
                            h-full

                            flex
                            items-center
                            justify-center

                            bg-gradient-to-br
                            from-purple-100
                            to-pink-100

                            text-[#8F348E]
                            text-4xl
                            font-bold
                        "
                    >
                        SOP
                    </div>

                @endif

            </div>



            {{-- ==================================================== --}}
            {{-- INFORMATION --}}
            {{-- ==================================================== --}}

            <div
                class="
                    p-7
                    lg:p-10
                "
            >

                <div
                    class="
                        text-sm
                        font-bold
                        text-[#DF3C95]
                    "
                >
                    {{ $sop->code }}
                    •
                    Version {{ $sop->version }}
                </div>


                <h1
                    class="
                        text-3xl
                        font-bold
                        text-gray-800

                        mt-2
                    "
                >
                    {{ $sop->title }}
                </h1>


                <p
                    class="
                        text-gray-500
                        leading-relaxed

                        mt-4
                        max-w-3xl
                    "
                >
                    {{
                        $sop->description
                        ?: 'Pelajari seluruh halaman SOP sampai selesai.'
                    }}
                </p>



                {{-- ================================================= --}}
                {{-- SUMMARY --}}
                {{-- ================================================= --}}

                <div
                    class="
                        flex
                        flex-wrap

                        gap-3
                        mt-6
                    "
                >

                    <div
                        class="
                            px-4
                            py-3

                            rounded-xl
                            bg-gray-50
                        "
                    >

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Section
                        </div>


                        <div
                            class="
                                font-bold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $sop->sections->count() }}
                        </div>

                    </div>



                    <div
                        class="
                            px-4
                            py-3

                            rounded-xl
                            bg-gray-50
                        "
                    >

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Halaman
                        </div>


                        <div
                            class="
                                font-bold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $pages->count() }}
                        </div>

                    </div>



                    <div
                        class="
                            px-4
                            py-3

                            rounded-xl
                            bg-gray-50
                        "
                    >

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Status
                        </div>


                        <div
                            class="
                                font-bold
                                text-green-600

                                mt-1
                            "
                        >
                            Published
                        </div>

                    </div>

                </div>



                {{-- ================================================= --}}
                {{-- START --}}
                {{-- ================================================= --}}

                @if($firstPage)

                    <a
                        href="{{ route(
                            'crew.sops.pages.show',
                            [
                                $sop,
                                $firstPage
                            ]
                        ) }}"

                        class="
                            inline-flex
                            items-center
                            justify-center
                            gap-2

                            mt-7

                            px-6
                            py-3

                            rounded-xl

                            bg-gradient-to-r
                            from-[#8F348E]
                            to-[#DF3C95]

                            text-white
                            font-semibold

                            hover:opacity-90

                            transition
                        "
                    >
                        Mulai Baca SOP →
                    </a>

                @else

                    <div
                        class="
                            mt-7

                            inline-flex

                            px-5
                            py-3

                            rounded-xl

                            bg-gray-100
                            text-gray-400

                            font-semibold
                        "
                    >
                        SOP belum memiliki halaman
                    </div>

                @endif

            </div>

        </div>

    </div>



    {{-- ============================================================ --}}
    {{-- CONTENT --}}
    {{-- ============================================================ --}}

    <div
        class="
            mt-7

            bg-white
            border
            rounded-2xl
            shadow-sm

            p-6
        "
    >

        <div
            class="
                flex
                flex-col

                sm:flex-row
                sm:items-center
                sm:justify-between

                gap-3

                mb-5
            "
        >

            <div>

                <h2
                    class="
                        text-xl
                        font-bold
                        text-gray-800
                    "
                >
                    Daftar Materi
                </h2>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-1
                    "
                >
                    Materi SOP dibagi berdasarkan
                    section dan halaman.
                </p>

            </div>


            <div
                class="
                    px-3
                    py-1.5

                    rounded-full

                    bg-purple-50
                    text-[#8F348E]

                    text-xs
                    font-bold
                "
            >
                {{ $pages->count() }}
                Halaman
            </div>

        </div>



        {{-- ======================================================== --}}
        {{-- SECTIONS --}}
        {{-- ======================================================== --}}

        <div class="space-y-4">

            @forelse(
                $sop->sections
                as $section
            )

                <div
                    class="
                        border
                        rounded-2xl
                        overflow-hidden
                    "
                >

                    {{-- SECTION HEADER --}}
                    <div
                        class="
                            px-5
                            py-4

                            bg-gray-50
                            border-b
                        "
                    >

                        <div
                            class="
                                text-xs
                                font-bold
                                text-[#8F348E]
                            "
                        >
                            SECTION
                            {{ $section->sort_order }}
                        </div>


                        <div
                            class="
                                font-bold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $section->title }}
                        </div>


                        @if($section->description)

                            <p
                                class="
                                    text-sm
                                    text-gray-500

                                    mt-1
                                "
                            >
                                {{ $section->description }}
                            </p>

                        @endif

                    </div>



                    {{-- ================================================= --}}
                    {{-- PAGES --}}
                    {{-- ================================================= --}}

                    <div>

                        @forelse(
                            $section->pages
                            as $page
                        )

                            <a
                                href="{{ route(
                                    'crew.sops.pages.show',
                                    [
                                        $sop,
                                        $page
                                    ]
                                ) }}"

                                class="
                                    px-5
                                    py-4

                                    flex
                                    items-center
                                    gap-4

                                    border-b
                                    last:border-b-0

                                    hover:bg-purple-50

                                    transition
                                "
                            >

                                <div
                                    class="
                                        w-10
                                        h-10

                                        flex-shrink-0

                                        rounded-xl

                                        bg-purple-100
                                        text-[#8F348E]

                                        flex
                                        items-center
                                        justify-center

                                        text-sm
                                        font-bold
                                    "
                                >
                                    {{ $page->sort_order }}
                                </div>



                                <div
                                    class="
                                        flex-1
                                        min-w-0
                                    "
                                >

                                    <div
                                        class="
                                            font-semibold
                                            text-gray-800

                                            truncate
                                        "
                                    >
                                        {{ $page->title }}
                                    </div>


                                    <div
                                        class="
                                            flex
                                            flex-wrap
                                            gap-x-4
                                            gap-y-1

                                            mt-1

                                            text-xs
                                            text-gray-400
                                        "
                                    >

                                        <span>
                                            Minimum baca
                                            {{
                                                $page
                                                    ->minimum_read_seconds
                                            }}
                                            detik
                                        </span>


                                        <span>
                                            {{
                                                $page->page_type
                                                === 'image'

                                                    ? 'Dokumen'

                                                    : 'Artikel'
                                            }}
                                        </span>

                                    </div>

                                </div>



                                <span
                                    class="
                                        text-[#8F348E]
                                        text-xl
                                    "
                                >
                                    →
                                </span>

                            </a>

                        @empty

                            <div
                                class="
                                    p-5

                                    text-sm
                                    text-gray-400
                                "
                            >
                                Belum ada halaman.
                            </div>

                        @endforelse

                    </div>

                </div>

            @empty

                <div
                    class="
                        text-center

                        py-12

                        border-2
                        border-dashed

                        rounded-2xl

                        text-gray-400
                    "
                >

                    <div
                        class="
                            text-lg
                            font-semibold
                        "
                    >
                        SOP belum memiliki materi
                    </div>


                    <div
                        class="
                            text-sm
                            mt-1
                        "
                    >
                        Silakan hubungi Administrator.
                    </div>

                </div>

            @endforelse

        </div>

    </div>



    {{-- ============================================================ --}}
    {{-- SECURITY NOTICE --}}
    {{-- ============================================================ --}}

    <div
        class="
            mt-5

            p-4

            rounded-2xl

            bg-orange-50
            border
            border-orange-100
        "
    >

        <div
            class="
                text-sm
                font-semibold
                text-gray-700
            "
        >
            Dokumen Internal Perusahaan
        </div>


        <p
            class="
                text-xs
                text-gray-500

                mt-1
                leading-relaxed
            "
        >
            Materi SOP hanya dapat digunakan
            untuk kebutuhan internal perusahaan.
        </p>

    </div>

</x-layouts.crew>
