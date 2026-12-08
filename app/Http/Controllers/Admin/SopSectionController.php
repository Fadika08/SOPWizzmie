<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sop;
use App\Models\SopSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SopSectionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VERIFY
    |--------------------------------------------------------------------------
    */

    private function verifySection(
        Sop $sop,
        SopSection $section
    ): void {
        abort_unless(
            (int) $section->sop_id === (int) $sop->id,
            404
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    |
    | Menambahkan section baru ke SOP.
    |
    */

    public function store(
        Request $request,
        Sop $sop
    ) {
        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);


        $lastOrder = $sop
            ->sections()
            ->max('sort_order') ?? 0;


        $sop
            ->sections()
            ->create([
                'title' =>
                    $data['title'],

                'description' =>
                    $data['description'] ?? null,

                'sort_order' =>
                    $lastOrder + 1,

                'is_active' =>
                    true,
            ]);


        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->with(
                'success',
                'Section berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifySection(
            $sop,
            $section
        );


        return view(
            'admin.sops.sections.edit',
            compact(
                'sop',
                'section'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Sop $sop,
        SopSection $section
    ) {
        $this->verifySection(
            $sop,
            $section
        );


        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);


        $section->update([
            'title' =>
                $data['title'],

            'description' =>
                $data['description'] ?? null,

            'is_active' =>
                $request->boolean(
                    'is_active'
                ),
        ]);


        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->with(
                'success',
                'Section berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifySection(
            $sop,
            $section
        );


        DB::transaction(
            function () use (
                $sop,
                $section
            ) {

                /*
                |--------------------------------------------------------------------------
                | DELETE SECTION
                |--------------------------------------------------------------------------
                |
                | Jika FK sop_pages menggunakan cascadeOnDelete(),
                | semua page dalam section ikut terhapus.
                |
                */

                $section->delete();


                /*
                |--------------------------------------------------------------------------
                | NORMALIZE
                |--------------------------------------------------------------------------
                */

                $this->normalizeOrder(
                    $sop
                );
            }
        );


        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->with(
                'success',
                'Section berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | MOVE UP
    |--------------------------------------------------------------------------
    */

    public function moveUp(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifySection(
            $sop,
            $section
        );


        $previous = $sop
            ->sections()
            ->where(
                'sort_order',
                '<',
                $section->sort_order
            )
            ->orderByDesc(
                'sort_order'
            )
            ->first();


        if (!$previous) {

            return back();

        }


        DB::transaction(
            function () use (
                $section,
                $previous
            ) {

                $currentOrder =
                    $section->sort_order;


                $section->update([
                    'sort_order' =>
                        $previous->sort_order,
                ]);


                $previous->update([
                    'sort_order' =>
                        $currentOrder,
                ]);
            }
        );


        return back()->with(
            'success',
            'Urutan section berhasil diperbarui.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MOVE DOWN
    |--------------------------------------------------------------------------
    */

    public function moveDown(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifySection(
            $sop,
            $section
        );


        $next = $sop
            ->sections()
            ->where(
                'sort_order',
                '>',
                $section->sort_order
            )
            ->orderBy(
                'sort_order'
            )
            ->first();


        if (!$next) {

            return back();

        }


        DB::transaction(
            function () use (
                $section,
                $next
            ) {

                $currentOrder =
                    $section->sort_order;


                $section->update([
                    'sort_order' =>
                        $next->sort_order,
                ]);


                $next->update([
                    'sort_order' =>
                        $currentOrder,
                ]);
            }
        );


        return back()->with(
            'success',
            'Urutan section berhasil diperbarui.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZE ORDER
    |--------------------------------------------------------------------------
    */

    private function normalizeOrder(
        Sop $sop
    ): void {
        $sop
            ->sections()
            ->orderBy(
                'sort_order'
            )
            ->get()
            ->each(
                function (
                    SopSection $section,
                    int $index
                ) {

                    $section->update([
                        'sort_order' =>
                            $index + 1,
                    ]);
                }
            );
    }
}
