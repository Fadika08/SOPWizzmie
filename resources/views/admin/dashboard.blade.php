<x-layouts.admin
    title="Dashboard Admin"
    header="Dashboard"
>

    <div class="mb-8">

        <h1
            class="
                text-2xl
                lg:text-3xl
                font-bold
                text-gray-800
            "
        >
            Selamat datang,
            {{ auth()->user()->name }}
        </h1>

        <p class="text-gray-500 mt-2">

            Kelola SOP, crew, outlet dan progres
            pembelajaran dari dashboard ini.

        </p>

    </div>


    <div
        class="
            grid

            grid-cols-1
            sm:grid-cols-2
            xl:grid-cols-4

            gap-5
        "
    >

        {{-- USER --}}
        <div
            class="
                bg-white

                rounded-2xl

                border
                border-gray-100

                p-6

                shadow-sm
            "
        >

            <div
                class="
                    text-sm
                    text-gray-500
                "
            >
                Total User
            </div>

            <div
                class="
                    text-3xl
                    font-bold
                    text-[#8F348E]
                    mt-3
                "
            >

                {{ $totalUsers }}

            </div>

        </div>


        {{-- CREW --}}
        <div
            class="
                bg-white
                rounded-2xl
                border
                border-gray-100
                p-6
                shadow-sm
            "
        >

            <div class="text-sm text-gray-500">
                Total Crew
            </div>

            <div
                class="
                    text-3xl
                    font-bold
                    text-[#DF3C95]
                    mt-3
                "
            >

                {{ $totalCrew }}

            </div>

        </div>


        {{-- STORE --}}
        <div
            class="
                bg-white
                rounded-2xl
                border
                border-gray-100
                p-6
                shadow-sm
            "
        >

            <div class="text-sm text-gray-500">
                Total Outlet
            </div>

            <div
                class="
                    text-3xl
                    font-bold
                    text-[#FAAC3F]
                    mt-3
                "
            >

                {{ $totalStores }}

            </div>

        </div>


        {{-- DIVISION --}}
        <div
            class="
                bg-white
                rounded-2xl
                border
                border-gray-100
                p-6
                shadow-sm
            "
        >

            <div class="text-sm text-gray-500">
                Crew Division
            </div>

            <div
                class="
                    text-3xl
                    font-bold
                    text-[#E94025]
                    mt-3
                "
            >

                {{ $totalDivisions }}

            </div>

        </div>

    </div>


    <div
        class="
            grid
            lg:grid-cols-2
            gap-6
            mt-8
        "
    >

        <div
            class="
                bg-white
                rounded-2xl
                p-6
                border
                shadow-sm
            "
        >

            <h2
                class="
                    text-lg
                    font-semibold
                    text-gray-800
                "
            >
                Quick Management
            </h2>


            <div
                class="
                    grid
                    grid-cols-2
                    gap-4
                    mt-5
                "
            >

                <a
                    href="{{ route('admin.users.create') }}"
                    class="
                        p-5
                        rounded-xl
                        bg-purple-50
                        hover:bg-purple-100
                        transition
                    "
                >

                    <div
                        class="
                            font-semibold
                            text-[#8F348E]
                        "
                    >
                        + Tambah Crew
                    </div>

                </a>


                <a
                    href="{{ route('admin.stores.create') }}"
                    class="
                        p-5
                        rounded-xl
                        bg-pink-50
                        hover:bg-pink-100
                        transition
                    "
                >

                    <div
                        class="
                            font-semibold
                            text-[#DF3C95]
                        "
                    >
                        + Tambah Outlet
                    </div>

                </a>

            </div>

        </div>


        <div
            class="
                bg-gradient-to-br
                from-[#8F348E]
                to-[#DF3C95]

                rounded-2xl

                p-7

                text-white
            "
        >

            <div
                class="
                    text-sm
                    text-white/70
                "
            >
                Tahap Sistem
            </div>

            <div
                class="
                    text-2xl
                    font-bold
                    mt-2
                "
            >
                Foundation Setup
            </div>

            <div
                class="
                    text-white/80
                    mt-3
                "
            >
                Management user dan outlet sedang
                dipersiapkan sebelum masuk ke
                SOP Learning Management.
            </div>

        </div>

    </div>

</x-layouts.admin>
