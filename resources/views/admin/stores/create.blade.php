<x-layouts.admin
    title="Tambah Outlet"
    header="Tambah Outlet"
>

    <div class="max-w-4xl">

        <div
            class="
                bg-white
                rounded-2xl
                border
                shadow-sm
                p-8
            "
        >

            <h1
                class="
                    text-2xl
                    font-bold
                    mb-7
                "
            >
                Tambah Outlet
            </h1>


            <form
                method="POST"
                action="{{ route('admin.stores.store') }}"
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

                        <label>
                            Store Concept
                        </label>

                        <select
                            name="store_concept_id"
                            class="
                                form-input-sop
                                mt-2
                            "
                            required
                        >

                            <option value="">
                                Pilih Concept
                            </option>

                            @foreach($concepts as $concept)

                                <option
                                    value="{{ $concept->id }}"
                                >

                                    {{ $concept->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label>
                            Store Code
                        </label>

                        <input
                            name="code"

                            value="{{ old('code') }}"

                            class="
                                form-input-sop
                                mt-2
                            "

                            required
                        >

                    </div>


                    <div>

                        <label>
                            Store Name
                        </label>

                        <input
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

                        <label>
                            City
                        </label>

                        <input
                            name="city"

                            value="{{ old('city') }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>


                    <div>

                        <label>
                            Phone
                        </label>

                        <input
                            name="phone"

                            value="{{ old('phone') }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>

                </div>


                <div class="mt-5">

                    <label>
                        Address
                    </label>

                    <textarea
                        name="address"

                        rows="4"

                        class="
                            form-input-sop
                            mt-2
                        "
                    >{{ old('address') }}</textarea>

                </div>


                <div class="mt-5">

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
                            checked
                        >

                        Active Store

                    </label>

                </div>


                <div
                    class="
                        mt-8
                        pt-6
                        border-t

                        flex
                        justify-end
                        gap-3
                    "
                >

                    <a
                        href="{{ route('admin.stores.index') }}"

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
                        class="btn-primary"
                    >
                        Simpan Outlet
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
