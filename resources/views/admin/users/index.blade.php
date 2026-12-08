<x-layouts.admin
    title="User Management"
    header="User Management"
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
                    text-gray-800
                "
            >
                User Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola administrator dan crew.
            </p>

        </div>


        <a
            href="{{ route('admin.users.create') }}"
            class="btn-primary"
        >

            + Tambah User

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

            <form
                method="GET"
                action="{{ route('admin.users.index') }}"
            >

                <input
                    type="text"
                    name="search"

                    value="{{ request('search') }}"

                    placeholder="Cari nama, email atau employee code"
                    class="
                        form-input-sop
                        max-w-md
                    "
                >

            </form>

        </div>


        <div class="overflow-x-auto">

            <table
                class="
                    w-full
                    text-sm
                "
            >

                <thead
                    class="
                        bg-gray-50
                        text-gray-600
                    "
                >

                    <tr>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            User
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Role
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Store
                        </th>

                        <th
                            class="
                                px-5
                                py-4
                                text-left
                            "
                        >
                            Division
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

                @forelse($users as $user)

                    <tr class="hover:bg-gray-50">

                        <td class="px-5 py-4">

                            <div class="font-semibold">

                                {{ $user->name }}

                            </div>

                            <div
                                class="
                                    text-xs
                                    text-gray-500
                                    mt-1
                                "
                            >

                                {{ $user->employee_code }}

                                ·

                                {{ $user->email }}

                            </div>

                        </td>


                        <td class="px-5 py-4">

                            @if(
                                $user->role->value
                                === 'admin'
                            )

                                <span
                                    class="
                                        bg-purple-100
                                        text-purple-700

                                        px-3
                                        py-1

                                        rounded-full

                                        text-xs
                                        font-semibold
                                    "
                                >
                                    Admin
                                </span>

                            @else

                                <span
                                    class="
                                        bg-pink-100
                                        text-pink-700

                                        px-3
                                        py-1

                                        rounded-full

                                        text-xs
                                        font-semibold
                                    "
                                >
                                    Crew
                                </span>

                            @endif

                        </td>


                        <td class="px-5 py-4">

                            {{ $user->store?->name ?? '-' }}

                        </td>


                        <td class="px-5 py-4">

                            {{
                                $user
                                    ->crewDivision
                                    ?->name
                                ?? '-'
                            }}

                        </td>


                        <td class="px-5 py-4">

                            @if($user->is_active)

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
                                        text-red-600
                                        font-medium
                                    "
                                >
                                    Inactive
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
                                    'admin.users.show',
                                    $user
                                )
                            "

                            :edit-url="
                                route(
                                    'admin.users.edit',
                                    $user
                                )
                            "

                            :delete-url="
                                $user->id !== auth()->id()
                                    ? route(
                                        'admin.users.destroy',
                                        $user
                                    )
                                    : null
                            "

                            delete-message="Yakin ingin menghapus user ini?"

                        />

                    </td>


                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"

                            class="
                                px-5
                                py-10

                                text-center
                                text-gray-500
                            "
                        >

                            Belum ada user.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        <div class="p-5">

            {{ $users->links() }}

        </div>

    </div>

</x-layouts.admin>
