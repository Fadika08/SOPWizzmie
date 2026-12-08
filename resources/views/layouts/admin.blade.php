@props([
    'title' => 'Admin SOP',
    'header' => 'Dashboard',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>{{ $title }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-[#f7f7f9]">

<div
    x-data="{ sidebarOpen: false }"
    class="min-h-screen"
>

    {{-- MOBILE OVERLAY --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="
            fixed
            inset-0
            bg-black/40
            z-40
            lg:hidden
        "
    ></div>


    {{-- SIDEBAR --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="
            fixed
            top-0
            left-0
            z-50

            w-72
            h-screen

            bg-[#8F348E]
            text-white

            transition-transform
            duration-300

            lg:translate-x-0
            overflow-y-auto
        "
    >

        {{-- BRAND --}}
        <div class="px-6 py-7">

            <div class="text-2xl font-bold">
                WIZZ SOP
            </div>

            <div class="text-sm text-white/70 mt-1">
                Management System
            </div>

        </div>


        {{-- MENU --}}
        <nav class="px-4 pb-10">

            <div
                class="
                    text-xs
                    uppercase
                    tracking-wider
                    text-white/50
                    px-3
                    mb-2
                "
            >
                Overview
            </div>


            {{-- DASHBOARD --}}
            <a
                href="{{ route('admin.dashboard') }}"
                class="
                    flex
                    items-center
                    px-4
                    py-3
                    rounded-xl
                    mb-1
                    transition

                    {{ request()->routeIs('admin.dashboard')
                        ? 'bg-white text-[#8F348E] font-semibold'
                        : 'hover:bg-white/10'
                    }}
                "
            >
                Dashboard
            </a>


            {{-- ORGANIZATION --}}
            <div
                class="
                    text-xs
                    uppercase
                    tracking-wider
                    text-white/50
                    px-3
                    mt-7
                    mb-2
                "
            >
                Organization
            </div>


            {{-- USERS --}}
            <a
                href="{{ route('admin.users.index') }}"
                class="
                    block
                    px-4
                    py-3
                    rounded-xl
                    mb-1
                    transition

                    {{ request()->routeIs('admin.users.*')
                        ? 'bg-white text-[#8F348E] font-semibold'
                        : 'hover:bg-white/10'
                    }}
                "
            >
                User Management
            </a>


            {{-- STORES --}}
            <a
                href="{{ route('admin.stores.index') }}"
                class="
                    block
                    px-4
                    py-3
                    rounded-xl
                    mb-1
                    transition

                    {{ request()->routeIs('admin.stores.*')
                        ? 'bg-white text-[#8F348E] font-semibold'
                        : 'hover:bg-white/10'
                    }}
                "
            >
                Store Management
            </a>


            {{-- STORE CONCEPT --}}
            <a
                href="{{ route('admin.store-concepts.index') }}"
                class="
                    block
                    px-4
                    py-3
                    rounded-xl
                    mb-1
                    transition

                    {{ request()->routeIs('admin.store-concepts.*')
                        ? 'bg-white text-[#8F348E] font-semibold'
                        : 'hover:bg-white/10'
                    }}
                "
            >
                Store Concept
            </a>


            {{-- CREW DIVISION --}}
            <a
                href="{{ route('admin.crew-divisions.index') }}"
                class="
                    block
                    px-4
                    py-3
                    rounded-xl
                    mb-1
                    transition

                    {{ request()->routeIs('admin.crew-divisions.*')
                        ? 'bg-white text-[#8F348E] font-semibold'
                        : 'hover:bg-white/10'
                    }}
                "
            >
                Crew Division
            </a>


            {{-- SOP CONTENT --}}
            <div
                class="
                    text-xs
                    uppercase
                    tracking-wider
                    text-white/50
                    px-3
                    mt-7
                    mb-2
                "
            >
                SOP Content
            </div>


            <a
                href="{{ route('admin.sops.index') }}"
                class="
                    block
                    px-4
                    py-3
                    rounded-xl
                    mb-1

                    {{
                        request()->routeIs('admin.sops.*')
                            ? 'bg-white text-[#8F348E] font-semibold'
                            : 'hover:bg-white/10'
                    }}
                "
            >
                SOP Management
            </a>


            <div
                class="
                    px-4
                    py-3
                    text-white/40
                "
            >
                Quiz Management
            </div>


            <div
                class="
                    px-4
                    py-3
                    text-white/40
                "
            >
                Video Management
            </div>

        </nav>

    </aside>


    {{-- MAIN --}}
    <div class="lg:ml-72">

        {{-- HEADER --}}
        <header
            class="
                sticky
                top-0
                z-30

                bg-white
                border-b
                border-gray-200
            "
        >

            <div
                class="
                    h-20
                    px-5
                    lg:px-8

                    flex
                    items-center
                    justify-between
                "
            >

                {{-- LEFT HEADER --}}
                <div class="flex items-center gap-4">

                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="
                            lg:hidden
                            w-10
                            h-10
                            border
                            rounded-lg

                            flex
                            items-center
                            justify-center
                        "
                    >
                        ☰
                    </button>


                    <div
                        class="
                            text-xl
                            font-semibold
                            text-gray-800
                        "
                    >
                        {{ $header }}
                    </div>

                </div>


                {{-- USER DROPDOWN --}}
                <div
                    x-data="{ open: false }"
                    class="relative"
                >

                    <button
                        type="button"
                        @click="open = !open"
                        class="
                            flex
                            items-center
                            gap-3
                        "
                    >

                        {{-- AVATAR --}}
                        <div
                            class="
                                w-10
                                h-10
                                rounded-full

                                bg-[#DF3C95]
                                text-white

                                flex
                                items-center
                                justify-center

                                font-semibold
                            "
                        >
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>


                        {{-- USER INFO --}}
                        <div class="hidden md:block text-left">

                            <div
                                class="
                                    text-sm
                                    font-semibold
                                    text-gray-800
                                "
                            >
                                {{ auth()->user()->name }}
                            </div>

                            <div
                                class="
                                    text-xs
                                    text-gray-500
                                "
                            >
                                Administrator
                            </div>

                        </div>

                    </button>


                    {{-- DROPDOWN --}}
                    <div
                        x-cloak
                        x-show="open"
                        @click.outside="open = false"
                        x-transition

                        class="
                            absolute
                            right-0
                            mt-3

                            w-48

                            bg-white

                            rounded-xl
                            shadow-xl
                            border

                            p-2
                        "
                    >

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="
                                    w-full
                                    text-left

                                    px-4
                                    py-2

                                    text-sm

                                    rounded-lg

                                    hover:bg-red-50
                                    text-red-600
                                "
                            >
                                Logout
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <main class="p-5 lg:p-8">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))

                <div
                    class="
                        mb-6

                        bg-green-50
                        border
                        border-green-200

                        text-green-700

                        px-5
                        py-4

                        rounded-xl
                    "
                >
                    {{ session('success') }}
                </div>

            @endif


            {{-- ERROR MESSAGE --}}
            @if(session('error'))

                <div
                    class="
                        mb-6

                        bg-red-50
                        border
                        border-red-200

                        text-red-700

                        px-5
                        py-4

                        rounded-xl
                    "
                >
                    {{ session('error') }}
                </div>

            @endif

@if($errors->any())

    <div
        class="
            mb-6
            rounded-xl

            border
            border-red-200

            bg-red-50

            px-5
            py-4
        "
    >

        <div
            class="
                font-semibold
                text-red-700
            "
        >
            Data belum dapat disimpan.
        </div>


        <ul
            class="
                list-disc
                ml-5
                mt-2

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
            {{-- PAGE CONTENT --}}
            {{ $slot }}

        </main>

    </div>

</div>

</body>
</html>
