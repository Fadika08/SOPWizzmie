<x-layouts.admin title="Edit Crew Division">
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route('admin.crew-divisions.index') }}"
                class="text-sm font-semibold text-[#8F348E] hover:underline">
                ← Kembali ke Crew Division
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Edit Crew Division
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui kode, nama, atau status divisi.
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('admin.crew-divisions.update', $division) }}">
                @csrf
                @method('PUT')

                @include('admin.crew-divisions._form', [
                    'division' => $division,
                ])

                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.crew-divisions.index') }}"
                        class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.admin>
