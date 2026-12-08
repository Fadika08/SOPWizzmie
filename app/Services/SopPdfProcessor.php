<?php

namespace App\Services;

use App\Models\Sop;
use App\Models\SopPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class SopPdfProcessor
{
    public function process(Sop $sop): int
    {
        /*
        |--------------------------------------------------------------------------
        | CHECK PDF
        |--------------------------------------------------------------------------
        */

        if (!$sop->source_pdf) {

            throw new RuntimeException(
                'PDF SOP belum tersedia.'
            );
        }


        if (
            !Storage::disk('local')
                ->exists($sop->source_pdf)
        ) {

            throw new RuntimeException(
                'File PDF tidak ditemukan pada private storage.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | PDF ABSOLUTE PATH
        |--------------------------------------------------------------------------
        */

        $pdfPath =
            Storage::disk('local')
                ->path($sop->source_pdf);


        /*
        |--------------------------------------------------------------------------
        | STATUS PROCESSING
        |--------------------------------------------------------------------------
        */

        $sop->update([

            'pdf_process_status' =>
                'processing',

            'pdf_processing_error' =>
                null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | TEMP DIRECTORY
        |--------------------------------------------------------------------------
        */

        $tempDirectory =
            'tmp/sop-pdf/'
            . Str::uuid();


        Storage::disk('local')
            ->makeDirectory(
                $tempDirectory
            );


        $tempAbsolute =
            Storage::disk('local')
                ->path(
                    $tempDirectory
                );


        try {

            /*
            |--------------------------------------------------------------------------
            | PDF → JPEG
            |--------------------------------------------------------------------------
            */

            $outputPrefix =
                $tempAbsolute
                . DIRECTORY_SEPARATOR
                . 'page';


            $process =
                new Process([
                    'pdftoppm',

                    '-jpeg',

                    '-r',
                    '150',

                    '-jpegopt',
                    'quality=85,optimize=y',

                    $pdfPath,

                    $outputPrefix,
                ]);


            /*
             * Maksimal 5 menit.
             */
            $process->setTimeout(
                300
            );


            $process->run();


            if (!$process->isSuccessful()) {

                throw new RuntimeException(
                    'Gagal memproses PDF: '
                    . $process->getErrorOutput()
                );
            }


            /*
            |--------------------------------------------------------------------------
            | GET GENERATED FILES
            |--------------------------------------------------------------------------
            */

            $generatedFiles =
                glob(
                    $tempAbsolute
                    . DIRECTORY_SEPARATOR
                    . 'page-*.jpg'
                );


            if (empty($generatedFiles)) {

                throw new RuntimeException(
                    'PDF tidak menghasilkan halaman.'
                );
            }


            natsort(
                $generatedFiles
            );


            $generatedFiles =
                array_values(
                    $generatedFiles
                );


            $totalPages =
                count(
                    $generatedFiles
                );


            /*
            |--------------------------------------------------------------------------
            | UNIQUE PERMANENT DIRECTORY
            |--------------------------------------------------------------------------
            |
            | Setiap proses menggunakan folder baru.
            |
            | Ini lebih aman daripada menimpa halaman lama.
            |
            */

            $processId =
                now()->format('YmdHis')
                . '-'
                . Str::lower(
                    Str::random(6)
                );


            $destinationDirectory =
                'sops/pages/sop-'
                . $sop->id
                . '/'
                . $processId;


            Storage::disk('local')
                ->makeDirectory(
                    $destinationDirectory
                );


            /*
            |--------------------------------------------------------------------------
            | COPY GENERATED IMAGE
            |--------------------------------------------------------------------------
            */

            $newPages = [];


            foreach (
                $generatedFiles
                as $index => $generatedFile
            ) {

                $number =
                    $index + 1;


                $fileName =
                    sprintf(
                        'page-%03d.jpg',
                        $number
                    );


                $relativePath =
                    $destinationDirectory
                    . '/'
                    . $fileName;


                $stream =
                    fopen(
                        $generatedFile,
                        'r'
                    );


                Storage::disk('local')
                    ->put(
                        $relativePath,
                        $stream
                    );


                if (
                    is_resource(
                        $stream
                    )
                ) {
                    fclose(
                        $stream
                    );
                }


                $newPages[] = [

                    'number' =>
                        $number,

                    'path' =>
                        $relativePath,

                ];
            }


            /*
            |--------------------------------------------------------------------------
            | DATABASE
            |--------------------------------------------------------------------------
            */

            $oldImagePaths = [];


            DB::transaction(
                function () use (
                    $sop,
                    $newPages,
                    $totalPages,
                    &$oldImagePaths
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | RESERVED PDF SECTION
                    |--------------------------------------------------------------------------
                    */

                    $section =
                        $sop->sections()
                            ->where(
                                'title',
                                'Dokumen PDF'
                            )
                            ->first();


                    if (!$section) {

                        $maxOrder =
                            (int)
                            $sop->sections()
                                ->max(
                                    'sort_order'
                                );


                        $section =
                            $sop->sections()
                                ->create([

                                    'title' =>
                                        'Dokumen PDF',

                                    'description' =>
                                        'Halaman otomatis dari dokumen PDF.',

                                    'sort_order' =>
                                        $maxOrder + 1,

                                    'is_active' =>
                                        true,

                                ]);
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | OLD PAGES
                    |--------------------------------------------------------------------------
                    */

                    $oldPages =
                        $section
                            ->pages()
                            ->get();


                    foreach (
                        $oldPages
                        as $oldPage
                    ) {

                        if (
                            $oldPage->page_image
                        ) {

                            $oldImagePaths[] =
                                $oldPage
                                    ->page_image;
                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | DELETE OLD PAGE RECORD
                    |--------------------------------------------------------------------------
                    */

                    $section
                        ->pages()
                        ->delete();


                    /*
                    |--------------------------------------------------------------------------
                    | CREATE NEW PAGE RECORD
                    |--------------------------------------------------------------------------
                    */

                    foreach (
                        $newPages
                        as $newPage
                    ) {

                        SopPage::create([

                            'sop_section_id' =>
                                $section->id,

                            'title' =>
                                'Halaman '
                                . $newPage['number'],

                            'page_type' =>
                                'image',

                            'page_image' =>
                                $newPage['path'],

                            'content' =>
                                null,

                            'sort_order' =>
                                $newPage['number'],

                            'minimum_read_seconds' =>
                                30,

                            'is_active' =>
                                true,

                        ]);
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | SOP
                    |--------------------------------------------------------------------------
                    */

                    $sop->update([

                        'pdf_total_pages' =>
                            $totalPages,

                        'pdf_process_status' =>
                            'processed',

                        'pdf_processed_at' =>
                            now(),

                        'pdf_processing_error' =>
                            null,

                        'updated_by' =>
                            auth()->id(),

                    ]);

                }
            );


            /*
            |--------------------------------------------------------------------------
            | DELETE OLD IMAGE FILES
            |--------------------------------------------------------------------------
            |
            | Database sudah sukses.
            | Sekarang file lama boleh dibersihkan.
            |
            */

            foreach (
                $oldImagePaths
                as $oldImage
            ) {

                if (
                    $oldImage
                    &&
                    Storage::disk('local')
                        ->exists(
                            $oldImage
                        )
                ) {

                    Storage::disk('local')
                        ->delete(
                            $oldImage
                        );
                }

            }


            return $totalPages;

        } catch (Throwable $exception) {

            /*
            |--------------------------------------------------------------------------
            | STATUS FAILED
            |--------------------------------------------------------------------------
            */

            $sop->update([

                'pdf_process_status' =>
                    'failed',

                'pdf_processing_error' =>
                    $exception->getMessage(),

                'pdf_processed_at' =>
                    null,

            ]);


            throw $exception;

        } finally {

            /*
            |--------------------------------------------------------------------------
            | DELETE TEMP
            |--------------------------------------------------------------------------
            */

            Storage::disk('local')
                ->deleteDirectory(
                    $tempDirectory
                );

        }
    }
}
