<x-layouts.admin
    title="Tambah User"
    header="Tambah User"
>

    <div class="max-w-4xl">

        <div
            class="
                bg-white
                rounded-2xl
                border
                shadow-sm
                p-6
                lg:p-8
            "
        >

            <div class="mb-7">

                <h1
                    class="
                        text-2xl
                        font-bold
                        text-gray-800
                    "
                >
                    Tambah User
                </h1>

                <p class="text-gray-500 mt-1">
                    Tambahkan administrator atau crew baru.
                </p>

            </div>


            <form
                method="POST"
                action="{{ route('admin.users.store') }}"

                x-data="{
                    role: '{{ old('role', 'crew') }}'
                }"
            >

                @csrf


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
                            type="text"
                            name="employee_code"

                            value="{{ old('employee_code') }}"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                        @error('employee_code')

                            <div
                                class="
                                    text-red-500
                                    text-sm
                                    mt-1
                                "
                            >
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div>

                        <label class="font-medium">
                            Nama
                        </label>

                        <input
                            type="text"
                            name="name"

                            value="{{ old('name') }}"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"

                            value="{{ old('email') }}"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"

                            value="{{ old('phone') }}"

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


                    <template x-if="role === 'crew'">

                        <div>

                            <label class="font-medium">
                                Store
                            </label>

                            <select
                                name="store_id"
                                class="
                                    form-input-sop
                                    mt-2
                                "
                            >

                                <option value="">
                                    Pilih Store
                                </option>

                                @foreach($stores as $store)

                                    <option
                                        value="{{ $store->id }}"

                                        @selected(
                                            old('store_id')
                                            == $store->id
                                        )
                                    >

                                        {{ $store->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </template>


                    <template x-if="role === 'crew'">

                        <div>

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

                                @foreach($divisions as $division)

                                    <option
                                        value="{{ $division->id }}"

                                        @selected(
                                            old('crew_division_id')
                                            == $division->id
                                        )
                                    >

                                        {{ $division->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </template>


                    <div>

                        <label class="font-medium">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                    </div>


                    <div>

                        <label class="font-medium">
                            Confirm Password
                        </label>

                        <input
                            type="password"

                            name="password_confirmation"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                    </div>

                </div>


                <div class="mt-6">

                    <label
                        class="
                            flex
                            items-center
                            gap-3
                        "
                    >

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            checked
                        >

                        <span>
                            User Active
                        </span>

                    </label>

                </div>


                <div
                    class="
                        border-t
                        mt-8
                        pt-6

                        flex
                        justify-end
                        gap-3
                    "
                >

                    <a
                        href="{{ route('admin.users.index') }}"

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
                        Simpan User
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
