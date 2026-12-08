<x-layouts.admin
    title="Edit Outlet"
    header="Edit Outlet"
>

    <div class="max-w-4xl">

        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm
                p-8
            "
        >

            <h1 class="text-2xl font-bold">
                Edit Outlet
            </h1>

            <p class="text-gray-500 mt-1 mb-7">
                Perbarui informasi outlet.
            </p>


            <form
                method="POST"

                action="{{
                    route(
                        'admin.stores.update',
                        $store
                    )
                }}"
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
                            Store Concept
                        </label>

                        <select
                            name="store_concept_id"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                            @foreach(
                                $concepts
                                as $concept
                            )

                                <option
                                    value="{{
                                        $concept->id
                                    }}"

                                    @selected(
                                        old(
                                            'store_concept_id',
                                            $store
                                                ->store_concept_id
                                        )
                                        == $concept->id
                                    )
                                >

                                    {{ $concept->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label class="font-medium">
                            Store Code
                        </label>

                        <input
                            name="code"

                            value="{{
                                old(
                                    'code',
                                    $store->code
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
                            Store Name
                        </label>

                        <input
                            name="name"

                            value="{{
                                old(
                                    'name',
                                    $store->name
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
                            City
                        </label>

                        <input
                            name="city"

                            value="{{
                                old(
                                    'city',
                                    $store->city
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
                                    $store->phone
                                )
                            }}"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >

                    </div>

                </div>


                <div class="mt-5">

                    <label class="font-medium">
                        Address
                    </label>

                    <textarea
                        name="address"
                        rows="4"

                        class="
                            form-input-sop
                            mt-2
                        "
                    >{{ old(
                        'address',
                        $store->address
                    ) }}</textarea>

                </div>


                <div class="mt-5">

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

                            @checked(
                                old(
                                    'is_active',
                                    $store->is_active
                                )
                            )
                        >

                        Outlet Active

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
                        href="{{
                            route(
                                'admin.stores.index'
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
                        class="btn-primary"
                    >
                        Update Outlet
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
