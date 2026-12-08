<x-layouts.crew
    :title="$page->title"
>

    <div
        x-data="{
            sidebar: false,

            remaining:
                {{ (int) $remainingSeconds }},

            scrollReached:
                {{ $isCompleted ? 'true' : 'false' }},

            completed:
                {{ $isCompleted ? 'true' : 'false' }},

            saving: false,

            errorMessage: '',

            progressPercent:
                {{ (int) $progressPercent }},

            timerInterval: null,


            /*
            |--------------------------------------------------------------------------
            | INIT
            |--------------------------------------------------------------------------
            */

            initReader() {

                this.startTimer();


                this.$nextTick(() => {

                    const target =
                        this.$refs.endOfDocument;


                    if (!target) {

                        console.error(
                            'End document detector tidak ditemukan.'
                        );

                        return;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | DETECT BOTTOM
                    |--------------------------------------------------------------------------
                    */

                    const observer =
                        new IntersectionObserver(

                            (entries) => {

                                entries.forEach(
                                    (entry) => {

                                        if (
                                            entry.isIntersecting
                                        ) {

                                            this.scrollReached =
                                                true;


                                            /*
                                            |--------------------------------------------------------------------------
                                            | TIMER SUDAH SELESAI
                                            |--------------------------------------------------------------------------
                                            */

                                            if (
                                                this.remaining <= 0
                                                &&
                                                !this.completed
                                            ) {

                                                this.completePage();
                                            }


                                            observer.disconnect();
                                        }
                                    }
                                );

                            },

                            {
                                threshold: 0.5,
                            }
                        );


                    observer.observe(
                        target
                    );
                });
            },


            /*
            |--------------------------------------------------------------------------
            | TIMER
            |--------------------------------------------------------------------------
            */

            startTimer() {

                if (
                    this.completed
                    ||
                    this.remaining <= 0
                ) {

                    if (
                        this.remaining <= 0
                        &&
                        this.scrollReached
                        &&
                        !this.completed
                    ) {

                        this.completePage();
                    }

                    return;
                }


                if (this.timerInterval) {

                    clearInterval(
                        this.timerInterval
                    );
                }


                this.timerInterval =
                    setInterval(
                        () => {

                            if (
                                this.remaining > 0
                            ) {

                                this.remaining--;

                            }


                            if (
                                this.remaining <= 0
                            ) {

                                this.remaining =
                                    0;


                                clearInterval(
                                    this.timerInterval
                                );


                                this.timerInterval =
                                    null;


                                /*
                                |--------------------------------------------------------------------------
                                | AUTO COMPLETE JIKA SUDAH SCROLL
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    this.scrollReached
                                    &&
                                    !this.completed
                                ) {

                                    this.completePage();
                                }
                            }

                        },

                        1000
                    );
            },


            /*
            |--------------------------------------------------------------------------
            | COMPLETE PAGE
            |--------------------------------------------------------------------------
            */

            async completePage() {

                /*
                |--------------------------------------------------------------------------
                | STOP JIKA BELUM MEMENUHI SYARAT
                |--------------------------------------------------------------------------
                */

                if (
                    this.completed
                    ||
                    this.saving
                    ||
                    this.remaining > 0
                    ||
                    !this.scrollReached
                ) {

                    return;
                }


                this.saving =
                    true;


                this.errorMessage =
                    '';


                try {

                    const response =
                        await fetch(

                            @js(
                                route(
                                    'crew.sops.pages.complete',
                                    [
                                        $sop,
                                        $page
                                    ]
                                )
                            ),

                            {
                                method:
                                    'POST',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'Accept':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        @js(
                                            csrf_token()
                                        ),
                                },

                                body:
                                    JSON.stringify({

                                        scrolled_to_bottom:
                                            true,

                                    }),
                            }
                        );


                    const data =
                        await response.json();


                    /*
                    |--------------------------------------------------------------------------
                    | ERROR
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !response.ok
                    ) {

                        /*
                        |--------------------------------------------------------------------------
                        | SERVER BILANG TIMER BELUM SELESAI
                        |--------------------------------------------------------------------------
                        */

                        if (
                            data.remaining_seconds
                            !== undefined
                        ) {

                            this.remaining =
                                parseInt(
                                    data.remaining_seconds
                                );


                            if (
                                this.remaining > 0
                            ) {

                                this.startTimer();

                            }
                        }


                        this.errorMessage =
                            data.message
                            ??
                            'Progress halaman gagal disimpan.';


                        console.error(
                            'Complete Page Error:',
                            data
                        );


                        return;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | SUCCESS
                    |--------------------------------------------------------------------------
                    */

                    this.completed =
                        true;


                    this.remaining =
                        0;


                    if (
                        data.progress_percent
                        !== undefined
                    ) {

                        this.progressPercent =
                            data.progress_percent;

                    }


                    console.log(
                        'Page completed:',
                        data
                    );

                }

                catch (error) {

                    console.error(
                        'Complete page request failed:',
                        error
                    );


                    this.errorMessage =
                        'Tidak dapat menyimpan progress. Silakan coba lagi.';

                }

                finally {

                    this.saving =
                        false;

                }
            },


            /*
            |--------------------------------------------------------------------------
            | MANUAL RETRY
            |--------------------------------------------------------------------------
            */

            retryComplete() {

                if (
                    this.remaining <= 0
                    &&
                    this.scrollReached
                ) {

                    this.completePage();

                }
            }

        }"

        x-init="initReader()"

        @contextmenu.prevent
        @copy.prevent
        @cut.prevent
        @dragstart.prevent
    >


        {{-- ============================================================ --}}
        {{-- FLASH ERROR --}}
        {{-- ============================================================ --}}

        @if(session('error'))

            <div
                class="
                    mb-5
                    p-4

                    rounded-2xl

                    bg-red-50
                    border
                    border-red-100

                    text-sm
                    text-red-600
                "
            >
                {{ session('error') }}
            </div>

        @endif



        {{-- ============================================================ --}}
        {{-- HEADER --}}
        {{-- ============================================================ --}}

        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm

                p-5
                mb-5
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

                {{-- TITLE --}}
                <div class="min-w-0">

                    <a
                        href="{{ route(
                            'crew.sops.show',
                            $sop
                        ) }}"

                        class="
                            text-xs
                            font-semibold
                            text-[#8F348E]

                            hover:underline
                        "
                    >
                        ← {{ $sop->title }}
                    </a>


                    <h1
                        class="
                            text-xl
                            lg:text-2xl

                            font-bold
                            text-gray-800

                            mt-1
                        "
                    >
                        {{ $page->title }}
                    </h1>

                </div>



                {{-- PAGE INFO --}}
                <div
                    class="
                        flex
                        items-center
                        gap-3
                    "
                >

                    <span
                        class="
                            px-3
                            py-2

                            rounded-xl

                            bg-purple-50
                            text-[#8F348E]

                            text-sm
                            font-bold
                        "
                    >
                        Page
                        {{ $pageNumber }}
                        /
                        {{ $totalPages }}
                    </span>


                    <button
                        type="button"

                        @click="
                            sidebar =
                                !sidebar
                        "

                        class="
                            lg:hidden

                            px-3
                            py-2

                            rounded-xl
                            border

                            text-sm
                            font-semibold
                        "
                    >
                        Daftar Page
                    </button>

                </div>

            </div>



            {{-- ======================================================== --}}
            {{-- PROGRESS --}}
            {{-- ======================================================== --}}

            <div class="mt-5">

                <div
                    class="
                        flex
                        items-center
                        justify-between

                        text-xs
                        text-gray-500

                        mb-2
                    "
                >

                    <span>
                        Progress SOP
                    </span>


                    <span
                        x-text="
                            progressPercent
                            + '%'
                        "
                    ></span>

                </div>


                <div
                    class="
                        h-2

                        rounded-full

                        bg-gray-100

                        overflow-hidden
                    "
                >

                    <div
                        class="
                            h-full

                            bg-gradient-to-r
                            from-[#8F348E]
                            to-[#DF3C95]

                            rounded-full

                            transition-all
                            duration-500
                        "

                        :style="
                            'width: '
                            + progressPercent
                            + '%'
                        "
                    ></div>

                </div>

            </div>

        </div>



        {{-- ============================================================ --}}
        {{-- LAYOUT --}}
        {{-- ============================================================ --}}

        <div
            class="
                grid
                lg:grid-cols-[270px_minmax(0,1fr)]

                gap-5
            "
        >


            {{-- ======================================================== --}}
            {{-- SIDEBAR --}}
            {{-- ======================================================== --}}

            <aside
                class="
                    hidden
                    lg:block
                "

                :class="
                    sidebar
                        ? '!block'
                        : ''
                "
            >

                <div
                    class="
                        bg-white

                        border
                        rounded-2xl
                        shadow-sm

                        overflow-hidden

                        lg:sticky
                        lg:top-24

                        max-h-[calc(100vh-120px)]
                    "
                >

                    {{-- HEADER --}}
                    <div
                        class="
                            px-4
                            py-4

                            border-b
                            bg-gray-50
                        "
                    >

                        <div
                            class="
                                font-bold
                                text-sm
                                text-gray-800
                            "
                        >
                            Daftar Halaman
                        </div>


                        <div
                            class="
                                text-xs
                                text-gray-400

                                mt-1
                            "
                        >
                            {{ $totalPages }}
                            halaman
                        </div>

                    </div>



                    {{-- PAGE LIST --}}
                    <div
                        class="
                            overflow-y-auto
                            max-h-[calc(100vh-200px)]
                        "
                    >

                        @foreach(
                            $pages
                            as $index => $item
                        )

                            @php

                                $isCurrent =
                                    (int) $item->id
                                    ===
                                    (int) $page->id;


                                $isCompletedItem =
                                    in_array(
                                        (int) $item->id,
                                        $completedPageIds,
                                        true
                                    );


                                $isLocked =
                                    $firstIncompleteIndex
                                        !== null
                                    &&
                                    $index
                                        >
                                    $firstIncompleteIndex;

                            @endphp



                            {{-- ================================================= --}}
                            {{-- LOCKED PAGE --}}
                            {{-- ================================================= --}}

                            @if($isLocked)

                                <div
                                    class="
                                        px-4
                                        py-3

                                        flex
                                        gap-3

                                        border-b
                                        last:border-b-0

                                        bg-gray-50

                                        opacity-60

                                        cursor-not-allowed
                                    "
                                >

                                    <div
                                        class="
                                            w-8
                                            h-8

                                            flex-shrink-0

                                            rounded-lg

                                            bg-gray-200
                                            text-gray-400

                                            flex
                                            items-center
                                            justify-center

                                            text-xs
                                        "
                                    >
                                        🔒
                                    </div>


                                    <div class="min-w-0">

                                        <div
                                            class="
                                                text-xs
                                                font-semibold
                                                text-gray-400

                                                truncate
                                            "
                                        >
                                            {{ $item->title }}
                                        </div>


                                        <div
                                            class="
                                                text-[11px]
                                                text-gray-400

                                                mt-1
                                            "
                                        >
                                            Selesaikan halaman sebelumnya
                                        </div>

                                    </div>

                                </div>


                            @else

                                {{-- ================================================= --}}
                                {{-- ACCESSIBLE PAGE --}}
                                {{-- ================================================= --}}

                                <a
                                    href="{{ route(
                                        'crew.sops.pages.show',
                                        [
                                            $sop,
                                            $item
                                        ]
                                    ) }}"

                                    class="
                                        px-4
                                        py-3

                                        flex
                                        gap-3

                                        border-b
                                        last:border-b-0

                                        transition

                                        {{
                                            $isCurrent

                                                ? 'bg-purple-50'

                                                : 'hover:bg-gray-50'
                                        }}
                                    "
                                >

                                    <div
                                        class="
                                            w-8
                                            h-8

                                            flex-shrink-0

                                            rounded-lg

                                            flex
                                            items-center
                                            justify-center

                                            text-xs
                                            font-bold

                                            {{
                                                $isCompletedItem

                                                    ? 'bg-green-100 text-green-600'

                                                    : (
                                                        $isCurrent

                                                            ? 'bg-[#8F348E] text-white'

                                                            : 'bg-gray-100 text-gray-500'
                                                    )
                                            }}
                                        "
                                    >

                                        @if($isCompletedItem)

                                            ✓

                                        @else

                                            {{ $index + 1 }}

                                        @endif

                                    </div>



                                    <div class="min-w-0">

                                        <div
                                            class="
                                                text-xs
                                                font-semibold

                                                truncate

                                                {{
                                                    $isCurrent

                                                        ? 'text-[#8F348E]'

                                                        : 'text-gray-700'
                                                }}
                                            "
                                        >
                                            {{ $item->title }}
                                        </div>


                                        <div
                                            class="
                                                text-[11px]
                                                mt-1

                                                {{
                                                    $isCompletedItem

                                                        ? 'text-green-600'

                                                        : 'text-gray-400'
                                                }}
                                            "
                                        >

                                            @if($isCompletedItem)

                                                Selesai

                                            @elseif($isCurrent)

                                                Sedang dibaca

                                            @else

                                                {{
                                                    $item
                                                        ->minimum_read_seconds
                                                }}

                                                detik

                                            @endif

                                        </div>

                                    </div>

                                </a>

                            @endif

                        @endforeach

                    </div>

                </div>

            </aside>



            {{-- ======================================================== --}}
            {{-- MAIN READER --}}
            {{-- ======================================================== --}}

            <main>


                {{-- ==================================================== --}}
                {{-- DOCUMENT --}}
                {{-- ==================================================== --}}

                <div
                    class="
                        bg-[#E9E9ED]

                        rounded-2xl

                        p-3
                        sm:p-5
                        lg:p-8

                        min-h-[600px]
                    "
                >


                    {{-- ================================================= --}}
                    {{-- IMAGE PAGE --}}
                    {{-- ================================================= --}}

                    @if(
                        $page->page_type === 'image'
                        &&
                        $page->page_image
                    )

                        <div
                            class="
                                relative

                                max-w-[950px]
                                mx-auto

                                bg-white

                                shadow-xl

                                select-none

                                overflow-hidden
                            "
                        >

                            <img
                                src="{{ route(
                                    'crew.sops.pages.image',
                                    [
                                        $sop,
                                        $page
                                    ]
                                ) }}"

                                alt="{{ $page->title }}"

                                draggable="false"

                                class="
                                    block

                                    w-full
                                    h-auto

                                    select-none

                                    pointer-events-none
                                "
                            >



                            {{-- ========================================= --}}
                            {{-- WATERMARK --}}
                            {{-- ========================================= --}}

                            <div
                                class="
                                    absolute
                                    inset-0

                                    pointer-events-none

                                    overflow-hidden
                                "
                            >

                                <div
                                    class="
                                        absolute

                                        inset-0

                                        flex
                                        items-center
                                        justify-center

                                        -rotate-[25deg]

                                        text-2xl
                                        md:text-4xl

                                        font-black

                                        text-black

                                        opacity-[0.07]

                                        whitespace-nowrap
                                    "
                                >
                                    {{
                                        auth()
                                            ->user()
                                            ->employee_code
                                    }}

                                    &nbsp; • &nbsp;

                                    {{
                                        auth()
                                            ->user()
                                            ->name
                                    }}
                                </div>


                                <div
                                    class="
                                        absolute

                                        top-[20%]
                                        left-[5%]

                                        -rotate-[25deg]

                                        text-sm
                                        md:text-xl

                                        font-bold

                                        text-black

                                        opacity-[0.05]

                                        whitespace-nowrap
                                    "
                                >
                                    INTERNAL WIZZ MIE
                                </div>


                                <div
                                    class="
                                        absolute

                                        bottom-[20%]
                                        right-[5%]

                                        -rotate-[25deg]

                                        text-sm
                                        md:text-xl

                                        font-bold

                                        text-black

                                        opacity-[0.05]

                                        whitespace-nowrap
                                    "
                                >
                                    {{
                                        auth()
                                            ->user()
                                            ->employee_code
                                    }}
                                </div>

                            </div>


                            {{-- TRANSPARENT PROTECTION LAYER --}}
                            <div
                                class="
                                    absolute
                                    inset-0

                                    z-20

                                    select-none
                                "
                            ></div>

                        </div>



                    {{-- ================================================= --}}
                    {{-- RICH TEXT --}}
                    {{-- ================================================= --}}

                    @elseif(
                        $page->page_type
                        === 'rich_text'
                    )

                        <article
                            class="
                                relative

                                bg-white

                                max-w-[950px]
                                mx-auto

                                min-h-[700px]

                                shadow-xl

                                p-6
                                sm:p-10
                                lg:p-14

                                select-none

                                overflow-hidden
                            "
                        >

                            <div
                                class="
                                    sop-content

                                    relative
                                    z-10

                                    leading-relaxed
                                "
                            >
                                {!! $page->content !!}
                            </div>



                            {{-- WATERMARK --}}
                            <div
                                class="
                                    absolute
                                    inset-0

                                    pointer-events-none

                                    flex
                                    items-center
                                    justify-center

                                    opacity-[0.05]

                                    text-3xl
                                    lg:text-5xl

                                    font-black

                                    -rotate-[25deg]

                                    whitespace-nowrap
                                "
                            >

                                {{
                                    auth()
                                        ->user()
                                        ->employee_code
                                }}

                                &nbsp; • &nbsp;

                                {{
                                    auth()
                                        ->user()
                                        ->name
                                }}

                            </div>

                        </article>



                    {{-- ================================================= --}}
                    {{-- EMPTY --}}
                    {{-- ================================================= --}}

                    @else

                        <div
                            class="
                                max-w-[950px]
                                mx-auto

                                bg-white
                                rounded-xl

                                p-12

                                text-center
                                text-gray-400
                            "
                        >
                            Konten halaman belum tersedia.
                        </div>

                    @endif



                    {{-- ================================================= --}}
                    {{-- END DOCUMENT DETECTOR --}}
                    {{-- ================================================= --}}

                    <div
                        x-ref="endOfDocument"

                        class="
                            h-4
                            w-full
                        "
                    ></div>

                </div>



                {{-- ==================================================== --}}
                {{-- READ STATUS --}}
                {{-- ==================================================== --}}

                <div
                    class="
                        bg-white

                        border
                        rounded-2xl

                        p-5

                        mt-5
                    "
                >

                    <div
                        class="
                            flex
                            flex-col

                            md:flex-row
                            md:items-center
                            md:justify-between

                            gap-5
                        "
                    >

                        {{-- STATUS --}}
                        <div>

                            <div
                                class="
                                    text-xs
                                    text-gray-400
                                "
                            >
                                Status Halaman
                            </div>



                            {{-- TIMER --}}
                            <template
                                x-if="
                                    !completed
                                    &&
                                    remaining > 0
                                "
                            >

                                <div
                                    class="
                                        font-bold
                                        text-gray-700

                                        mt-1
                                    "
                                >
                                    Waktu membaca tersisa:

                                    <span
                                        class="
                                            text-[#8F348E]
                                        "

                                        x-text="
                                            remaining
                                        "
                                    ></span>

                                    detik
                                </div>

                            </template>



                            {{-- TIMER DONE --}}
                            <template
                                x-if="
                                    !completed
                                    &&
                                    remaining <= 0
                                "
                            >

                                <div
                                    class="
                                        font-bold
                                        text-[#8F348E]

                                        mt-1
                                    "
                                >
                                    ✓ Waktu membaca selesai
                                </div>

                            </template>



                            {{-- COMPLETE --}}
                            <template
                                x-if="
                                    completed
                                "
                            >

                                <div
                                    class="
                                        font-bold
                                        text-green-600

                                        mt-1
                                    "
                                >
                                    ✓ Halaman telah selesai dibaca
                                </div>

                            </template>

                        </div>



                        {{-- SCROLL STATUS --}}
                        <div>

                            <template
                                x-if="
                                    !scrollReached
                                    &&
                                    !completed
                                "
                            >

                                <div
                                    class="
                                        px-4
                                        py-2

                                        rounded-xl

                                        bg-orange-50
                                        text-orange-600

                                        text-xs
                                        font-bold
                                    "
                                >
                                    ↓ Scroll sampai bawah
                                </div>

                            </template>



                            <template
                                x-if="
                                    scrollReached
                                    &&
                                    !completed
                                "
                            >

                                <div
                                    class="
                                        px-4
                                        py-2

                                        rounded-xl

                                        bg-green-50
                                        text-green-600

                                        text-xs
                                        font-bold
                                    "
                                >
                                    ✓ Sudah sampai bawah
                                </div>

                            </template>



                            <template
                                x-if="
                                    completed
                                "
                            >

                                <div
                                    class="
                                        px-4
                                        py-2

                                        rounded-xl

                                        bg-green-50
                                        text-green-600

                                        text-xs
                                        font-bold
                                    "
                                >
                                    ✓ Tersimpan
                                </div>

                            </template>

                        </div>

                    </div>



                    {{-- SAVING --}}
                    <div
                        x-show="saving"

                        class="
                            mt-4

                            p-3

                            rounded-xl

                            bg-purple-50
                            text-[#8F348E]

                            text-sm
                            font-semibold
                        "
                    >
                        Menyimpan progress...
                    </div>



                    {{-- ERROR --}}
                    <div
                        x-show="
                            errorMessage !== ''
                        "

                        class="
                            mt-4

                            p-4

                            rounded-xl

                            bg-red-50
                            border
                            border-red-100

                            text-sm
                            text-red-600
                        "
                    >

                        <div
                            x-text="
                                errorMessage
                            "
                        ></div>


                        <button
                            type="button"

                            @click="
                                retryComplete()
                            "

                            x-show="
                                remaining <= 0
                                &&
                                scrollReached
                            "

                            class="
                                mt-2

                                font-bold
                                underline
                            "
                        >
                            Coba simpan kembali
                        </button>

                    </div>



                    {{-- INFO --}}
                    <div
                        class="
                            mt-4
                            pt-4

                            border-t

                            flex
                            flex-wrap

                            items-center
                            justify-between

                            gap-2

                            text-xs
                            text-gray-400
                        "
                    >

                        <span>
                            Minimum waktu baca:
                            {{
                                $page
                                    ->minimum_read_seconds
                            }}
                            detik
                        </span>


                        <span>
                            Konten internal perusahaan
                        </span>

                    </div>

                </div>



                {{-- ==================================================== --}}
                {{-- NAVIGATION --}}
                {{-- ==================================================== --}}

                <div
                    class="
                        flex
                        items-center
                        justify-between

                        gap-3

                        mt-5
                    "
                >


                    {{-- ================================================= --}}
                    {{-- PREVIOUS --}}
                    {{-- ================================================= --}}

                    @if($previousPage)

                        <a
                            href="{{ route(
                                'crew.sops.pages.show',
                                [
                                    $sop,
                                    $previousPage
                                ]
                            ) }}"

                            class="
                                px-4
                                sm:px-5
                                py-3

                                rounded-xl

                                bg-white
                                border

                                text-sm
                                font-semibold
                                text-gray-700

                                hover:bg-gray-50

                                transition
                            "
                        >
                            ← Sebelumnya
                        </a>

                    @else

                        <div></div>

                    @endif



                    {{-- ================================================= --}}
                    {{-- NEXT PAGE --}}
                    {{-- ================================================= --}}

                    @if($nextPage)


                        {{-- ============================================= --}}
                        {{-- BELUM COMPLETE --}}
                        {{-- ============================================= --}}

                        <template
                            x-if="
                                !completed
                            "
                        >

                            <button
                                type="button"

                                disabled

                                class="
                                    px-4
                                    sm:px-5
                                    py-3

                                    rounded-xl

                                    bg-gray-200
                                    text-gray-400

                                    text-sm
                                    font-semibold

                                    cursor-not-allowed
                                "
                            >


                                {{-- TIMER --}}
                                <span
                                    x-show="
                                        remaining > 0
                                    "
                                >
                                    Tunggu

                                    <span
                                        x-text="
                                            remaining
                                        "
                                    ></span>

                                    detik
                                </span>



                                {{-- MUST SCROLL --}}
                                <span
                                    x-show="
                                        remaining <= 0
                                        &&
                                        !scrollReached
                                    "
                                >
                                    Scroll sampai bawah
                                </span>



                                {{-- SAVING --}}
                                <span
                                    x-show="
                                        remaining <= 0
                                        &&
                                        scrollReached
                                        &&
                                        saving
                                    "
                                >
                                    Menyimpan...
                                </span>



                                {{-- AUTO COMPLETE --}}
                                <span
                                    x-show="
                                        remaining <= 0
                                        &&
                                        scrollReached
                                        &&
                                        !saving
                                    "
                                >
                                    Menyelesaikan...
                                </span>

                            </button>

                        </template>



                        {{-- ============================================= --}}
                        {{-- COMPLETE --}}
                        {{-- ============================================= --}}

                        <template
                            x-if="
                                completed
                            "
                        >

                            <a
                                href="{{ route(
                                    'crew.sops.pages.show',
                                    [
                                        $sop,
                                        $nextPage
                                    ]
                                ) }}"

                                class="
                                    px-4
                                    sm:px-5
                                    py-3

                                    rounded-xl

                                    bg-gradient-to-r
                                    from-[#8F348E]
                                    to-[#DF3C95]

                                    text-white

                                    text-sm
                                    font-semibold

                                    hover:opacity-90

                                    transition
                                "
                            >
                                Selanjutnya →
                            </a>

                        </template>



                    {{-- ================================================= --}}
                    {{-- LAST PAGE --}}
                    {{-- ================================================= --}}

                    @else


                        {{-- ============================================= --}}
                        {{-- LAST PAGE NOT COMPLETED --}}
                        {{-- ============================================= --}}

                        <template
                            x-if="
                                !completed
                            "
                        >

                            <button
                                type="button"

                                disabled

                                class="
                                    px-5
                                    py-3

                                    rounded-xl

                                    bg-gray-200
                                    text-gray-400

                                    text-sm
                                    font-semibold

                                    cursor-not-allowed
                                "
                            >

                                <span
                                    x-show="
                                        remaining > 0
                                    "
                                >
                                    Tunggu

                                    <span
                                        x-text="
                                            remaining
                                        "
                                    ></span>

                                    detik
                                </span>


                                <span
                                    x-show="
                                        remaining <= 0
                                        &&
                                        !scrollReached
                                    "
                                >
                                    Scroll sampai bawah
                                </span>


                                <span
                                    x-show="
                                        saving
                                    "
                                >
                                    Menyimpan...
                                </span>


                                <span
                                    x-show="
                                        remaining <= 0
                                        &&
                                        scrollReached
                                        &&
                                        !saving
                                    "
                                >
                                    Menyelesaikan...
                                </span>

                            </button>

                        </template>



                        {{-- ============================================= --}}
                        {{-- LAST PAGE COMPLETED --}}
                        {{-- ============================================= --}}

                        <template
                            x-if="
                                completed
                            "
                        >

                            <a
                                href="{{ route(
                                    'crew.sops.show',
                                    $sop
                                ) }}"

                                class="
                                    px-5
                                    py-3

                                    rounded-xl

                                    bg-green-600
                                    text-white

                                    text-sm
                                    font-semibold

                                    hover:bg-green-700

                                    transition
                                "
                            >
                                Selesai Membaca ✓
                            </a>

                        </template>

                    @endif

                </div>

            </main>

        </div>

    </div>



    {{-- ================================================================ --}}
    {{-- CONTENT PROTECTION --}}
    {{-- ================================================================ --}}

    <style>

        /*
        |--------------------------------------------------------------------------
        | PRINT
        |--------------------------------------------------------------------------
        */

        @media print {

            html,
            body {

                display: none !important;

                visibility: hidden !important;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        img {

            -webkit-user-drag:
                none;

            user-drag:
                none;

            -webkit-user-select:
                none;

            user-select:
                none;

        }


        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .sop-content {

            -webkit-user-select:
                none;

            user-select:
                none;

        }

    </style>



    {{-- ================================================================ --}}
    {{-- BASIC SHORTCUT PROTECTION --}}
    {{-- ================================================================ --}}

    <script>

        document.addEventListener(
            'keydown',
            function (event) {

                /*
                |--------------------------------------------------------------------------
                | CTRL SHORTCUT
                |--------------------------------------------------------------------------
                */

                if (
                    event.ctrlKey
                    &&
                    [
                        'p',
                        's',
                        'u',
                        'c',
                        'x'
                    ].includes(
                        event.key.toLowerCase()
                    )
                ) {

                    event.preventDefault();

                    return false;
                }


                /*
                |--------------------------------------------------------------------------
                | F12
                |--------------------------------------------------------------------------
                */

                if (
                    event.key === 'F12'
                ) {

                    event.preventDefault();

                    return false;
                }


                /*
                |--------------------------------------------------------------------------
                | CTRL + SHIFT + I/J/C
                |--------------------------------------------------------------------------
                */

                if (
                    event.ctrlKey
                    &&
                    event.shiftKey
                    &&
                    [
                        'i',
                        'j',
                        'c'
                    ].includes(
                        event.key.toLowerCase()
                    )
                ) {

                    event.preventDefault();

                    return false;
                }

            }
        );

    </script>

</x-layouts.crew>
