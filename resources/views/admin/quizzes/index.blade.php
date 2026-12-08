<x-layouts.admin title="Manajemen Quiz">
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">
                    Manajemen Quiz
                </h1>
                <p class="mt-1 text-sm text-zinc-500">
                    Kelola quiz dan soal untuk setiap SOP.
                </p>
            </div>

            <a href="{{ route('admin.quizzes.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#8F348E] px-4 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                + Tambah Quiz
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.quizzes.index') }}"
            class="flex flex-col gap-3 rounded-2xl border border-zinc-200 bg-white p-4 sm:flex-row">

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama quiz atau SOP..."
                class="min-w-0 flex-1 rounded-xl border-zinc-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">

            <select name="status"
                class="rounded-xl border-zinc-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>
                    Aktif
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Nonaktif
                </option>
            </select>

            <button type="submit" class="rounded-xl bg-zinc-800 px-5 py-3 text-sm font-semibold text-white">
                Cari
            </button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-zinc-600">
                        <tr>
                            <th class="px-5 py-4">Quiz</th>
                            <th class="px-5 py-4">SOP</th>
                            <th class="px-5 py-4">Jumlah Soal</th>
                            <th class="px-5 py-4">Nilai Lulus</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($quizzes as $quiz)
                            <tr>
                                <td class="px-5 py-4 font-semibold text-zinc-800">
                                    {{ $quiz->title }}
                                </td>

                                <td class="px-5 py-4 text-zinc-600">
                                    {{ $quiz->sop?->title ?? 'SOP tidak ditemukan' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $quiz->questions_count }} soal
                                </td>

                                <td class="px-5 py-4">
                                    {{ $quiz->passing_score }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($quiz->is_active)
                                        <span
                                            class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-semibold text-zinc-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('admin.quizzes.questions.index', $quiz) }}"
                                            class="rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-[#8F348E]">
                                            Kelola Soal
                                        </a>

                                        <a href="{{ route('admin.quizzes.edit', $quiz) }}"
                                            class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus quiz ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-zinc-500">
                                    Belum ada quiz. Klik Tambah Quiz untuk membuat quiz pertama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-zinc-100 p-4">
                {{ $quizzes->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
