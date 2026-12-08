<x-layouts.admin title="Edit Video SOP">
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route('admin.sop-videos.index') }}" class="text-sm font-medium text-[#8F348E]">
                ← Kembali ke Video Management
            </a>

            <h1 class="mt-3 text-2xl font-bold text-zinc-800">
                Edit Video SOP
            </h1>
        </div>

        <form method="POST" action="{{ route('admin.sop-videos.update', $sopVideo) }}" enctype="multipart/form-data"
            class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6">
            @csrf
            @method('PUT')

            @include('admin.sop-videos._form', [
                'sopVideo' => $sopVideo,
                'sops' => $sops,
            ])

            <div class="flex justify-end gap-3 border-t border-zinc-100 pt-5">
                <a href="{{ route('admin.sop-videos.index') }}"
                    class="rounded-xl border border-zinc-300 px-5 py-3 text-sm font-semibold text-zinc-700">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
