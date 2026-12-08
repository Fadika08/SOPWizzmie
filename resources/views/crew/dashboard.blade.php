<x-layouts.crew title="Learning">

    {{-- ============================================================ --}}
    {{-- HEADER --}}
    {{-- ============================================================ --}}

    <section
        class="
            bg-gradient-to-br
            from-[#8F348E]
            to-[#DF3C95]

            rounded-3xl

            p-7
            lg:p-9

            text-white

            mb-6
        ">

        <div
            class="
                flex
                flex-col

                lg:flex-row
                lg:items-center
                lg:justify-between

                gap-6
            ">

            <div>

                <div class="
                        text-sm
                        text-white/70
                    ">
                    Selamat datang
                </div>


                <h1
                    class="
                        text-2xl
                        sm:text-3xl

                        font-bold

                        mt-1
                    ">
                    {{ $user->name }}
                </h1>


                <p
                    class="
                        text-sm
                        text-white/80

                        max-w-xl

                        mt-3

                        leading-relaxed
                    ">
                    Selesaikan seluruh tahapan pembelajaran
                    secara berurutan sampai training selesai.
                </p>

            </div>



            @if ($trainingCompleted)
                <div
                    class="
                        px-5
                        py-3

                        rounded-2xl

                        bg-white
                        text-green-600

                        font-bold
                    ">
                    ✓ Training Selesai
                </div>
            @else
                <div
                    class="
                        px-5
                        py-3

                        rounded-2xl

                        bg-white/10
                        border
                        border-white/20

                        text-sm
                        font-semibold
                    ">
                    Training Berlangsung
                </div>
            @endif

        </div>



        {{-- ======================================================== --}}
        {{-- SOP PROGRESS --}}
        {{-- ======================================================== --}}

        <div class="mt-7">

            <div
                class="
                    flex
                    items-center
                    justify-between

                    text-sm

                    mb-2
                ">

                <span>
                    Progress membaca SOP
                </span>


                <span class="font-bold">
                    {{ $sopPercent }}%
                </span>

            </div>


            <div
                class="
                    h-3

                    rounded-full

                    bg-white/20

                    overflow-hidden
                ">

                <div class="
                        h-full

                        rounded-full

                        bg-white

                        transition-all
                    "
                    style="
                        width:
                        {{ $sopPercent }}%;
                    ">
                </div>

            </div>


            <div
                class="
                    text-xs
                    text-white/70

                    mt-2
                ">
                {{ $completedPages }}
                dari
                {{ $totalPages }}
                halaman SOP selesai
            </div>

        </div>

    </section>



    {{-- ============================================================ --}}
    {{-- LEARNING FLOW --}}
    {{-- ============================================================ --}}

    <section
        class="
            bg-white
            border
            rounded-3xl
            shadow-sm

            p-6
            lg:p-8
        ">

        <div>

            <h2
                class="
                    text-xl
                    font-bold
                    text-gray-800
                ">
                Tahapan Training
            </h2>


            <p
                class="
                    text-sm
                    text-gray-500

                    mt-1
                ">
                Setiap tahapan akan terbuka setelah
                tahapan sebelumnya selesai.
            </p>

        </div>



        {{-- ======================================================== --}}
        {{-- STEPS --}}
        {{-- ======================================================== --}}

        <div
            class="
                grid
                grid-cols-1
                md:grid-cols-2
                xl:grid-cols-4

                gap-4

                mt-6
            ">

            {{-- ==================================================== --}}
            {{-- STEP 1 --}}
            {{-- ==================================================== --}}

            <a href="{{ route('crew.sops.index') }}" aria-label="Buka STEP 1"
                class="block cursor-pointer transition hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2
                    rounded-2xl

                    p-5

                    border-2

                    {{ $allSopsCompleted ? 'border-green-200 bg-green-50' : 'border-[#8F348E] bg-purple-50' }}
                ">

                <div
                    class="
                        flex
                        items-center
                        justify-between
                    ">

                    <div
                        class="
                            w-10
                            h-10

                            rounded-xl

                            flex
                            items-center
                            justify-center

                            font-bold

                            {{ $allSopsCompleted ? 'bg-green-600 text-white' : 'bg-[#8F348E] text-white' }}
                        ">

                        @if ($allSopsCompleted)
                            ✓
                        @else
                            1
                        @endif

                    </div>


                    <div
                        class="
                            text-xs
                            font-bold

                            {{ $allSopsCompleted ? 'text-green-600' : 'text-[#8F348E]' }}
                        ">

                        {{ $allSopsCompleted ? 'SELESAI' : 'BERJALAN' }}

                    </div>

                </div>


                <h3
                    class="
                        font-bold
                        text-gray-800

                        mt-5
                    ">
                    Baca Semua SOP
                </h3>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-2
                    ">
                    Semua SOP dan seluruh halamannya
                    wajib diselesaikan.
                </p>

            </a>



            {{-- ==================================================== --}}
            {{-- STEP 2 VIDEO --}}
            {{-- ==================================================== --}}

            <a @if ($videoUnlocked) href="{{ route('crew.videos.index') }}" @else aria-disabled="true" @endif aria-label="Buka STEP 2 VIDEO"
                class="block transition {{ $videoUnlocked ? 'cursor-pointer hover:shadow-md' : 'cursor-not-allowed' }} focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2
                    rounded-2xl

                    p-5

                    border-2

                    {{ $videoCompleted
                        ? 'border-green-200 bg-green-50'
                        : ($videoUnlocked
                            ? 'border-[#8F348E] bg-purple-50'
                            : 'border-gray-200 bg-gray-50') }}
                ">

                <div
                    class="
                        w-10
                        h-10

                        rounded-xl

                        flex
                        items-center
                        justify-center

                        font-bold

                        {{ $videoCompleted
                            ? 'bg-green-600 text-white'
                            : ($videoUnlocked
                                ? 'bg-[#8F348E] text-white'
                                : 'bg-gray-200 text-gray-400') }}
                    ">

                    @if ($videoCompleted)
                        ✓
                    @elseif($videoUnlocked)
                        2
                    @else
                        🔒
                    @endif

                </div>


                <h3
                    class="
                        font-bold
                        text-gray-800

                        mt-5
                    ">
                    Video SOP
                </h3>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-2
                    ">

                    @if (!$videoAvailable)
                        Video belum tersedia.
                    @elseif (!$videoUnlocked)
                        Selesaikan seluruh SOP terlebih dahulu.
                    @elseif($videoCompleted)
                        Video telah selesai ditonton.
                    @else
                        Tonton seluruh video sebelum mengerjakan Quiz.
                    @endif

                </p>

            </a>



            {{-- ==================================================== --}}
            {{-- STEP 3 QUIZ --}}
            {{-- ==================================================== --}}

            <a @if ($quizUnlocked) href="{{ route('crew.quizzes.index') }}" @else aria-disabled="true" @endif aria-label="Buka STEP 3 QUIZ"
                class="block transition {{ $quizUnlocked ? 'cursor-pointer hover:shadow-md' : 'cursor-not-allowed' }} focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2
                    rounded-2xl

                    p-5

                    border-2

                    {{ $quizCompleted
                        ? 'border-green-200 bg-green-50'
                        : ($quizUnlocked
                            ? 'border-[#8F348E] bg-purple-50'
                            : 'border-gray-200 bg-gray-50') }}
                ">

                <div
                    class="
                        flex
                        items-center
                        justify-between
                    ">

                    <div
                        class="
                            w-10
                            h-10

                            rounded-xl

                            flex
                            items-center
                            justify-center

                            font-bold

                            {{ $quizCompleted
                                ? 'bg-green-600 text-white'
                                : ($quizUnlocked
                                    ? 'bg-[#8F348E] text-white'
                                    : 'bg-gray-200 text-gray-400') }}
                        ">

                        @if ($quizCompleted)
                            ✓
                        @elseif($quizUnlocked)
                            3
                        @else
                            🔒
                        @endif

                    </div>

                </div>


                <h3
                    class="
                        font-bold
                        text-gray-800

                        mt-5
                    ">
                    Quiz
                </h3>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-2
                    ">

                    @if (!$quizAvailable)
                        Quiz belum tersedia.
                    @elseif (!$quizUnlocked)
                        Selesaikan seluruh video SOP terlebih dahulu.
                    @elseif($quizCompleted)
                        Quiz telah diselesaikan.
                    @else
                        Quiz sudah dapat dikerjakan.
                    @endif

                </p>

            </a>



            {{-- ==================================================== --}}
            {{-- STEP 4 REVIEW --}}
            {{-- ==================================================== --}}

            <a @if ($reviewUnlocked) href="{{ route('crew.reviews.index') }}" @else aria-disabled="true" @endif aria-label="Buka STEP 4 REVIEW"
                class="block transition {{ $reviewUnlocked ? 'cursor-pointer hover:shadow-md' : 'cursor-not-allowed' }} focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2
                    rounded-2xl

                    p-5

                    border-2

                    {{ $reviewCompleted
                        ? 'border-green-200 bg-green-50'
                        : ($reviewUnlocked
                            ? 'border-[#8F348E] bg-purple-50'
                            : 'border-gray-200 bg-gray-50') }}
                ">

                <div
                    class="
                        w-10
                        h-10

                        rounded-xl

                        flex
                        items-center
                        justify-center

                        font-bold

                        {{ $reviewCompleted
                            ? 'bg-green-600 text-white'
                            : ($reviewUnlocked
                                ? 'bg-[#8F348E] text-white'
                                : 'bg-gray-200 text-gray-400') }}
                    ">

                    @if ($reviewCompleted)
                        ✓
                    @elseif($reviewUnlocked)
                        4
                    @else
                        🔒
                    @endif

                </div>


                <h3
                    class="
                        font-bold
                        text-gray-800

                        mt-5
                    ">
                    Review Quiz
                </h3>


                <p
                    class="
                        text-sm
                        text-gray-500

                        mt-2
                    ">

                    @if (!$reviewUnlocked)
                        Kumpulkan semua Quiz terlebih dahulu.
                    @elseif($reviewCompleted)
                        Review telah selesai.
                    @else
                        Lihat hasil dan pembahasan Quiz.
                    @endif

                </p>

            </a>

        </div>



        {{-- ======================================================== --}}
        {{-- PRIMARY ACTION --}}
        {{-- ======================================================== --}}

        @if (!$allSopsCompleted && $nextLearningPage)

            @php

                $nextSop = $sops->first(
                    fn($item) => $item->sections
                        ->flatMap(fn($section) => $section->pages)
                        ->contains('id', $nextLearningPage->id),
                );

            @endphp


            @if ($nextSop)
                <a href="{{ route('crew.sops.pages.show', [$nextSop, $nextLearningPage]) }}"
                    class="
                        flex
                        items-center
                        justify-center

                        w-full

                        mt-7

                        px-6
                        py-4

                        rounded-2xl

                        bg-gradient-to-r
                        from-[#8F348E]
                        to-[#DF3C95]

                        text-white

                        font-bold

                        hover:opacity-90

                        transition
                    ">
                    Lanjutkan Membaca SOP →
                </a>
            @endif
        @elseif($videoUnlocked && !$videoCompleted)
            <a href="{{ route('crew.videos.index') }}" class="block mt-7 rounded-2xl bg-purple-50 p-4 text-center font-semibold text-[#8F348E] hover:bg-purple-100">
                Lanjutkan ke Video SOP →
            </a>
        @elseif($quizUnlocked && !$quizCompleted)
            <a href="{{ route('crew.quizzes.index') }}" class="block mt-7 rounded-2xl bg-purple-50 p-4 text-center font-semibold text-[#8F348E] hover:bg-purple-100">
                Lanjutkan ke Quiz →
            </a>
        @elseif($reviewUnlocked && !$reviewCompleted)
            <a href="{{ route('crew.reviews.index') }}" class="block mt-7 rounded-2xl bg-purple-50 p-4 text-center font-semibold text-[#8F348E] hover:bg-purple-100">
                Buka Review Quiz →
            </a>
        @elseif($trainingCompleted)
            <div
                class="
                    mt-7

                    p-5

                    rounded-2xl

                    bg-green-50
                    text-green-700

                    text-center
                    font-bold
                ">
                ✓ Seluruh training telah selesai.
            </div>

        @endif

    </section>



    {{-- ============================================================ --}}
    {{-- SOP LIST --}}
    {{-- ============================================================ --}}

    <section
        class="
            bg-white
            border
            rounded-3xl
            shadow-sm

            p-6
            lg:p-8

            mt-6
        ">

        <div
            class="
                flex
                items-center
                justify-between

                gap-3

                mb-5
            ">

            <div>

                <h2
                    class="
                        text-lg
                        font-bold
                        text-gray-800
                    ">
                    SOP Wajib
                </h2>


                <p
                    class="
                        text-sm
                        text-gray-500
                        mt-1
                    ">
                    Selesaikan seluruh SOP berikut.
                </p>

            </div>


            <div
                class="
                    text-sm
                    font-bold
                    text-[#8F348E]
                ">
                {{ $sopProgress->where('completed', true)->count() }}

                /

                {{ $sopProgress->count() }}
            </div>

        </div>



        <div class="space-y-3">

            @foreach ($sopProgress as $item)
                <div
                    class="
                        p-4

                        rounded-2xl
                        border

                        flex
                        flex-col

                        sm:flex-row
                        sm:items-center
                        sm:justify-between

                        gap-4

                        {{ $item['completed'] ? 'bg-green-50 border-green-100' : 'bg-white' }}
                    ">

                    <div
                        class="
                            flex
                            items-center
                            gap-4

                            min-w-0
                        ">

                        <div
                            class="
                                w-11
                                h-11

                                flex-shrink-0

                                rounded-xl

                                flex
                                items-center
                                justify-center

                                font-bold

                                {{ $item['completed'] ? 'bg-green-600 text-white' : 'bg-purple-100 text-[#8F348E]' }}
                            ">

                            @if ($item['completed'])
                                ✓
                            @else
                                {{ $loop->iteration }}
                            @endif

                        </div>



                        <div class="min-w-0">

                            <div
                                class="
                                    font-semibold
                                    text-gray-800

                                    truncate
                                ">
                                {{ $item['sop']->title }}
                            </div>


                            <div
                                class="
                                    text-xs
                                    text-gray-500

                                    mt-1
                                ">

                                {{ $item['completed_pages'] }}

                                /

                                {{ $item['total_pages'] }}

                                halaman

                                •

                                {{ $item['percent'] }}%

                            </div>

                        </div>

                    </div>



                    @if ($item['completed'])
                        <span
                            class="
                                text-sm
                                font-bold
                                text-green-600
                            ">
                            Selesai
                        </span>
                    @elseif($item['next_page'])
                        <a href="{{ route('crew.sops.pages.show', [$item['sop'], $item['next_page']]) }}"
                            class="
                                px-4
                                py-2.5

                                rounded-xl

                                bg-[#8F348E]
                                text-white

                                text-sm
                                font-semibold
                            ">
                            Lanjutkan →
                        </a>
                    @endif

                </div>
            @endforeach

        </div>

    </section>

</x-layouts.crew>
