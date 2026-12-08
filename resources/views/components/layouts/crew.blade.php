@props([
    'title' => 'SOP Crew',
])

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $title }}
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="
        bg-[#F7F7F9]
        text-gray-800
        min-h-screen
    ">

    <div x-data="{
        mobileMenu: false
    }" class="min-h-screen">

        {{-- ============================================================ --}}
        {{-- HEADER --}}
        {{-- ============================================================ --}}

        <header
            class="
                sticky
                top-0
                z-40

                bg-white/95
                backdrop-blur

                border-b
            ">

            <div
                class="
                    max-w-[1500px]
                    mx-auto

                    px-4
                    sm:px-6
                    lg:px-8

                    h-16

                    flex
                    items-center
                    justify-between
                ">

                {{-- BRAND --}}
                <div
                    class="
                        flex
                        items-center
                        gap-3
                    ">

                    <div
                        class="
                            w-10
                            h-10

                            rounded-xl

                            bg-gradient-to-br
                            from-[#8F348E]
                            to-[#DF3C95]

                            flex
                            items-center
                            justify-center

                            text-white
                            font-bold
                        ">
                        SOP
                    </div>


                    <div>

                        <div
                            class="
                                font-bold
                                text-gray-800
                            ">
                            SOP Wizzmie
                        </div>

                        <div
                            class="
                                text-[11px]
                                text-gray-400
                            ">
                            Crew Learning
                        </div>

                    </div>

                </div>



                {{-- DESKTOP NAV --}}
                <nav
                    class="
                        hidden
                        md:flex
                        items-center
                        gap-2
                    ">

                    <a href="{{ route('crew.dashboard') }}"
                        class="
                            px-4
                            py-2
                            rounded-lg

                            text-sm
                            font-semibold

                            {{ request()->routeIs('crew.dashboard') ? 'bg-purple-50 text-[#8F348E]' : 'text-gray-500 hover:bg-gray-50' }}
                        ">
                        Dashboard
                    </a>


                    <a href="{{ route('crew.sops.index') }}"
                        class="
                            px-4
                            py-2
                            rounded-lg

                            text-sm
                            font-semibold

                            {{ request()->routeIs('crew.sops.*') ? 'bg-purple-50 text-[#8F348E]' : 'text-gray-500 hover:bg-gray-50' }}
                        ">
                        SOP Saya
                    </a>

                </nav>



                {{-- USER --}}
                <div
                    class="
                        flex
                        items-center
                        gap-3
                    ">

                    <div
                        class="
                            hidden
                            sm:block
                            text-right
                        ">

                        <div
                            class="
                                text-sm
                                font-semibold
                            ">
                            {{ auth()->user()->name }}
                        </div>

                        <div
                            class="
                                text-xs
                                text-gray-400
                            ">
                            {{ auth()->user()->employee_code }}
                        </div>

                    </div>


                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">

                        @csrf

                        <button type="submit"
                            class="
                                px-3
                                py-2

                                rounded-lg

                                border

                                text-xs
                                font-semibold
                                text-gray-600

                                hover:bg-gray-50
                            ">
                            Logout
                        </button>

                    </form>


                    <button type="button"
                        @click="
                            mobileMenu =
                            !mobileMenu
                        "
                        class="
                            md:hidden

                            w-10
                            h-10

                            rounded-lg
                            border

                            flex
                            items-center
                            justify-center
                        ">
                        ☰
                    </button>

                </div>

            </div>



            {{-- MOBILE --}}
            <div x-show="mobileMenu" x-transition
                class="
                    md:hidden
                    border-t
                    bg-white
                    px-4
                    py-4
                ">

                <div class="space-y-2">

                    <a href="{{ route('crew.dashboard') }}"
                        class="
                            block
                            px-4
                            py-3
                            rounded-lg
                            bg-gray-50
                            font-medium
                        ">
                        Dashboard
                    </a>


                    <a href="{{ route('crew.sops.index') }}"
                        class="
                            block
                            px-4
                            py-3
                            rounded-lg
                            bg-gray-50
                            font-medium
                        ">
                        SOP Saya
                    </a>


                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                            class="
                                w-full
                                text-left

                                px-4
                                py-3

                                rounded-lg

                                bg-red-50
                                text-red-600

                                font-medium
                            ">
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </header>



        {{-- ============================================================ --}}
        {{-- MAIN --}}
        {{-- ============================================================ --}}

        <main
            class="
                max-w-[1500px]
                mx-auto

                px-4
                sm:px-6
                lg:px-8

                py-7
            ">

            @if (session('success'))
                <div
                    class="
                        mb-6
                        p-4

                        rounded-xl

                        bg-green-50
                        border
                        border-green-200

                        text-green-700
                    ">
                    {{ session('success') }}
                </div>
            @endif


            {{ $slot }}

        </main>

    </div>

</body>

</html>
