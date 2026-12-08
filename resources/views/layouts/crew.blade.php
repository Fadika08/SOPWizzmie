@props([
    'title' => 'SOP Crew',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#8F348E">

    <title>{{ $title }} | SOP Wizzmie</title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-[#F7F7F9] text-gray-800 antialiased">
    @php
        $user = auth()->user();

        $dashboardActive = request()->routeIs('crew.dashboard');
        $sopsActive = request()->routeIs('crew.sops.*', 'crew.learning.continue');
        $quizzesActive = request()->routeIs('crew.quizzes.index', 'crew.quizzes.show', 'crew.quizzes.submit');
        $reviewsActive = request()->routeIs('crew.reviews.*', 'crew.quizzes.review');
        $videosActive = request()->routeIs('crew.videos.*');

        $navBase =
            'flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors duration-150 whitespace-nowrap';
        $navActive = 'bg-purple-50 text-[#8F348E]';
        $navInactive = 'text-gray-600 hover:bg-gray-50 hover:text-[#8F348E]';
        $mobileNavBase = 'flex items-center rounded-xl px-4 py-3 text-sm font-semibold transition-colors duration-150';
    @endphp

    <div x-data="{ mobileMenu: false }" class="min-h-screen">
        {{-- Header --}}
        <header class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-[1500px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                {{-- Brand --}}
                <a href="{{ route('crew.dashboard') }}"
                    class="flex shrink-0 items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2"
                    aria-label="SOP Wizzmie - Dashboard Crew">
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#8F348E] to-[#DF3C95] text-sm font-bold text-white shadow-sm">
                        SOP
                    </span>

                    <span>
                        <span class="block font-bold leading-tight text-gray-800">SOP Wizzmie</span>
                        <span class="mt-0.5 block text-[11px] leading-tight text-gray-400">Crew Learning</span>
                    </span>
                </a>

                {{-- Desktop navigation --}}
                <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                    <a href="{{ route('crew.dashboard') }}" @class([
                        $navBase,
                        $navActive => $dashboardActive,
                        $navInactive => !$dashboardActive,
                    ])
                        @if ($dashboardActive) aria-current="page" @endif>Dashboard</a>

                    <a href="{{ route('crew.sops.index') }}" @class([
                        $navBase,
                        $navActive => $sopsActive,
                        $navInactive => !$sopsActive,
                    ])
                        @if ($sopsActive) aria-current="page" @endif>SOP Saya</a>

                    <a href="{{ route('crew.quizzes.index') }}" @class([
                        $navBase,
                        $navActive => $quizzesActive,
                        $navInactive => !$quizzesActive,
                    ])
                        @if ($quizzesActive) aria-current="page" @endif>Soal / Quiz</a>

                    <a href="{{ route('crew.reviews.index') }}" @class([
                        $navBase,
                        $navActive => $reviewsActive,
                        $navInactive => !$reviewsActive,
                    ])
                        @if ($reviewsActive) aria-current="page" @endif>Review Quiz</a>

                    <a href="{{ route('crew.videos.index') }}" @class([
                        $navBase,
                        $navActive => $videosActive,
                        $navInactive => !$videosActive,
                    ])
                        @if ($videosActive) aria-current="page" @endif>Video SOP</a>
                </nav>

                {{-- User details and actions --}}
                <div class="flex shrink-0 items-center gap-3">
                    <div class="hidden min-w-0 text-right sm:block">
                        <p class="max-w-44 truncate text-sm font-semibold text-gray-800">
                            {{ $user?->name ?? 'Crew' }}
                        </p>
                        <p class="mt-0.5 max-w-44 truncate text-xs text-gray-400">
                            {{ $user?->employee_code ?: 'Crew Wizzmie' }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button type="submit"
                            class="rounded-xl border border-gray-200 px-3.5 py-2.5 text-xs font-semibold text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2">
                            Logout
                        </button>
                    </form>

                    {{-- Mobile menu button --}}
                    <button type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-lg text-gray-600 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#8F348E] focus:ring-offset-2 lg:hidden"
                        @click="mobileMenu = !mobileMenu" x-bind:aria-expanded="mobileMenu.toString()"
                        aria-controls="crew-mobile-menu" aria-label="Buka atau tutup menu navigasi">
                        <span x-show="!mobileMenu" aria-hidden="true">☰</span>
                        <span x-show="mobileMenu" x-cloak aria-hidden="true">✕</span>
                    </button>
                </div>
            </div>

            {{-- Mobile navigation --}}
            <div id="crew-mobile-menu" x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                class="border-t border-gray-200 bg-white px-4 py-4 sm:px-6 lg:hidden">
                <nav class="space-y-2" aria-label="Navigasi mobile">
                    <a href="{{ route('crew.dashboard') }}" @class([
                        $mobileNavBase,
                        $navActive => $dashboardActive,
                        $navInactive => !$dashboardActive,
                    ])
                        @if ($dashboardActive) aria-current="page" @endif
                        @click="mobileMenu = false">Dashboard</a>

                    <a href="{{ route('crew.sops.index') }}" @class([
                        $mobileNavBase,
                        $navActive => $sopsActive,
                        $navInactive => !$sopsActive,
                    ])
                        @if ($sopsActive) aria-current="page" @endif @click="mobileMenu = false">SOP
                        Saya</a>

                    <a href="{{ route('crew.quizzes.index') }}" @class([
                        $mobileNavBase,
                        $navActive => $quizzesActive,
                        $navInactive => !$quizzesActive,
                    ])
                        @if ($quizzesActive) aria-current="page" @endif @click="mobileMenu = false">Soal /
                        Quiz</a>

                    <a href="{{ route('crew.reviews.index') }}" @class([
                        $mobileNavBase,
                        $navActive => $reviewsActive,
                        $navInactive => !$reviewsActive,
                    ])
                        @if ($reviewsActive) aria-current="page" @endif @click="mobileMenu = false">Review
                        Quiz</a>

                    <a href="{{ route('crew.videos.index') }}" @class([
                        $mobileNavBase,
                        $navActive => $videosActive,
                        $navInactive => !$videosActive,
                    ])
                        @if ($videosActive) aria-current="page" @endif @click="mobileMenu = false">Video
                        SOP</a>

                    <div class="my-3 border-t border-gray-100"></div>

                    <div class="px-4 py-2 sm:hidden">
                        <p class="truncate text-sm font-semibold text-gray-800">
                            {{ $user?->name ?? 'Crew' }}
                        </p>
                        <p class="mt-1 truncate text-xs text-gray-400">
                            {{ $user?->employee_code ?: 'Crew Wizzmie' }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300">
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </header>

        {{-- Main content --}}
        <main class="mx-auto w-full max-w-[1500px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('success'))
                <div role="status"
                    class="mb-6 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3.5 text-sm text-green-800">
                    <span class="mt-0.5 font-bold" aria-hidden="true">✓</span>
                    <p class="flex-1 leading-6">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                    class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700">
                    <span class="mt-0.5 font-bold" aria-hidden="true">!</span>
                    <p class="flex-1 leading-6">{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert"
                    class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-700">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>

        @stack('scripts')
    </div>
</body>

</html>
