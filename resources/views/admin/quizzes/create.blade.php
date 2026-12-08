<x-layouts.admin title="Tambah Quiz">
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route('admin.quizzes.index') }}" class="text-sm font-medium text-[#8F348E]">
                ← Kembali ke Manajemen Quiz
            </a>

            <h1 class="mt-3 text-2xl font-bold text-zinc-800">
                Tambah Quiz
            </h1>
        </div>

        @if (session('error'))
            <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.quizzes.store') }}"
            class="space-y-6 rounded-2xl border border-zinc-200 bg-white p-6">
            @csrf

            @include('admin.quizzes._form', ['quiz' => null])

            <div class="flex justify-end gap-3 border-t border-zinc-100 pt-5">
                <a href="{{ route('admin.quizzes.index') }}"
                    class="rounded-xl border border-zinc-300 px-5 py-3 text-sm font-semibold text-zinc-700">
                    Batal
                </a>

                <button type="submit" class="rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white">
                    Simpan dan Kelola Soal
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
