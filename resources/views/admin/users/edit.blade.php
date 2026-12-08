<x-layouts.admin
    title="Edit User"
    header="Edit User"
>

    <div class="max-w-4xl">

        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm

                p-6
                lg:p-8
            "
        >

            <h1
                class="
                    text-2xl
                    font-bold
                "
            >
                Edit User
            </h1>


            <p class="text-gray-500 mt-1 mb-7">

                Perbarui data
                {{ $user->name }}.

            </p>


            <form
                method="POST"

                action="{{
                    route(
                        'admin.users.update',
                        $user
                    )
                }}"

                x-data="{
                    role:
                        '{{ old(
                            'role',
                            $user->role->value
                        ) }}'
                }"
            >

                @csrf
                @method('PUT')


                <div
                    class="
                        grid
                        md:grid-cols-2
                        gap-5
                    "
                >

                    <div>

                        <label class="font-medium">
                            Employee Code
                        </label>

                        <input
                            name="employee_code"

                            value="{{
                                old(
                                    'employee_code',
                                    $user->employee_code
                                )
                            }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                        @error('employee_code')
                            <p
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label class="font-medium">
                            Nama
                        </label>

                        <input
                            name="name"

                            value="{{
                                old(
                                    'name',
                                    $user->name
                                )
                            }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Email
                        </label>

                        <input
                            type="email"

                            name="email"

                            value="{{
                                old(
                                    'email',
                                    $user->email
                                )
                            }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Phone
                        </label>

                        <input
                            name="phone"

                            value="{{
                                old(
                                    'phone',
                                    $user->phone
                                )
                            }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Role
                        </label>

                        <select
                            name="role"

                            x-model="role"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                            <option value="crew">
                                Crew
                            </option>

                            <option value="admin">
                                Admin
                            </option>

                        </select>

                    </div>


                    <div
                        x-show="role === 'crew'"
                    >

                        <label class="font-medium">
                            Outlet
                        </label>

                        <select
                            name="store_id"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                            <option value="">
                                Pilih Outlet
                            </option>


                            @foreach($stores as $store)

                                <option
                                    value="{{ $store->id }}"

                                    @selected(
                                        old(
                                            'store_id',
                                            $user->store_id
                                        )
                                        == $store->id
                                    )
                                >

                                    {{ $store->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div
                        x-show="role === 'crew'"
                    >

                        <label class="font-medium">
                            Division
                        </label>

                        <select
                            name="crew_division_id"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                            <option value="">
                                Pilih Division
                            </option>


                            @foreach(
                                $divisions
                                as $division
                            )

                                <option
                                    value="{{
                                        $division->id
                                    }}"

                                    @selected(
                                        old(
                                            'crew_division_id',
                                            $user
                                                ->crew_division_id
                                        )
                                        == $division->id
                                    )
                                >

                                    {{ $division->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label class="font-medium">

                            Password Baru

                        </label>

                        <input
                            type="password"

                            name="password"

                            class="
                                form-input-sop
                                mt-2
                            "

                            placeholder="
                                Kosongkan jika tidak diubah
                            "
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"

                            name="password_confirmation"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>

                </div>


                <div class="mt-6">

                    <label
                        class="
                            flex
                            gap-3
                            items-center
                        "
                    >

                        <input
                            type="checkbox"

                            name="is_active"

                            value="1"

                            @checked(
                                old(
                                    'is_active',
                                    $user->is_active
                                )
                            )
                        >

                        User Active

                    </label>

                </div>


                <div
                    class="
                        flex
                        justify-end
                        gap-3

                        border-t
                        mt-8
                        pt-6
                    "
                >

                    <a
                        href="{{
                            route(
                                'admin.users.index'
                            )
                        }}"

                        class="
                            px-5
                            py-3
                            border
                            rounded-xl
                        "
                    >
                        Batal
                    </a>


                    <button
                        type="submit"

                        class="btn-primary"
                    >
                        Update User
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
