<x-layouts.admin title="Video Management">
    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">
                    Video Management
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    Kelola video panduan untuk setiap SOP.
                </p>
            </div>

            <a href="{{ route('admin.sop-videos.create') }}"
                class="rounded-xl bg-[#8F348E] px-5 py-3 text-center text-sm font-semibold text-white hover:bg-[#762875]">
                + Tambah Video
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

        <form method="GET" action="{{ route('admin.sop-videos.index') }}"
            class="flex flex-col gap-3 rounded-2xl border border-zinc-200 bg-white p-4 sm:flex-row">

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul video atau SOP..."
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
                            <th class="px-5 py-4">Video</th>
                            <th class="px-5 py-4">SOP</th>
                            <th class="px-5 py-4">Ukuran</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($videos as $video)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-zinc-800">
                                        {{ $video->title }}
                                    </p>

                                    <p class="mt-1 text-xs text-zinc-500">
                                        {{ $video->original_filename }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-zinc-600">
                                    {{ $video->sop?->title ?? 'SOP tidak ditemukan' }}
                                </td>

                                <td class="px-5 py-4 text-zinc-600">
                                    {{ $video->file_size !== null ? number_format($video->file_size / 1048576, 1) . ' MB' : '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($video->is_active)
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
                                        <a href="{{ route('admin.sop-videos.preview', $video) }}"
                                            class="rounded-lg bg-purple-50 px-3 py-2 text-xs font-semibold text-[#8F348E]">
                                            Preview
                                        </a>

                                        <a href="{{ route('admin.sop-videos.edit', $video) }}"
                                            class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.sop-videos.destroy', $video) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus video ini?')">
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
                                <td colspan="5" class="px-5 py-12 text-center text-zinc-500">
                                    Belum ada video SOP. Klik Tambah Video untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-zinc-100 p-4">
                {{ $videos->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
