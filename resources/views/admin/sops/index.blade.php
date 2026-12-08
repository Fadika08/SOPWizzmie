<x-layouts.admin
    title="SOP Management"
    header="SOP Management"
>

    <div
        class="
            flex
            flex-col
            md:flex-row
            md:items-center
            md:justify-between
            gap-4
            mb-6
        "
    >

        <div>

            <h1
                class="
                    text-2xl
                    font-bold
                "
            >
                SOP Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola seluruh konten SOP perusahaan.
            </p>

        </div>


        <a
            href="{{ route('admin.sops.create') }}"
            class="btn-primary"
        >
            + Tambah SOP
        </a>

    </div>


    <div
        class="
            bg-white
            rounded-2xl
            border
            shadow-sm
            overflow-hidden
        "
    >

        <div class="p-5 border-b">

            <form method="GET">

                <input
                    type="text"
                    name="search"

                    value="{{
                        request('search')
                    }}"

                    placeholder="Cari SOP..."

                    class="
                        form-input-sop
                        max-w-md
                    "
                >

            </form>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-5 py-4 text-left">
                            SOP
                        </th>

                        <th class="px-5 py-4 text-left">
                            Version
                        </th>

                        <th class="px-5 py-4 text-left">
                            Audience
                        </th>

                        <th class="px-5 py-4 text-left">
                            Section
                        </th>

                        <th class="px-5 py-4 text-left">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                @forelse($sops as $sop)

                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4">

                            <div
                                class="
                                    flex
                                    items-center
                                    gap-4
                                "
                            >

                                @if($sop->thumbnail)

                                    <img
                                        src="{{
                                            asset(
                                                'storage/'
                                                .$sop->thumbnail
                                            )
                                        }}"

                                        class="
                                            w-16
                                            h-12
                                            rounded-lg
                                            object-cover
                                        "
                                    >

                                @else

                                    <div
                                        class="
                                            w-16
                                            h-12
                                            rounded-lg

                                            bg-purple-100

                                            flex
                                            items-center
                                            justify-center

                                            text-[#8F348E]
                                            font-bold
                                        "
                                    >
                                        SOP
                                    </div>

                                @endif


                                <div>

                                    <div class="font-semibold">

                                        {{ $sop->title }}

                                    </div>

                                    <div
                                        class="
                                            text-xs
                                            text-gray-500
                                        "
                                    >
                                        {{ $sop->code }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <td class="px-5 py-4">

                            v{{ $sop->version }}

                        </td>


                        <td class="px-5 py-4">

                            <div
                                class="
                                    flex
                                    flex-wrap
                                    gap-1
                                "
                            >

                                @foreach(
                                    $sop->audiences
                                    as $audience
                                )

                                    <span
                                        class="
                                            text-xs
                                            px-2
                                            py-1

                                            bg-purple-50
                                            text-[#8F348E]

                                            rounded-lg
                                        "
                                    >

                                        {{
                                            $audience
                                                ->storeConcept
                                                ->name
                                        }}

                                        /

                                        {{
                                            $audience
                                                ->crewDivision
                                                ->name
                                        }}

                                    </span>

                                @endforeach

                            </div>

                        </td>


                        <td class="px-5 py-4">

                            {{ $sop->sections_count }}

                        </td>


                        <td class="px-5 py-4">

                            @if(
                                $sop->status
                                === 'published'
                            )

                                <span
                                    class="
                                        px-3
                                        py-1
                                        text-xs
                                        rounded-full

                                        bg-green-100
                                        text-green-700
                                    "
                                >
                                    Published
                                </span>

                            @else

                                <span
                                    class="
                                        px-3
                                        py-1
                                        text-xs
                                        rounded-full

                                        bg-orange-100
                                        text-orange-700
                                    "
                                >
                                    Draft
                                </span>

                            @endif

                        </td>


                <td
                    class="
                        px-5
                        py-4
                        text-right
                    "
                >

                    <x-admin.action-buttons

                        :show-url="
                            route(
                                'admin.sops.show',
                                $sop
                            )
                        "

                        show-label="Manage"

                        :edit-url="
                            route(
                                'admin.sops.edit',
                                $sop
                            )
                        "

                        :delete-url="
                            route(
                                'admin.sops.destroy',
                                $sop
                            )
                        "

                        delete-message="Yakin ingin menghapus SOP ini? Section dan seluruh Page di dalam SOP juga akan terhapus."

                    />

                </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="
                                text-center
                                py-12
                                text-gray-500
                            "
                        >
                            Belum ada SOP.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        <div class="p-5">

            {{ $sops->links() }}

        </div>

    </div>

</x-layouts.admin>
