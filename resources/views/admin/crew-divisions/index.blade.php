<x-layouts.admin title="Crew Division">
    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Crew Division
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola divisi Crew untuk target pembelajaran SOP.
                </p>
            </div>

            <a href="{{ route('admin.crew-divisions.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                + Tambah Divisi
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('admin.crew-divisions.index') }}"
                class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_200px_auto_auto]">

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari kode atau nama divisi..."
                    class="w-full rounded-xl border-gray-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">

                <select name="status"
                    class="w-full rounded-xl border-gray-300 text-sm focus:border-[#8F348E] focus:ring-[#8F348E]">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Aktif
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Nonaktif
                    </option>
                </select>

                <button type="submit"
                    class="rounded-xl bg-[#8F348E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#762875]">
                    Cari
                </button>

                <a href="{{ route('admin.crew-divisions.index') }}"
                    class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                No.
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Kode
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Nama Divisi
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-gray-500">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($divisions as $division)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $divisions->firstItem() + $loop->index }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span
                                        class="rounded-lg bg-purple-50 px-3 py-1.5 font-mono text-xs font-bold text-[#8F348E]">
                                        {{ $division->code }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-800">
                                    {{ $division->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($division->is_active)
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.crew-divisions.edit', $division) }}"
                                            class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.crew-divisions.destroy', $division) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus divisi {{ $division->name }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="font-semibold text-gray-700">
                                        Belum ada Crew Division
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Tambahkan divisi baru untuk mulai mengelola data.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($divisions->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $divisions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.admin>
