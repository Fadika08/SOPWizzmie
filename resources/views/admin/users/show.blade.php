<x-layouts.admin
    title="Detail User"
    header="Detail User"
>

    <div class="max-w-4xl">

        <div
            class="
                bg-white
                rounded-2xl
                border
                shadow-sm
                overflow-hidden
            "
        >

            <div
                class="
                    p-7

                    bg-gradient-to-r

                    from-[#8F348E]
                    to-[#DF3C95]

                    text-white
                "
            >

                <div class="text-2xl font-bold">

                    {{ $user->name }}

                </div>

                <div class="text-white/70 mt-1">

                    {{ $user->employee_code }}

                </div>

            </div>


            <div
                class="
                    grid
                    md:grid-cols-2
                    gap-6
                    p-7
                "
            >

                <div>
                    <div class="text-sm text-gray-500">
                        Email
                    </div>

                    <div class="font-medium mt-1">
                        {{ $user->email }}
                    </div>
                </div>


                <div>
                    <div class="text-sm text-gray-500">
                        Role
                    </div>

                    <div class="font-medium mt-1">

                        {{
                            ucfirst(
                                $user->role->value
                            )
                        }}

                    </div>
                </div>


                <div>
                    <div class="text-sm text-gray-500">
                        Outlet
                    </div>

                    <div class="font-medium mt-1">

                        {{
                            $user->store?->name
                            ?? '-'
                        }}

                    </div>
                </div>


                <div>
                    <div class="text-sm text-gray-500">
                        Store Concept
                    </div>

                    <div class="font-medium mt-1">

                        {{
                            $user
                                ->store
                                ?->concept
                                ?->name
                            ?? '-'
                        }}

                    </div>
                </div>


                <div>
                    <div class="text-sm text-gray-500">
                        Division
                    </div>

                    <div class="font-medium mt-1">

                        {{
                            $user
                                ->crewDivision
                                ?->name
                            ?? '-'
                        }}

                    </div>
                </div>


                <div>
                    <div class="text-sm text-gray-500">
                        Status
                    </div>

                    <div class="font-medium mt-1">

                        {{
                            $user->is_active
                            ? 'Active'
                            : 'Inactive'
                        }}

                    </div>
                </div>

            </div>


            <div
                class="
                    px-7
                    pb-7

                    flex
                    justify-end
                "
            >

                <x-admin.action-buttons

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

                />

            </div>

        </div>

    </div>

</x-layouts.admin>
