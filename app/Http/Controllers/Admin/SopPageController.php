<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sop;
use App\Models\SopPage;
use App\Models\SopSection;
use App\Models\SopPageImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SopPageController extends Controller
{
    /**
     * ============================================================
     * VERIFY STRUCTURE
     * ============================================================
     *
     * Memastikan:
     * - Section memang milik SOP
     * - Page memang milik Section
     */
    private function verifyStructure(
        Sop $sop,
        SopSection $section,
        ?SopPage $page = null
    ): void {
        abort_unless(
            (int) $section->sop_id === (int) $sop->id,
            404
        );

        if ($page) {
            abort_unless(
                (int) $page->sop_section_id === (int) $section->id,
                404
            );
        }
    }


    /**
     * ============================================================
     * CREATE
     * ============================================================
     *
     * Menampilkan form tambah halaman SOP.
     */
    public function create(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifyStructure(
            $sop,
            $section
        );

        return view(
            'admin.sops.pages.create',
            [
                'sop' => $sop,
                'section' => $section,
            ]
        );
    }


    /**
     * ============================================================
     * STORE
     * ============================================================
     *
     * Menyimpan halaman SOP baru.
     */
    public function store(
        Request $request,
        Sop $sop,
        SopSection $section
    ) {
        $this->verifyStructure(
            $sop,
            $section
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'page_type' => [
                'required',
                'in:image,rich_text',
            ],

            'page_image' => [
                'nullable',
                'required_if:page_type,image',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'content' => [
                'nullable',
                'required_if:page_type,rich_text',
                'string',
            ],

            'minimum_read_seconds' => [
                'required',
                'integer',
                'min:10',
                'max:3600',
            ],

            /*
            |--------------------------------------------------------------------------
            | Gambar tambahan
            |--------------------------------------------------------------------------
            */

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPLOAD GAMBAR UTAMA
        |--------------------------------------------------------------------------
        */

        $pageImage = null;

        if (
            $data['page_type'] === 'image'
            && $request->hasFile('page_image')
        ) {
            $pageImage = $request
                ->file('page_image')
                ->store(
                    'sops/page-documents',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | TRANSACTION
        |--------------------------------------------------------------------------
        */

        DB::transaction(
            function () use (
                $request,
                $data,
                $section,
                $pageImage
            ) {
                /*
                |--------------------------------------------------------------------------
                | Ambil urutan terakhir
                |--------------------------------------------------------------------------
                */

                $lastOrder = $section
                    ->pages()
                    ->max('sort_order');


                /*
                |--------------------------------------------------------------------------
                | Simpan halaman
                |--------------------------------------------------------------------------
                */

                $page = $section
                    ->pages()
                    ->create([
                        'title' => $data['title'],

                        'page_type' => $data['page_type'],

                        'page_image' =>
                            $data['page_type'] === 'image'
                                ? $pageImage
                                : null,

                        'content' =>
                            $data['page_type'] === 'rich_text'
                                ? $data['content']
                                : null,

                        'minimum_read_seconds' =>
                            $data['minimum_read_seconds'],

                        'sort_order' =>
                            ($lastOrder ?? 0) + 1,

                        'is_active' => true,
                    ]);


                /*
                |--------------------------------------------------------------------------
                | Simpan gambar tambahan
                |--------------------------------------------------------------------------
                */

                $this->saveImages(
                    $request,
                    $page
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
                'Halaman SOP berhasil ditambahkan.'
            );
    }


    /**
     * ============================================================
     * EDIT
     * ============================================================
     *
     * Menampilkan form edit halaman SOP.
     */
    public function edit(
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );

        /*
        |--------------------------------------------------------------------------
        | Load gambar tambahan
        |--------------------------------------------------------------------------
        */

        $page->load('images');

        return view(
            'admin.sops.pages.edit',
            [
                'sop' => $sop,
                'section' => $section,
                'page' => $page,
            ]
        );
    }


    /**
     * ============================================================
     * UPDATE
     * ============================================================
     *
     * Update halaman SOP.
     */
    public function update(
        Request $request,
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'page_type' => [
                'required',
                'in:image,rich_text',
            ],

            /*
             * Tidak required_if di UPDATE karena kalau page bertipe image
             * dan user tidak mengganti gambar, gambar lama tetap digunakan.
             */
            'page_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'content' => [
                'nullable',
                'required_if:page_type,rich_text',
                'string',
            ],

            'minimum_read_seconds' => [
                'required',
                'integer',
                'min:5',
                'max:3600',
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | VALIDASI KHUSUS IMAGE
        |--------------------------------------------------------------------------
        |
        | Jika halaman diubah menjadi image tetapi:
        | - belum punya image lama
        | - user tidak upload image baru
        |
        | maka kembalikan error.
        |--------------------------------------------------------------------------
        */

        if (
            $data['page_type'] === 'image'
            && empty($page->page_image)
            && !$request->hasFile('page_image')
        ) {
            return back()
                ->withErrors([
                    'page_image' =>
                        'Gambar halaman wajib diupload.',
                ])
                ->withInput();
        }


        DB::transaction(
            function () use (
                $request,
                $data,
                $page
            ) {
                /*
                |--------------------------------------------------------------------------
                | Image lama
                |--------------------------------------------------------------------------
                */

                $pageImage = $page->page_image;


                /*
                |--------------------------------------------------------------------------
                | Jika user upload gambar utama baru
                |--------------------------------------------------------------------------
                */

                if ($request->hasFile('page_image')) {
                    /*
                     * Hapus gambar lama.
                     */
                    if (
                        $pageImage
                        && Storage::disk('public')->exists(
                            $pageImage
                        )
                    ) {
                        Storage::disk('public')
                            ->delete(
                                $pageImage
                            );
                    }

                    /*
                     * Upload gambar baru.
                     */
                    $pageImage = $request
                        ->file('page_image')
                        ->store(
                            'sops/page-documents',
                            'public'
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | Jika tipe berubah dari image → rich_text
                |--------------------------------------------------------------------------
                |
                | Gambar utama tidak lagi diperlukan.
                |--------------------------------------------------------------------------
                */

                if (
                    $data['page_type'] === 'rich_text'
                ) {
                    if (
                        $pageImage
                        && Storage::disk('public')->exists(
                            $pageImage
                        )
                    ) {
                        Storage::disk('public')
                            ->delete(
                                $pageImage
                            );
                    }

                    $pageImage = null;
                }


                /*
                |--------------------------------------------------------------------------
                | Update data page
                |--------------------------------------------------------------------------
                */

                $page->update([
                    'title' =>
                        $data['title'],

                    'page_type' =>
                        $data['page_type'],

                    'page_image' =>
                        $data['page_type'] === 'image'
                            ? $pageImage
                            : null,

                    'content' =>
                        $data['page_type'] === 'rich_text'
                            ? $data['content']
                            : null,

                    'minimum_read_seconds' =>
                        $data['minimum_read_seconds'],

                    'is_active' =>
                        $request->boolean(
                            'is_active'
                        ),
                ]);


                /*
                |--------------------------------------------------------------------------
                | Simpan gambar tambahan
                |--------------------------------------------------------------------------
                */

                $this->saveImages(
                    $request,
                    $page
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
                'Halaman SOP berhasil diperbarui.'
            );
    }


    /**
     * ============================================================
     * DESTROY
     * ============================================================
     *
     * Hapus halaman SOP.
     */
    public function destroy(
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );


        DB::transaction(
            function () use (
                $page,
                $section
            ) {
                /*
                |--------------------------------------------------------------------------
                | Hapus gambar utama
                |--------------------------------------------------------------------------
                */

                if (
                    $page->page_image
                    && Storage::disk('public')
                        ->exists(
                            $page->page_image
                        )
                ) {
                    Storage::disk('public')
                        ->delete(
                            $page->page_image
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | Hapus gambar tambahan
                |--------------------------------------------------------------------------
                */

                foreach (
                    $page->images as $image
                ) {
                    if (
                        $image->path
                        && Storage::disk('public')
                            ->exists(
                                $image->path
                            )
                    ) {
                        Storage::disk('public')
                            ->delete(
                                $image->path
                            );
                    }

                    $image->delete();
                }


                /*
                |--------------------------------------------------------------------------
                | Hapus page
                |--------------------------------------------------------------------------
                */

                $page->delete();


                /*
                |--------------------------------------------------------------------------
                | Rapikan nomor urutan
                |--------------------------------------------------------------------------
                */

                $this->normalizePageOrder(
                    $section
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
                'Halaman SOP berhasil dihapus.'
            );
    }


    /**
     * ============================================================
     * MOVE UP
     * ============================================================
     *
     * Pindahkan halaman ke atas.
     */
    public function moveUp(
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );


        /*
        |--------------------------------------------------------------------------
        | Cari halaman sebelumnya
        |--------------------------------------------------------------------------
        */

        $previous = $section
            ->pages()
            ->where(
                'sort_order',
                '<',
                $page->sort_order
            )
            ->orderByDesc(
                'sort_order'
            )
            ->first();


        if ($previous) {
            DB::transaction(
                function () use (
                    $page,
                    $previous
                ) {
                    $currentOrder =
                        $page->sort_order;

                    /*
                     * Page sekarang mengambil posisi previous.
                     */
                    $page->update([
                        'sort_order' =>
                            $previous->sort_order,
                    ]);

                    /*
                     * Previous mengambil posisi page.
                     */
                    $previous->update([
                        'sort_order' =>
                            $currentOrder,
                    ]);
                }
            );
        }


        return back()->with(
            'success',
            'Urutan halaman berhasil diperbarui.'
        );
    }


    /**
     * ============================================================
     * MOVE DOWN
     * ============================================================
     *
     * Pindahkan halaman ke bawah.
     */
    public function moveDown(
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );


        /*
        |--------------------------------------------------------------------------
        | Cari halaman berikutnya
        |--------------------------------------------------------------------------
        */

        $next = $section
            ->pages()
            ->where(
                'sort_order',
                '>',
                $page->sort_order
            )
            ->orderBy(
                'sort_order'
            )
            ->first();


        if ($next) {
            DB::transaction(
                function () use (
                    $page,
                    $next
                ) {
                    $currentOrder =
                        $page->sort_order;

                    /*
                     * Page sekarang mengambil posisi next.
                     */
                    $page->update([
                        'sort_order' =>
                            $next->sort_order,
                    ]);

                    /*
                     * Next mengambil posisi page.
                     */
                    $next->update([
                        'sort_order' =>
                            $currentOrder,
                    ]);
                }
            );
        }


        return back()->with(
            'success',
            'Urutan halaman berhasil diperbarui.'
        );
    }


    /**
     * ============================================================
     * DESTROY IMAGE
     * ============================================================
     *
     * Hapus salah satu gambar tambahan.
     */
    public function destroyImage(
        SopPageImage $image
    ) {
        /*
        |--------------------------------------------------------------------------
        | Hapus file
        |--------------------------------------------------------------------------
        */

        if (
            $image->path
            && Storage::disk('public')
                ->exists(
                    $image->path
                )
        ) {
            Storage::disk('public')
                ->delete(
                    $image->path
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Ambil halaman sebelum image dihapus
        |--------------------------------------------------------------------------
        */

        $page = $image->page;


        /*
        |--------------------------------------------------------------------------
        | Hapus record
        |--------------------------------------------------------------------------
        */

        $image->delete();


        /*
        |--------------------------------------------------------------------------
        | Rapikan urutan gambar
        |--------------------------------------------------------------------------
        */

        if ($page) {
            $this->normalizeImageOrder(
                $page
            );
        }


        return back()->with(
            'success',
            'Gambar berhasil dihapus.'
        );
    }


    /**
     * ============================================================
     * SAVE IMAGES
     * ============================================================
     *
     * Menyimpan gambar tambahan halaman.
     */
    private function saveImages(
        Request $request,
        SopPage $page
    ): void {
        /*
        |--------------------------------------------------------------------------
        | Kalau tidak ada gambar
        |--------------------------------------------------------------------------
        */

        if (
            !$request->hasFile('images')
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Ambil urutan gambar terakhir
        |--------------------------------------------------------------------------
        */

        $lastOrder = $page
            ->images()
            ->max('sort_order')
            ?? 0;


        /*
        |--------------------------------------------------------------------------
        | Upload seluruh gambar
        |--------------------------------------------------------------------------
        */

        foreach (
            $request->file('images')
            as $file
        ) {
            $lastOrder++;


            /*
            |--------------------------------------------------------------------------
            | Upload
            |--------------------------------------------------------------------------
            */

            $path = $file->store(
                'sops/pages',
                'public'
            );


            /*
            |--------------------------------------------------------------------------
            | Simpan DB
            |--------------------------------------------------------------------------
            */

            $page
                ->images()
                ->create([
                    'path' =>
                        $path,

                    'sort_order' =>
                        $lastOrder,
                ]);
        }
    }


    /**
     * ============================================================
     * NORMALIZE PAGE ORDER
     * ============================================================
     *
     * Membuat nomor halaman kembali menjadi:
     *
     * 1
     * 2
     * 3
     * 4
     *
     * Setelah salah satu page dihapus.
     */
    private function normalizePageOrder(
        SopSection $section
    ): void {
        $section
            ->pages()
            ->orderBy(
                'sort_order'
            )
            ->get()
            ->each(
                function (
                    SopPage $page,
                    int $index
                ) {
                    $page->update([
                        'sort_order' =>
                            $index + 1,
                    ]);
                }
            );
    }


    /**
     * ============================================================
     * NORMALIZE IMAGE ORDER
     * ============================================================
     *
     * Merapikan urutan gambar tambahan setelah salah
     * satu gambar dihapus.
     */
    private function normalizeImageOrder(
        SopPage $page
    ): void {
        $page
            ->images()
            ->orderBy(
                'sort_order'
            )
            ->get()
            ->each(
                function (
                    SopPageImage $image,
                    int $index
                ) {
                    $image->update([
                        'sort_order' =>
                            $index + 1,
                    ]);
                }
            );
    }

       /**
     * ============================================================
     * BULK CREATE
     * ============================================================
     *
     * Form untuk upload banyak halaman SOP sekaligus.
     */
    public function bulkCreate(
        Sop $sop,
        SopSection $section
    ) {
        $this->verifyStructure(
            $sop,
            $section
        );


        return view(
            'admin.sops.pages.bulk-create',
            compact(
                'sop',
                'section'
            )
        );
    }


    /**
     * ============================================================
     * BULK STORE
     * ============================================================
     *
     * Menyimpan banyak halaman image sekaligus.
     */
    public function bulkStore(
        Request $request,
        Sop $sop,
        SopSection $section
    ) {
        $this->verifyStructure(
            $sop,
            $section
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'pages' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'pages.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'minimum_read_seconds' => [
                'required',
                'integer',
                'min:5',
                'max:3600',
            ],

            'title_prefix' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | FILES
        |--------------------------------------------------------------------------
        */

        $files = $request->file(
            'pages'
        );


        /*
        |--------------------------------------------------------------------------
        | NATURAL SORT
        |--------------------------------------------------------------------------
        |
        | page-1
        | page-2
        | page-10
        |
        */

        usort(
            $files,
            function ($a, $b) {

                return strnatcasecmp(
                    $a->getClientOriginalName(),
                    $b->getClientOriginalName()
                );
            }
        );


        /*
        |--------------------------------------------------------------------------
        | LAST ORDER
        |--------------------------------------------------------------------------
        */

        $lastOrder =
            $section
                ->pages()
                ->max('sort_order')
            ?? 0;


        /*
        |--------------------------------------------------------------------------
        | FILE YANG SUDAH TERSIMPAN
        |--------------------------------------------------------------------------
        */

        $storedFiles = [];


        try {

            DB::transaction(
                function () use (
                    $files,
                    $section,
                    $request,
                    &$lastOrder,
                    &$storedFiles
                ) {

                    foreach (
                        $files
                        as $index => $file
                    ) {

                        $lastOrder++;


                        /*
                        |--------------------------------------------------------------------------
                        | UPLOAD FILE
                        |--------------------------------------------------------------------------
                        */

                        $path =
                            $file->store(
                                'sops/page-documents',
                                'public'
                            );


                        $storedFiles[] =
                            $path;


                        /*
                        |--------------------------------------------------------------------------
                        | TITLE
                        |--------------------------------------------------------------------------
                        */

                        $prefix =
                            trim(
                                $request->input(
                                    'title_prefix',
                                    ''
                                )
                            );


                        if (
                            $prefix !== ''
                        ) {

                            $title =
                                $prefix
                                . ' '
                                . ($index + 1);

                        } else {

                            $title =
                                pathinfo(
                                    $file
                                        ->getClientOriginalName(),
                                    PATHINFO_FILENAME
                                );


                            $title =
                                str_replace(
                                    [
                                        '_',
                                        '-',
                                    ],
                                    ' ',
                                    $title
                                );


                            $title =
                                ucwords(
                                    $title
                                );
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | CREATE PAGE
                        |--------------------------------------------------------------------------
                        */

                        $section
                            ->pages()
                            ->create([

                                'title' =>
                                    $title,

                                'page_type' =>
                                    'image',

                                'page_image' =>
                                    $path,

                                'content' =>
                                    null,

                                'sort_order' =>
                                    $lastOrder,

                                'minimum_read_seconds' =>
                                    $request->integer(
                                        'minimum_read_seconds'
                                    ),

                                'is_active' =>
                                    true,

                            ]);
                    }
                }
            );

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | HAPUS FILE JIKA DB GAGAL
            |--------------------------------------------------------------------------
            */

            foreach (
                $storedFiles
                as $path
            ) {

                Storage::disk(
                    'public'
                )->delete(
                    $path
                );
            }


            throw $e;
        }


        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->with(
                'success',
                count($files)
                . ' halaman SOP berhasil diupload.'
            );
    }


    /**
     * ============================================================
     * PREVIEW
     * ============================================================
     *
     * Preview halaman SOP sebelum dilihat Crew.
     */
    public function preview(
        Sop $sop,
        SopSection $section,
        SopPage $page
    ) {
        $this->verifyStructure(
            $sop,
            $section,
            $page
        );


        $page->load(
            'images'
        );


        return view(
            'admin.sops.pages.preview',
            compact(
                'sop',
                'section',
                'page'
            )
        );
    }
public function uploadPdf(
    Request $request,
    Sop $sop
) {
    $request->validate([
        'pdf_file' => [
            'required',
            'file',
            'mimes:pdf',
            'max:51200',
        ],
    ]);


    /*
    |--------------------------------------------------------------------------
    | DELETE PDF LAMA
    |--------------------------------------------------------------------------
    */

    if (
        $sop->source_pdf
        &&
        Storage::exists(
            $sop->source_pdf
        )
    ) {
        Storage::delete(
            $sop->source_pdf
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE PRIVATE PDF
    |--------------------------------------------------------------------------
    */

    $path = $request
        ->file('pdf_file')
        ->store(
            'sops/source-pdfs'
        );


    $sop->update([
        'source_pdf' => $path,
    ]);


    return back()->with(
        'success',
        'PDF SOP berhasil diupload.'
    );
}

}