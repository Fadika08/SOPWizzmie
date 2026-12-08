<x-layouts.admin
    title="Edit Section"
    header="Edit Section"
>

    <div class="max-w-3xl">

        <div
            class="
                bg-white
                rounded-2xl
                border
                shadow-sm
                p-7
            "
        >

            <div class="mb-6">

                <h1
                    class="
                        text-2xl
                        font-bold
                    "
                >
                    Edit Section
                </h1>

                <p
                    class="
                        text-gray-500
                        mt-1
                    "
                >
                    SOP: {{ $sop->title }}
                </p>

            </div>


            <form
                method="POST"

                action="{{
                    route(
                        'admin.sops.sections.update',
                        [
                            $sop,
                            $section
                        ]
                    )
                }}"
            >

                @csrf
                @method('PUT')


                <div>

                    <label class="font-medium">
                        Judul
                    </label>

                    <input
                        name="title"

                        value="{{
                            old(
                                'title',
                                $section->title
                            )
                        }}"

                        class="
                            form-input-sop
                            mt-2
                        "
                    >

                </div>


                <div class="mt-5">

                    <label class="font-medium">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"

                        rows="5"

                        class="
                            form-input-sop
                            mt-2
                        "
                    >{{ old(
                        'description',
                        $section->description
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
                                    $section->is_active
                                )
                            )
                        >

                        Section Active

                    </label>

                </div>


                <div
                    class="
                        flex
                        justify-end
                        gap-3
                        mt-8
                        pt-6
                        border-t
                    "
                >

                    <a
                        href="{{
                            route(
                                'admin.sops.show',
                                $sop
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


                    <button class="btn-primary">
                        Update Section
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
