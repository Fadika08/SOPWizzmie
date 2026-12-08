<x-layouts.admin
    title="Edit Store Concept"
    header="Edit Store Concept"
>

    <div class="max-w-3xl">

        <div
            class="
                bg-white
                border
                rounded-2xl
                shadow-sm
                p-7
            "
        >

            <form
                method="POST"

                action="{{
                    route(
                        'admin.store-concepts.update',
                        $storeConcept
                    )
                }}"
            >

                @csrf
                @method('PUT')


                <div class="space-y-5">

                    <div>

                        <label class="font-medium">
                            Code
                        </label>

                        <input
                            name="code"

                            value="{{
                                old(
                                    'code',
                                    $storeConcept->code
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
                            Name
                        </label>

                        <input
                            name="name"

                            value="{{
                                old(
                                    'name',
                                    $storeConcept->name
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
                            Description
                        </label>

                        <textarea
                            name="description"

                            rows="4"

                            class="
                                form-input-sop
                                mt-2
                            "
                        >{{ old(
                            'description',
                            $storeConcept->description
                        ) }}</textarea>

                    </div>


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
                                    $storeConcept->is_active
                                )
                            )
                        >

                        Active

                    </label>

                </div>


                <div
                    class="
                        flex
                        justify-end
                        gap-3
                        mt-7
                        pt-6
                        border-t
                    "
                >

                    <a
                        href="{{
                            route(
                                'admin.store-concepts.index'
                            )
                        }}"

                        class="
                            border
                            px-5
                            py-3
                            rounded-xl
                        "
                    >
                        Batal
                    </a>


                    <button
                        class="btn-primary"
                    >
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
