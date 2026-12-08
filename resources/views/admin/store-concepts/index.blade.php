<x-layouts.admin
    title="Store Concept"
    header="Store Concept"
>

    <div
        class="
            flex
            justify-between
            items-center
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
                Store Concept
            </h1>

            <p class="text-gray-500 mt-1">

                Kelola kategori konsep outlet.

            </p>

        </div>


        <a
            href="{{
                route(
                    'admin.store-concepts.create'
                )
            }}"

            class="btn-primary"
        >
            + Tambah Concept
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

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="p-4 text-left">
                            Code
                        </th>

                        <th class="p-4 text-left">
                            Name
                        </th>

                        <th class="p-4 text-left">
                            Outlet
                        </th>

                        <th class="p-4 text-left">
                            Status
                        </th>

                        <th class="p-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                @forelse(
                    $concepts
                    as $concept
                )

                    <tr>

                        <td class="p-4">

                            <span
                                class="
                                    font-semibold
                                    text-[#8F348E]
                                "
                            >
                                {{ $concept->code }}
                            </span>

                        </td>


                        <td class="p-4">

                            {{ $concept->name }}

                        </td>


                        <td class="p-4">

                            {{ $concept->stores_count }}

                        </td>


                        <td class="p-4">

                            @if($concept->is_active)

                                <span
                                    class="
                                        text-green-600
                                        font-medium
                                    "
                                >
                                    Active
                                </span>

                            @else

                                <span
                                    class="
                                        text-red-500
                                    "
                                >
                                    Inactive
                                </span>

                            @endif

                        </td>


                        <td class="p-4">

                            <x-admin.action-buttons

                                :edit-url="
                                    route(
                                        'admin.store-concepts.edit',
                                        $concept
                                    )
                                "

                                :delete-url="
                                    route(
                                        'admin.store-concepts.destroy',
                                        $concept
                                    )
                                "

                                delete-message="Yakin ingin menghapus Store Concept ini?"

                            />

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="
                                p-10
                                text-center
                                text-gray-500
                            "
                        >
                            Belum ada Store Concept.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        <div class="p-5">

            {{ $concepts->links() }}

        </div>

    </div>

</x-layouts.admin>
