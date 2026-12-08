<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrewDivision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CrewDivisionController extends Controller
{
    /**
     * Daftar divisi.
     */
    public function index(Request $request)
    {
        $divisions = CrewDivision::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($request->status === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->status === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.crew-divisions.index', compact('divisions'));
    }

    /**
     * Form tambah divisi.
     */
    public function create()
    {
        return view('admin.crew-divisions.create');
    }

    /**
     * Simpan divisi baru.
     */
    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
            'is_active' => $request->boolean('is_active'),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                'unique:crew_divisions,code',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:crew_divisions,name',
            ],
            'is_active' => ['required', 'boolean'],
        ], [
            'code.required' => 'Kode divisi wajib diisi.',
            'code.regex' => 'Kode hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.',
            'code.unique' => 'Kode divisi sudah digunakan.',
            'name.required' => 'Nama divisi wajib diisi.',
            'name.unique' => 'Nama divisi sudah digunakan.',
        ]);

        CrewDivision::create($data);

        return redirect()
            ->route('admin.crew-divisions.index')
            ->with('success', 'Crew Division berhasil ditambahkan.');
    }

    /**
     * Form edit divisi.
     */
    public function edit(CrewDivision $crewDivision)
    {
        return view('admin.crew-divisions.edit', [
            'division' => $crewDivision,
        ]);
    }

    /**
     * Perbarui divisi.
     */
    public function update(
        Request $request,
        CrewDivision $crewDivision
    ) {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
            'is_active' => $request->boolean('is_active'),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('crew_divisions', 'code')
                    ->ignore($crewDivision->id),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('crew_divisions', 'name')
                    ->ignore($crewDivision->id),
            ],
            'is_active' => ['required', 'boolean'],
        ], [
            'code.required' => 'Kode divisi wajib diisi.',
            'code.regex' => 'Format kode divisi tidak valid.',
            'code.unique' => 'Kode divisi sudah digunakan.',
            'name.required' => 'Nama divisi wajib diisi.',
            'name.unique' => 'Nama divisi sudah digunakan.',
        ]);

        $crewDivision->update($data);

        return redirect()
            ->route('admin.crew-divisions.index')
            ->with('success', 'Crew Division berhasil diperbarui.');
    }

    /**
     * Hapus divisi.
     *
     * Divisi yang masih dipakai Crew atau target SOP
     * tidak boleh dihapus.
     */
    public function destroy(CrewDivision $crewDivision)
    {
        $usedByUsers = DB::table('users')
            ->where('crew_division_id', $crewDivision->id)
            ->exists();

        $usedBySops = DB::table('sop_audiences')
            ->where('crew_division_id', $crewDivision->id)
            ->exists();

        if ($usedByUsers || $usedBySops) {
            return redirect()
                ->route('admin.crew-divisions.index')
                ->with(
                    'error',
                    'Divisi masih digunakan oleh Crew atau target SOP. Nonaktifkan divisi jika tidak ingin digunakan lagi.'
                );
        }

        $crewDivision->delete();

        return redirect()
            ->route('admin.crew-divisions.index')
            ->with('success', 'Crew Division berhasil dihapus.');
    }
}
