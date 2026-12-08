<x-layouts.admin
    :title="$sop->title"
    header="Manage SOP"
>

    {{-- ============================================================ --}}
    {{-- HEADER --}}
    {{-- ============================================================ --}}

    <div
        class="
            flex
            flex-col

            lg:flex-row
            lg:items-start
            lg:justify-between

            gap-5

            mb-6
        "
    >

        <div>

            <a
                href="{{ route(
                    'admin.sops.index'
                ) }}"

                class="
                    inline-flex
                    items-center
                    gap-2

                    text-sm
                    font-semibold
                    text-gray-500

                    hover:text-[#8F348E]

                    mb-3
                "
            >
                ← Kembali ke SOP Management
            </a>


            <div
                class="
                    text-sm
                    font-bold
                    text-[#DF3C95]
                "
            >
                {{ $sop->code }}
            </div>


            <h1
                class="
                    text-2xl
                    lg:text-3xl

                    font-bold
                    text-gray-800

                    mt-1
                "
            >
                {{ $sop->title }}
            </h1>


            <p
                class="
                    text-sm
                    text-gray-500

                    mt-2
                "
            >
                Kelola dokumen, section, halaman,
                dan publikasi SOP.
            </p>

        </div>



        <div
            class="
                flex
                flex-wrap
                gap-2
            "
        >

            <a
                href="{{ route(
                    'admin.sops.edit',
                    $sop
                ) }}"

                class="
                    px-4
                    py-2.5

                    rounded-xl

                    bg-white
                    border

                    text-sm
                    font-semibold
                    text-gray-700

                    hover:bg-gray-50
                "
            >
                Edit SOP
            </a>


            <span
                class="
                    px-4
                    py-2.5

                    rounded-xl

                    text-sm
                    font-bold

                    {{
                        $sop->status === 'published'

                            ? 'bg-green-50 text-green-700'

                            : 'bg-yellow-50 text-yellow-700'
                    }}
                "
            >
                {{
                    $sop->status === 'published'
                        ? 'Published'
                        : 'Draft'
                }}
            </span>

        </div>

    </div>



    {{-- ============================================================ --}}
    {{-- FLASH --}}
    {{-- ============================================================ --}}

    @if(session('success'))

        <div
            class="
                mb-6

                p-4

                rounded-xl

                bg-green-50
                border
                border-green-200

                text-sm
                text-green-700
            "
        >
            {{ session('success') }}
        </div>

    @endif



    @if($errors->any())

        <div
            class="
                mb-6

                p-4

                rounded-xl

                bg-red-50
                border
                border-red-200
            "
        >

            <div
                class="
                    font-semibold
                    text-red-700
                "
            >
                Terjadi kesalahan:
            </div>


            <ul
                class="
                    list-disc
                    pl-5
                    mt-2

                    space-y-1

                    text-sm
                    text-red-600
                "
            >

                @foreach(
                    $errors->all()
                    as $error
                )

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif



    {{-- ============================================================ --}}
    {{-- SOP INFORMATION --}}
    {{-- ============================================================ --}}

    <div
        class="
            bg-white
            border
            rounded-2xl
            shadow-sm

            overflow-hidden

            mb-6
        "
    >

        <div
            class="
                grid

                lg:grid-cols-[260px_minmax(0,1fr)]
            "
        >

            {{-- THUMBNAIL --}}
            <div
                class="
                    bg-gray-100
                    min-h-[220px]
                "
            >

                @if($sop->thumbnail)

                    <img
                        src="{{ asset(
                            'storage/'
                            . $sop->thumbnail
                        ) }}"

                        alt="{{ $sop->title }}"

                        class="
                            w-full
                            h-full

                            min-h-[220px]

                            object-cover
                        "
                    >

                @else

                    <div
                        class="
                            w-full
                            h-full

                            min-h-[220px]

                            flex
                            items-center
                            justify-center

                            bg-gradient-to-br
                            from-purple-100
                            to-pink-100

                            text-[#8F348E]

                            text-3xl
                            font-bold
                        "
                    >
                        SOP
                    </div>

                @endif

            </div>



            {{-- INFO --}}
            <div class="p-6">

                <div
                    class="
                        grid
                        grid-cols-1
                        sm:grid-cols-2
                        xl:grid-cols-4

                        gap-4
                    "
                >

                    <div>

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Code
                        </div>


                        <div
                            class="
                                font-semibold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $sop->code }}
                        </div>

                    </div>



                    <div>

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Version
                        </div>


                        <div
                            class="
                                font-semibold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $sop->version }}
                        </div>

                    </div>



                    <div>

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
                                font-semibold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{ $sop->sections->count() }}
                        </div>

                    </div>



                    <div>

                        <div
                            class="
                                text-xs
                                text-gray-400
                            "
                        >
                            Page
                        </div>


                        <div
                            class="
                                font-semibold
                                text-gray-800

                                mt-1
                            "
                        >
                            {{
                                $sop
                                    ->sections
                                    ->sum(
                                        fn ($section) =>
                                            $section
                                                ->pages
                                                ->count()
                                    )
                            }}
                        </div>

                    </div>

                </div>



                @if($sop->description)

                    <div
                        class="
                            mt-5
                            pt-5

                            border-t

                            text-sm
                            text-gray-600

                            leading-relaxed
                        "
                    >
                        {{ $sop->description }}
                    </div>

                @endif

            </div>

        </div>

    </div>



    {{-- ============================================================ --}}
    {{-- PDF DOCUMENT --}}
    {{-- ============================================================ --}}

    <div
        class="
            bg-white
            border
            rounded-2xl
            shadow-sm

            p-6
            lg:p-7

            mb-6
        "
    >

        <div
            class="
                flex
                flex-col

                md:flex-row
                md:items-center
                md:justify-between

                gap-4
            "
        >

            <div
                class="
                    flex
                    items-center
                    gap-4
                "
            >

                <div
                    class="
                        w-12
                        h-12

                        flex-shrink-0

                        rounded-xl

                        bg-red-50
                        text-red-600

                        flex
                        items-center
                        justify-center

                        text-xs
                        font-bold
                    "
                >
                    PDF
                </div>


                <div>

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        "
                    >
                        Dokumen PDF SOP
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        "
                    >
                        PDF sumber hanya dapat dikelola
                        oleh Administrator.
                    </p>

                </div>

            </div>



            @if($sop->source_pdf)

                <span
                    class="
                        px-3
                        py-1.5

                        rounded-full

                        bg-green-50
                        text-green-700

                        text-xs
                        font-bold
                    "
                >
                    PDF Tersedia
                </span>

            @else

                <span
                    class="
                        px-3
                        py-1.5

                        rounded-full

                        bg-gray-100
                        text-gray-500

                        text-xs
                        font-bold
                    "
                >
                    Belum Ada PDF
                </span>

            @endif

        </div>



        {{-- ======================================================== --}}
        {{-- EXISTING PDF --}}
        {{-- ======================================================== --}}

        @if($sop->source_pdf)

            <div
                class="
                    mt-6

                    p-5

                    rounded-2xl

                    bg-gray-50
                    border
                "
            >

                <div
                    class="
                        flex
                        flex-col

                        md:flex-row
                        md:items-center
                        md:justify-between

                        gap-4
                    "
                >

                    <div
                        class="
                            flex
                            items-center
                            gap-4

                            min-w-0
                        "
                    >

                        <div
                            class="
                                w-12
                                h-14

                                flex-shrink-0

                                rounded-xl

                                bg-red-100
                                text-red-600

                                flex
                                items-center
                                justify-center

                                text-xs
                                font-bold
                            "
                        >
                            PDF
                        </div>



                        <div class="min-w-0">

                            <div
                                class="
                                    font-semibold
                                    text-gray-800

                                    truncate
                                "
                            >
                                {{
                                    $sop
                                        ->source_pdf_original_name
                                    ?: 'Dokumen SOP.pdf'
                                }}
                            </div>


                            <div
                                class="
                                    flex
                                    flex-wrap

                                    gap-x-2

                                    text-xs
                                    text-gray-500

                                    mt-1
                                "
                            >

                                <span>
                                    Private Document
                                </span>


                                @if(
                                    $sop->pdf_total_pages
                                )

                                    <span>
                                        •
                                    </span>

                                    <span>
                                        {{
                                            $sop
                                                ->pdf_total_pages
                                        }}

                                        halaman
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>



                    <div
                        class="
                            flex
                            flex-wrap
                            gap-2
                        "
                    >

                        <a
                            href="{{ route(
                                'admin.sops.pdf.preview',
                                $sop
                            ) }}"

                            target="_blank"

                            class="
                                px-4
                                py-2.5

                                rounded-xl

                                bg-white
                                border

                                text-sm
                                font-semibold
                                text-gray-700

                                hover:bg-gray-100
                            "
                        >
                            Preview PDF
                        </a>



                        <form
                            method="POST"

                            action="{{ route(
                                'admin.sops.pdf.destroy',
                                $sop
                            ) }}"

                            onsubmit="
                                return confirm(
                                    'Hapus PDF SOP ini?'
                                );
                            "
                        >

                            @csrf
                            @method('DELETE')


                            <button
                                type="submit"

                                class="
                                    px-4
                                    py-2.5

                                    rounded-xl

                                    bg-red-50
                                    text-red-600

                                    text-sm
                                    font-semibold

                                    hover:bg-red-100
                                "
                            >
                                Hapus PDF
                            </button>

                        </form>

                    </div>

                </div>

            </div>



            {{-- ==================================================== --}}
            {{-- PROCESS PDF --}}
            {{-- ==================================================== --}}

            <div
                class="
                    mt-5
                    p-5

                    rounded-2xl

                    bg-purple-50
                    border
                    border-purple-100
                "
            >

                <div
                    class="
                        flex
                        flex-col

                        md:flex-row
                        md:items-center
                        md:justify-between

                        gap-4
                    "
                >

                    <div>

                        <div
                            class="
                                font-bold
                                text-gray-800
                            "
                        >
                            Proses PDF Menjadi Halaman
                        </div>


                        <div
                            class="
                                text-sm
                                text-gray-500

                                mt-1
                            "
                        >

                            @if(
                                $sop->pdf_process_status
                                === 'processed'
                            )

                                PDF telah diproses menjadi

                                <strong>
                                    {{
                                        $sop
                                            ->pdf_total_pages
                                    }}

                                    halaman.
                                </strong>

                            @elseif(
                                $sop->pdf_process_status
                                === 'processing'
                            )

                                PDF sedang diproses.

                            @elseif(
                                $sop->pdf_process_status
                                === 'failed'
                            )

                                Proses PDF sebelumnya gagal.

                            @else

                                PDF belum diproses menjadi
                                halaman SOP.

                            @endif

                        </div>

                    </div>



                    <form
                        method="POST"

                        action="{{ route(
                            'admin.sops.pdf.process',
                            $sop
                        ) }}"

                        onsubmit="
                            return confirm(
                                'Proses PDF menjadi halaman SOP?'
                            );
                        "
                    >

                        @csrf


                        <button
                            type="submit"

                            @disabled(
                                $sop->pdf_process_status
                                === 'processing'
                            )

                            class="
                                px-5
                                py-3

                                rounded-xl

                                bg-[#8F348E]
                                text-white

                                text-sm
                                font-bold

                                hover:bg-[#762C75]

                                disabled:opacity-50
                                disabled:cursor-not-allowed

                                transition
                            "
                        >

                            @if(
                                $sop->pdf_process_status
                                === 'processed'
                            )

                                Proses Ulang PDF

                            @elseif(
                                $sop->pdf_process_status
                                === 'processing'
                            )

                                Memproses...

                            @else

                                Proses PDF

                            @endif

                        </button>

                    </form>

                </div>



                @if(
                    $sop->pdf_process_status
                    === 'failed'
                    &&
                    $sop->pdf_processing_error
                )

                    <div
                        class="
                            mt-4

                            p-3

                            rounded-xl

                            bg-red-50
                            border
                            border-red-100

                            text-sm
                            text-red-600
                        "
                    >
                        {{
                            $sop
                                ->pdf_processing_error
                        }}
                    </div>

                @endif

            </div>

        @endif



        {{-- ======================================================== --}}
        {{-- UPLOAD / REPLACE PDF --}}
        {{-- ======================================================== --}}

        <form
            method="POST"

            action="{{ route(
                'admin.sops.pdf.upload',
                $sop
            ) }}"

            enctype="multipart/form-data"

            class="
                mt-6
            "
        >

            @csrf


            <label
                class="
                    block

                    border-2
                    border-dashed
                    border-gray-300

                    rounded-2xl

                    p-6

                    hover:border-[#8F348E]
                    hover:bg-purple-50/30

                    transition
                "
            >

                <div
                    class="
                        text-center
                    "
                >

                    <div
                        class="
                            font-semibold
                            text-gray-700
                        "
                    >
                        {{
                            $sop->source_pdf

                                ? 'Ganti Dokumen PDF'

                                : 'Upload Dokumen PDF'
                        }}
                    </div>


                    <p
                        class="
                            text-sm
                            text-gray-500

                            mt-1
                        "
                    >
                        Format PDF,
                        maksimal 50 MB.
                    </p>

                </div>


                <input
                    type="file"

                    name="pdf_file"

                    accept="
                        application/pdf,
                        .pdf
                    "

                    required

                    class="
                        block
                        w-full

                        mt-5

                        text-sm
                        text-gray-600
                    "
                >

            </label>



            @error('pdf_file')

                <p
                    class="
                        text-sm
                        text-red-500

                        mt-2
                    "
                >
                    {{ $message }}
                </p>

            @enderror



            <div
                class="
                    flex
                    justify-end

                    mt-4
                "
            >

                <button
                    type="submit"

                    class="
                        btn-primary

                        px-5
                        py-2.5
                    "
                >
                    {{
                        $sop->source_pdf

                            ? 'Ganti PDF'

                            : 'Upload PDF'
                    }}
                </button>

            </div>

        </form>

    </div>



    {{-- ============================================================ --}}
    {{-- CONTENT STRUCTURE --}}
    {{-- ============================================================ --}}

    <div
        class="
            grid

            grid-cols-1
            xl:grid-cols-[minmax(0,1fr)_340px]

            gap-6
        "
    >

        {{-- ======================================================== --}}
        {{-- SECTIONS --}}
        {{-- ======================================================== --}}

        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm

                overflow-hidden
            "
        >

            <div
                class="
                    px-6
                    py-5

                    border-b

                    flex
                    items-center
                    justify-between
                    gap-3
                "
            >

                <div>

                    <h2
                        class="
                            text-lg
                            font-bold
                            text-gray-800
                        "
                    >
                        Content Structure
                    </h2>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        "
                    >
                        {{
                            $sop
                                ->sections
                                ->count()
                        }}

                        Section

                        •

                        {{
                            $sop
                                ->sections
                                ->sum(
                                    fn ($section) =>
                                        $section
                                            ->pages
                                            ->count()
                                )
                        }}

                        Page
                    </p>

                </div>

            </div>



            <div
                class="
                    p-5
                    space-y-5
                "
            >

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

                        {{-- ============================================= --}}
                        {{-- SECTION HEADER --}}
                        {{-- ============================================= --}}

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
                                    flex
                                    flex-col

                                    lg:flex-row
                                    lg:items-center
                                    lg:justify-between

                                    gap-4
                                "
                            >

                                <div>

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


                                    @if(
                                        $section->description
                                    )

                                        <div
                                            class="
                                                text-sm
                                                text-gray-500

                                                mt-1
                                            "
                                        >
                                            {{
                                                $section
                                                    ->description
                                            }}
                                        </div>

                                    @endif

                                </div>



                                <div
                                    class="
                                        flex
                                        flex-wrap
                                        gap-2
                                    "
                                >

                                    <form
                                        method="POST"

                                        action="{{ route(
                                            'admin.sops.sections.move-up',
                                            [
                                                $sop,
                                                $section
                                            ]
                                        ) }}"
                                    >

                                        @csrf
                                        @method('PATCH')


                                        <button
                                            type="submit"

                                            class="
                                                px-3
                                                py-2

                                                rounded-lg
                                                border

                                                text-xs
                                                font-semibold

                                                hover:bg-white
                                            "
                                        >
                                            ↑
                                        </button>

                                    </form>



                                    <form
                                        method="POST"

                                        action="{{ route(
                                            'admin.sops.sections.move-down',
                                            [
                                                $sop,
                                                $section
                                            ]
                                        ) }}"
                                    >

                                        @csrf
                                        @method('PATCH')


                                        <button
                                            type="submit"

                                            class="
                                                px-3
                                                py-2

                                                rounded-lg
                                                border

                                                text-xs
                                                font-semibold

                                                hover:bg-white
                                            "
                                        >
                                            ↓
                                        </button>

                                    </form>



                                    <a
                                        href="{{ route(
                                            'admin.sops.sections.edit',
                                            [
                                                $sop,
                                                $section
                                            ]
                                        ) }}"

                                        class="
                                            px-3
                                            py-2

                                            rounded-lg

                                            bg-white
                                            border

                                            text-xs
                                            font-semibold
                                            text-gray-700

                                            hover:bg-gray-100
                                        "
                                    >
                                        Edit
                                    </a>



                                    <form
                                        method="POST"

                                        action="{{ route(
                                            'admin.sops.sections.destroy',
                                            [
                                                $sop,
                                                $section
                                            ]
                                        ) }}"

                                        onsubmit="
                                            return confirm(
                                                'Hapus section ini?'
                                            );
                                        "
                                    >

                                        @csrf
                                        @method('DELETE')


                                        <button
                                            type="submit"

                                            class="
                                                px-3
                                                py-2

                                                rounded-lg

                                                bg-red-50
                                                text-red-600

                                                text-xs
                                                font-semibold
                                            "
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>



                        {{-- ============================================= --}}
                        {{-- PAGES --}}
                        {{-- ============================================= --}}

                        <div>

                            @forelse(
                                $section->pages
                                as $page
                            )

                                <div
                                    class="
                                        px-5
                                        py-4

                                        border-b
                                        last:border-b-0

                                        flex
                                        flex-col

                                        md:flex-row
                                        md:items-center
                                        md:justify-between

                                        gap-4
                                    "
                                >

                                    <div
                                        class="
                                            flex
                                            items-center
                                            gap-4

                                            min-w-0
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



                                        <div class="min-w-0">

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
                                                    text-xs
                                                    text-gray-400

                                                    mt-1
                                                "
                                            >
                                                {{
                                                    $page
                                                        ->page_type
                                                }}

                                                •

                                                {{
                                                    $page
                                                        ->minimum_read_seconds
                                                }}

                                                detik
                                            </div>

                                        </div>

                                    </div>



                                    <div
                                        class="
                                            flex
                                            flex-wrap
                                            gap-2
                                        "
                                    >

                                        <a
                                            href="{{ route(
                                                'admin.sops.pages.preview',
                                                [
                                                    $sop,
                                                    $section,
                                                    $page
                                                ]
                                            ) }}"

                                            class="
                                                px-3
                                                py-2

                                                rounded-lg

                                                bg-purple-50
                                                text-[#8F348E]

                                                text-xs
                                                font-semibold
                                            "
                                        >
                                            Preview
                                        </a>



                                        <form
                                            method="POST"

                                            action="{{ route(
                                                'admin.sops.pages.move-up',
                                                [
                                                    $sop,
                                                    $section,
                                                    $page
                                                ]
                                            ) }}"
                                        >

                                            @csrf
                                            @method('PATCH')


                                            <button
                                                type="submit"

                                                class="
                                                    px-3
                                                    py-2

                                                    rounded-lg
                                                    border

                                                    text-xs
                                                    font-semibold
                                                "
                                            >
                                                ↑
                                            </button>

                                        </form>



                                        <form
                                            method="POST"

                                            action="{{ route(
                                                'admin.sops.pages.move-down',
                                                [
                                                    $sop,
                                                    $section,
                                                    $page
                                                ]
                                            ) }}"
                                        >

                                            @csrf
                                            @method('PATCH')


                                            <button
                                                type="submit"

                                                class="
                                                    px-3
                                                    py-2

                                                    rounded-lg
                                                    border

                                                    text-xs
                                                    font-semibold
                                                "
                                            >
                                                ↓
                                            </button>

                                        </form>



                                        <a
                                            href="{{ route(
                                                'admin.sops.pages.edit',
                                                [
                                                    $sop,
                                                    $section,
                                                    $page
                                                ]
                                            ) }}"

                                            class="
                                                px-3
                                                py-2

                                                rounded-lg
                                                border

                                                text-xs
                                                font-semibold
                                                text-gray-700
                                            "
                                        >
                                            Edit
                                        </a>



                                        <form
                                            method="POST"

                                            action="{{ route(
                                                'admin.sops.pages.destroy',
                                                [
                                                    $sop,
                                                    $section,
                                                    $page
                                                ]
                                            ) }}"

                                            onsubmit="
                                                return confirm(
                                                    'Hapus halaman ini?'
                                                );
                                            "
                                        >

                                            @csrf
                                            @method('DELETE')


                                            <button
                                                type="submit"

                                                class="
                                                    px-3
                                                    py-2

                                                    rounded-lg

                                                    bg-red-50
                                                    text-red-600

                                                    text-xs
                                                    font-semibold
                                                "
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            @empty

                                <div
                                    class="
                                        p-6

                                        text-center
                                        text-sm
                                        text-gray-400
                                    "
                                >
                                    Belum ada halaman.
                                </div>

                            @endforelse

                        </div>



                        {{-- ============================================= --}}
                        {{-- SECTION FOOTER --}}
                        {{-- ============================================= --}}

                        <div
                            class="
                                px-5
                                py-4

                                bg-gray-50
                                border-t

                                flex
                                flex-wrap
                                gap-2
                            "
                        >

                            <a
                                href="{{ route(
                                    'admin.sops.pages.create',
                                    [
                                        $sop,
                                        $section
                                    ]
                                ) }}"

                                class="
                                    px-4
                                    py-2.5

                                    rounded-xl

                                    bg-[#8F348E]
                                    text-white

                                    text-sm
                                    font-semibold
                                "
                            >
                                + Tambah Page
                            </a>


                            <a
                                href="{{ route(
                                    'admin.sops.pages.bulk-create',
                                    [
                                        $sop,
                                        $section
                                    ]
                                ) }}"

                                class="
                                    px-4
                                    py-2.5

                                    rounded-xl

                                    bg-white
                                    border

                                    text-sm
                                    font-semibold
                                    text-gray-700
                                "
                            >
                                Upload Banyak Page
                            </a>

                        </div>

                    </div>

                @empty

                    <div
                        class="
                            py-12

                            text-center

                            border-2
                            border-dashed

                            rounded-2xl
                        "
                    >

                        <div
                            class="
                                font-semibold
                                text-gray-700
                            "
                        >
                            Belum Ada Section
                        </div>


                        <div
                            class="
                                text-sm
                                text-gray-400

                                mt-1
                            "
                        >
                            Upload dan proses PDF,
                            atau tambahkan section manual.
                        </div>

                    </div>

                @endforelse

            </div>

        </div>



        {{-- ======================================================== --}}
        {{-- ADD SECTION --}}
        {{-- ======================================================== --}}

        <aside>

            <div
                class="
                    bg-white
                    border
                    rounded-2xl
                    shadow-sm

                    p-6

                    xl:sticky
                    xl:top-24
                "
            >

                <h2
                    class="
                        text-lg
                        font-bold
                        text-gray-800
                    "
                >
                    Tambah Section
                </h2>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-1
                        mb-5
                    "
                >
                    Gunakan untuk section tambahan
                    selain dokumen PDF.
                </p>



                <form
                    method="POST"

                    action="{{ route(
                        'admin.sops.sections.store',
                        $sop
                    ) }}"
                >

                    @csrf


                    <div>

                        <label
                            class="
                                block

                                text-sm
                                font-semibold
                                text-gray-700
                            "
                        >
                            Judul Section

                            <span class="text-red-500">
                                *
                            </span>
                        </label>


                        <input
                            type="text"

                            name="title"

                            value="{{ old('title') }}"

                            required

                            placeholder="Contoh: Persiapan"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>



                    <div class="mt-4">

                        <label
                            class="
                                block

                                text-sm
                                font-semibold
                                text-gray-700
                            "
                        >
                            Deskripsi
                        </label>


                        <textarea
                            name="description"

                            rows="4"

                            placeholder="Opsional"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >{{ old('description') }}</textarea>

                    </div>



                    <button
                        type="submit"

                        class="
                            btn-primary

                            w-full

                            mt-5
                            py-3
                        "
                    >
                        + Tambah Section
                    </button>

                </form>



                <div
                    class="
                        mt-5

                        p-4

                        rounded-xl

                        bg-purple-50
                        border
                        border-purple-100
                    "
                >

                    <div
                        class="
                            text-sm
                            font-semibold
                            text-[#8F348E]
                        "
                    >
                        PDF Otomatis
                    </div>


                    <p
                        class="
                            text-xs
                            text-gray-600

                            leading-relaxed

                            mt-1
                        "
                    >
                        Saat PDF diproses, sistem akan
                        membuat section
                        <strong>Dokumen PDF</strong>
                        dan seluruh halaman secara otomatis.
                    </p>

                </div>

            </div>

        </aside>

    </div>

</x-layouts.admin>
