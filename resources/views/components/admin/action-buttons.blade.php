@props([
    'editUrl' => null,
    'deleteUrl' => null,
    'showUrl' => null,
    'showLabel' => 'Detail',
    'deleteMessage' => 'Apakah Anda yakin ingin menghapus data ini?'
])

<div
    class="
        flex
        items-center
        justify-end
        gap-2
    "
>

    @if($showUrl)

        <a
            href="{{ $showUrl }}"

            class="
                inline-flex
                items-center
                justify-center

                px-3
                py-2

                rounded-lg

                bg-blue-50
                text-blue-600

                text-xs
                font-semibold

                hover:bg-blue-100

                transition
            "
        >
            {{ $showLabel }}
        </a>

    @endif


    @if($editUrl)

        <a
            href="{{ $editUrl }}"

            class="
                inline-flex
                items-center
                justify-center

                px-3
                py-2

                rounded-lg

                bg-purple-50
                text-[#8F348E]

                text-xs
                font-semibold

                hover:bg-purple-100

                transition
            "
        >
            Edit
        </a>

    @endif


    @if($deleteUrl)

        <form
            method="POST"
            action="{{ $deleteUrl }}"

            onsubmit="
                return confirm(
                    @js($deleteMessage)
                );
            "
        >

            @csrf
            @method('DELETE')


            <button
                type="submit"

                class="
                    inline-flex
                    items-center
                    justify-center

                    px-3
                    py-2

                    rounded-lg

                    bg-red-50
                    text-[#E94025]

                    text-xs
                    font-semibold

                    hover:bg-red-100

                    transition
                "
            >
                Delete
            </button>

        </form>

    @endif

</div>
