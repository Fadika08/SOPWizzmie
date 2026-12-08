<x-layouts.admin
    title="Store Management"
    header="Store Management"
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

            <h1 class="text-2xl font-bold">
                Store Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola outlet Existing dan
                New Modern Concept.
            </p>

        </div>


        <a
            href="{{ route('admin.stores.create') }}"
            class="btn-primary"
        >
            + Tambah Outlet
        </a>

    </div>


    <div
        class="
            bg-white
            border
            rounded-2xl
            shadow-sm
            overflow-hidden
        "
    >

        <div class="p-5 border-b">

            <form method="GET">

                <input
                    name="search"

                    value="{{ request('search') }}"

                    placeholder="Cari outlet..."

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

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Code
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Outlet
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Concept
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            City
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Status
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-right
                            "
                        >
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                @forelse($stores as $store)

                    <tr>

                        <td class="px-5 py-4">

                            <span
                                class="
                                    font-semibold
                                    text-[#8F348E]
                                "
                            >
                                {{ $store->code }}
                            </span>

                        </td>


                        <td class="px-5 py-4">

                            {{ $store->name }}

                        </td>


                        <td class="px-5 py-4">

                            {{ $store->concept->name }}

                        </td>


                        <td class="px-5 py-4">

                            {{ $store->city ?? '-' }}

                        </td>


                        <td class="px-5 py-4">

                            {{
                                $store->is_active
                                ? 'Active'
                                : 'Inactive'
                            }}

                        </td>


                    <td
                        class="
                            px-5
                            py-4
                            text-right
                        "
                    >

                        <x-admin.action-buttons

                            :edit-url="
                                route(
                                    'admin.stores.edit',
                                    $store
                                )
                            "

                            :delete-url="
                                route(
                                    'admin.stores.destroy',
                                    $store
                                )
                            "

                            delete-message="Yakin ingin menghapus outlet ini?"

                        />

                    </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="
                                p-8
                                text-center
                                text-gray-500
                            "
                        >
                            Belum ada outlet.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        <div class="p-5">

            {{ $stores->links() }}

        </div>

    </div>

</x-layouts.admin>
