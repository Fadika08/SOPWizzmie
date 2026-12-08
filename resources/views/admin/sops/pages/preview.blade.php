<x-layouts.admin
    :title="$page->title"
    header="Preview SOP"
>

    <div class="max-w-6xl mx-auto">

        {{-- HEADER --}}
        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm
                p-6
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

                <div>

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
                            mt-1
                        "
                    >
                        {{ $page->title }}
                    </h1>


                    <p
                        class="
                            text-sm
                            text-gray-500
                            mt-1
                        "
                    >
                        {{ $section->title }}

                        •

                        Page {{ $page->sort_order }}

                        •

                        {{ $page->minimum_read_seconds }}
                        detik
                    </p>

                </div>


                <div
                    class="
                        flex
                        gap-3
                    "
                >

                    <a
                        href="{{ route(
                            'admin.sops.show',
                            $sop
                        ) }}"

                        class="
                            px-4
                            py-2
                            border
                            rounded-lg
                        "
                    >
                        Kembali
                    </a>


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
                            px-4
                            py-2
                            rounded-lg

                            bg-[#8F348E]
                            text-white

                            font-semibold
                        "
                    >
                        Edit Page
                    </a>

                </div>

            </div>

        </div>



        {{-- PAGE PREVIEW --}}
        <div
            class="
                bg-gray-200
                rounded-2xl
                p-4
                md:p-8
            "
        >

            @if(
                $page->page_type
                === 'image'
                &&
                $page->page_image
            )

                <div
                    class="
                        bg-white
                        mx-auto

                        shadow-xl

                        max-w-[900px]

                        relative
                    "
                >

                    <img
                        src="{{ asset(
                            'storage/'
                            . $page->page_image
                        ) }}"

                        alt="{{ $page->title }}"

                        class="
                            block
                            w-full
                            h-auto
                        "
                    >

                </div>


            @elseif(
                $page->page_type
                === 'rich_text'
            )

                <div
                    class="
                        bg-white
                        max-w-[900px]
                        mx-auto
                        min-h-[1000px]

                        shadow-xl

                        p-8
                        md:p-12
                    "
                >

                    <div class="sop-content">

                        {!! $page->content !!}

                    </div>

                </div>


            @else

                <div
                    class="
                        bg-white
                        rounded-xl
                        p-10
                        text-center
                        text-gray-500
                    "
                >
                    Konten halaman belum tersedia.
                </div>

            @endif

        </div>

    </div>

</x-layouts.admin>
