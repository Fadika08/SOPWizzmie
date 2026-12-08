<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSopRequest;
use App\Http\Requests\Admin\UpdateSopRequest;
use App\Models\CrewDivision;
use App\Models\Sop;
use App\Models\StoreConcept;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\SopPdfProcessor;
use Throwable;

class SopController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $sops = Sop::query()
            ->with([
                'audiences.storeConcept',
                'audiences.crewDivision',
            ])
            ->withCount('sections')

            ->when(
                $request->search,
                function ($query, $search) {

                    $query->where(
                        function ($q) use ($search) {

                            $q->where(
                                'title',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'code',
                                'like',
                                "%{$search}%"
                            );
                        }
                    );
                }
            )

            ->latest()

            ->paginate(10)

            ->withQueryString();


        return view(
            'admin.sops.index',
            compact('sops')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $concepts = StoreConcept::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        $divisions = CrewDivision::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.sops.create',
            compact(
                'concepts',
                'divisions'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(StoreSopRequest $request)
    {
        $data = $request->validated();


        /*
        |--------------------------------------------------------------------------
        | AUDIENCE
        |--------------------------------------------------------------------------
        */

        $audiences = $data['audiences'] ?? [];

        unset($data['audiences']);


        /*
        |--------------------------------------------------------------------------
        | CUSTOM AUDIENCE VALIDATION
        |--------------------------------------------------------------------------
        */

        if (
            $data['audience_scope'] === 'custom'
            &&
            empty($audiences)
        ) {

            throw ValidationException::withMessages([
                'audiences' =>
                    'Pilih minimal satu target audience.',
            ]);
        }


        DB::transaction(
            function () use (
                $request,
                $data,
                $audiences
            ) {

                /*
                |--------------------------------------------------------------------------
                | THUMBNAIL
                |--------------------------------------------------------------------------
                */

                if (
                    $request->hasFile(
                        'thumbnail'
                    )
                ) {

                    $data['thumbnail'] =
                        $request
                            ->file('thumbnail')
                            ->store(
                                'sops/thumbnails',
                                'public'
                            );
                }


                /*
                |--------------------------------------------------------------------------
                | SLUG
                |--------------------------------------------------------------------------
                */

                $data['slug'] =
                    Str::slug(
                        $data['title']
                    )
                    . '-'
                    . Str::lower(
                        Str::random(6)
                    );


                /*
                |--------------------------------------------------------------------------
                | CREATED / UPDATED BY
                |--------------------------------------------------------------------------
                */

                $data['created_by'] =
                    auth()->id();

                $data['updated_by'] =
                    auth()->id();


                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                |
                | Saat SOP pertama dibuat sebaiknya masih Draft.
                | Setelah section + page selesai baru Publish.
                |
                */

                $data['status'] = 'draft';

                $data['published_at'] = null;


                /*
                |--------------------------------------------------------------------------
                | CREATE SOP
                |--------------------------------------------------------------------------
                */

                $sop = Sop::create($data);


                /*
                |--------------------------------------------------------------------------
                | SAVE CUSTOM AUDIENCE
                |--------------------------------------------------------------------------
                */

                if (
                    $data['audience_scope']
                    === 'custom'
                ) {

                    $this->saveAudiences(
                        $sop,
                        $audiences
                    );
                }
            }
        );


        return redirect()
            ->route('admin.sops.index')
            ->with(
                'success',
                'SOP berhasil dibuat. Silakan tambahkan section dan halaman SOP.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW / MANAGE SOP
    |--------------------------------------------------------------------------
    */

    public function show(Sop $sop)
    {
        $sop->load([
            'audiences.storeConcept',
            'audiences.crewDivision',

            'sections' => function ($query) {

                $query->orderBy(
                    'sort_order'
                );
            },

            'sections.pages' => function ($query) {

                $query->orderBy(
                    'sort_order'
                );
            },

            'sections.pages.images',
        ]);


        return view(
            'admin.sops.show',
            compact('sop')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Sop $sop)
    {
        $sop->load(
            'audiences'
        );


        $concepts = StoreConcept::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        $divisions = CrewDivision::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();


        return view(
            'admin.sops.edit',
            compact(
                'sop',
                'concepts',
                'divisions'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateSopRequest $request,
        Sop $sop
    ) {

        $data = $request->validated();


        /*
        |--------------------------------------------------------------------------
        | AUDIENCE
        |--------------------------------------------------------------------------
        */

        $audiences =
            $data['audiences'] ?? [];

        unset(
            $data['audiences']
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CUSTOM AUDIENCE
        |--------------------------------------------------------------------------
        */

        if (
            $data['audience_scope']
            === 'custom'
            &&
            empty($audiences)
        ) {

            throw ValidationException::withMessages([
                'audiences' =>
                    'Pilih minimal satu target audience.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | JANGAN PUBLISH SOP KOSONG
        |--------------------------------------------------------------------------
        */

        if (
            $data['status']
            === 'published'
            &&
            !$sop
                ->sections()
                ->whereHas('pages')
                ->exists()
        ) {

            throw ValidationException::withMessages([
                'status' =>
                    'SOP belum dapat dipublish karena belum memiliki halaman.',
            ]);
        }


        DB::transaction(
            function () use (
                $request,
                $sop,
                $data,
                $audiences
            ) {

                /*
                |--------------------------------------------------------------------------
                | THUMBNAIL
                |--------------------------------------------------------------------------
                */

                if (
                    $request->hasFile(
                        'thumbnail'
                    )
                ) {

                    if (
                        $sop->thumbnail
                    ) {

                        Storage::disk('public')
                            ->delete(
                                $sop->thumbnail
                            );
                    }


                    $data['thumbnail'] =
                        $request
                            ->file('thumbnail')
                            ->store(
                                'sops/thumbnails',
                                'public'
                            );
                }


                /*
                |--------------------------------------------------------------------------
                | SLUG
                |--------------------------------------------------------------------------
                */

                $data['slug'] =
                    Str::slug(
                        $data['title']
                    )
                    . '-'
                    . $sop->id;


                /*
                |--------------------------------------------------------------------------
                | UPDATED BY
                |--------------------------------------------------------------------------
                */

                $data['updated_by'] =
                    auth()->id();


                /*
                |--------------------------------------------------------------------------
                | PUBLISH
                |--------------------------------------------------------------------------
                */

                if (
                    $data['status']
                    === 'published'
                ) {

                    if (
                        !$sop->published_at
                    ) {

                        $data['published_at'] =
                            now();
                    }

                } else {

                    $data['published_at'] =
                        null;
                }


                /*
                |--------------------------------------------------------------------------
                | UPDATE SOP
                |--------------------------------------------------------------------------
                */

                $sop->update(
                    $data
                );


                /*
                |--------------------------------------------------------------------------
                | RESET OLD CUSTOM AUDIENCE
                |--------------------------------------------------------------------------
                */

                $sop
                    ->audiences()
                    ->delete();


                /*
                |--------------------------------------------------------------------------
                | SAVE NEW CUSTOM AUDIENCE
                |--------------------------------------------------------------------------
                */

                if (
                    $data['audience_scope']
                    === 'custom'
                ) {

                    $this->saveAudiences(
                        $sop,
                        $audiences
                    );
                }
            }
        );


        return redirect()
            ->route(
                'admin.sops.index'
            )
            ->with(
                'success',
                'SOP berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Sop $sop
    ) {

        /*
        |--------------------------------------------------------------------------
        | DELETE THUMBNAIL
        |--------------------------------------------------------------------------
        */

        if (
            $sop->thumbnail
        ) {

            Storage::disk('public')
                ->delete(
                    $sop->thumbnail
                );
        }


        /*
        |--------------------------------------------------------------------------
        | DELETE PAGE IMAGES
        |--------------------------------------------------------------------------
        */

        $sop->load(
            'sections.pages.images'
        );


        foreach (
            $sop->sections
            as $section
        ) {

            foreach (
                $section->pages
                as $page
            ) {

                /*
                |--------------------------------------------------------------------------
                | MAIN A4 PAGE IMAGE
                |--------------------------------------------------------------------------
                */

                if (
                    $page->page_image
                ) {

                    Storage::disk('public')
                        ->delete(
                            $page->page_image
                        );
                }


                /*
                |--------------------------------------------------------------------------
                | ADDITIONAL PAGE IMAGES
                |--------------------------------------------------------------------------
                */

                foreach (
                    $page->images
                    as $image
                ) {

                    Storage::disk('public')
                        ->delete(
                            $image->path
                        );
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | DATABASE DELETE
        |--------------------------------------------------------------------------
        */

        $sop->delete();


        return redirect()
            ->route(
                'admin.sops.index'
            )
            ->with(
                'success',
                'SOP berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE AUDIENCE
    |--------------------------------------------------------------------------
    */

    private function saveAudiences(
        Sop $sop,
        array $audiences
    ): void {

        foreach (
            array_unique($audiences)
            as $audience
        ) {

            /*
            |--------------------------------------------------------------------------
            | FORMAT
            |--------------------------------------------------------------------------
            |
            | Example:
            |
            | 1:2
            |
            | 1 = Store Concept
            | 2 = Crew Division
            |
            */

            if (
                !preg_match(
                    '/^\d+:\d+$/',
                    $audience
                )
            ) {

                throw ValidationException::withMessages([
                    'audiences' =>
                        'Format target audience tidak valid.',
                ]);
            }


            [
                $conceptId,
                $divisionId
            ] = explode(
                ':',
                $audience
            );


            /*
            |--------------------------------------------------------------------------
            | VALIDATE STORE CONCEPT
            |--------------------------------------------------------------------------
            */

            $conceptExists =
                StoreConcept::query()
                    ->whereKey(
                        $conceptId
                    )
                    ->where(
                        'is_active',
                        true
                    )
                    ->exists();


            /*
            |--------------------------------------------------------------------------
            | VALIDATE DIVISION
            |--------------------------------------------------------------------------
            */

            $divisionExists =
                CrewDivision::query()
                    ->whereKey(
                        $divisionId
                    )
                    ->where(
                        'is_active',
                        true
                    )
                    ->exists();


            if (
                !$conceptExists
                ||
                !$divisionExists
            ) {

                throw ValidationException::withMessages([
                    'audiences' =>
                        'Target audience SOP tidak valid atau sudah tidak aktif.',
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | CREATE AUDIENCE
            |--------------------------------------------------------------------------
            */

            $sop
                ->audiences()
                ->create([
                    'store_concept_id' =>
                        $conceptId,

                    'crew_division_id' =>
                        $divisionId,
                ]);
        }
    }

    public function uploadPdf(
    Request $request,
    Sop $sop
) {
    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    $request->validate([
        'pdf_file' => [
            'required',
            'file',
            'mimes:pdf',
            'mimetypes:application/pdf',
            'max:51200',
        ],
    ], [
        'pdf_file.required' =>
            'File PDF wajib dipilih.',

        'pdf_file.mimes' =>
            'File harus berupa PDF.',

        'pdf_file.mimetypes' =>
            'File harus berupa PDF yang valid.',

        'pdf_file.max' =>
            'Ukuran PDF maksimal 50 MB.',
    ]);


    /*
    |--------------------------------------------------------------------------
    | FILE
    |--------------------------------------------------------------------------
    */

    $file =
        $request->file(
            'pdf_file'
        );


    /*
    |--------------------------------------------------------------------------
    | DELETE PDF LAMA
    |--------------------------------------------------------------------------
    */

    if (
        $sop->source_pdf
        &&
        Storage::disk('local')
            ->exists(
                $sop->source_pdf
            )
    ) {

        Storage::disk('local')
            ->delete(
                $sop->source_pdf
            );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE PRIVATE
    |--------------------------------------------------------------------------
    |
    | Laravel local disk:
    |
    | storage/app/private/
    |
    */

    $path =
        $file->store(
            'sops/source-pdfs/sop-'
            . $sop->id,
            'local'
        );


    /*
    |--------------------------------------------------------------------------
    | UPDATE SOP
    |--------------------------------------------------------------------------
    */

    $sop->update([

        'source_pdf' =>
            $path,

        'source_pdf_original_name' =>
            $file->getClientOriginalName(),

        'pdf_total_pages' =>
            null,

        'pdf_process_status' =>
            'pending',

        'pdf_processed_at' =>
            null,

        'pdf_processing_error' =>
            null,

        'updated_by' =>
            auth()->id(),

    ]);


    return redirect()
        ->route(
            'admin.sops.show',
            $sop
        )
        ->with(
            'success',
            'PDF SOP berhasil diupload secara private.'
        );
}

public function previewPdf(
    Sop $sop
) {
    abort_unless(
        $sop->source_pdf,
        404
    );


    abort_unless(
        Storage::disk('local')
            ->exists(
                $sop->source_pdf
            ),
        404
    );


    return response()->file(
        Storage::disk('local')
            ->path(
                $sop->source_pdf
            ),
        [
            'Content-Type' =>
                'application/pdf',

            'Content-Disposition' =>
                'inline; filename="'
                . (
                    $sop->source_pdf_original_name
                    ?: 'sop.pdf'
                )
                . '"',

            'Cache-Control' =>
                'private, no-store, no-cache, must-revalidate',

            'Pragma' =>
                'no-cache',

            'Expires' =>
                '0',
        ]
    );
}

public function destroyPdf(
    Sop $sop
) {
    if (
        $sop->source_pdf
        &&
        Storage::disk('local')
            ->exists(
                $sop->source_pdf
            )
    ) {

        Storage::disk('local')
            ->delete(
                $sop->source_pdf
            );
    }


    $sop->update([

        'source_pdf' =>
            null,

        'source_pdf_original_name' =>
            null,

        'pdf_total_pages' =>
            null,

        'updated_by' =>
            auth()->id(),

    ]);


    return redirect()
        ->route(
            'admin.sops.show',
            $sop
        )
        ->with(
            'success',
            'PDF SOP berhasil dihapus.'
        );
}

public function processPdf(
    Sop $sop,
    SopPdfProcessor $processor
) {
    if (!$sop->source_pdf) {

        return back()
            ->withErrors([

                'pdf_process' =>
                    'Upload PDF terlebih dahulu.',

            ]);
    }


    try {

        $totalPages =
            $processor->process(
                $sop
            );

        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->with(
                'success',
                'PDF berhasil diproses menjadi '
                . $totalPages
                . ' halaman SOP.'
            );

    } catch (Throwable $exception) {

        report(
            $exception
        );


        return redirect()
            ->route(
                'admin.sops.show',
                $sop
            )
            ->withErrors([

                'pdf_process' =>
                    'PDF gagal diproses: '
                    . $exception->getMessage(),

            ]);

    }
}
public function video(): HasOne
{
    return $this->hasOne(SopVideo::class);
}
}
