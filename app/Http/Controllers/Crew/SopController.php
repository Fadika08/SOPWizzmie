<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;

use App\Models\Sop;
use App\Models\SopPage;
use App\Models\SopPageProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SopController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */


public function index()
{
    $user = auth()->user();

    $sops = Sop::query()
        ->forUser($user)
        ->with([
            'audiences.storeConcept',
            'audiences.crewDivision',
        ])
        ->withCount([
            'sections' => function ($query) {
                $query->where('is_active', true);
            },
        ])
        ->latest('published_at')
        ->get();

    // Hitung jumlah halaman aktif pada setiap SOP.
    if ($sops->isNotEmpty()) {
        $sopIds = $sops->pluck('id');

        $pageTotals = DB::table('sop_pages as sp')
            ->join(
                'sop_sections as ss',
                'ss.id',
                '=',
                'sp.sop_section_id'
            )
            ->whereIn('ss.sop_id', $sopIds)
            ->where('ss.is_active', true)
            ->where('sp.is_active', true)
            ->select(
                'ss.sop_id',
                DB::raw('COUNT(DISTINCT sp.id) as total_pages')
            )
            ->groupBy('ss.sop_id')
            ->pluck('total_pages', 'sop_id');

        // Ambil progres baca milik crew yang sedang login.
        $progressStats = DB::table('sop_page_progresses as spp')
            ->join(
                'sop_pages as sp',
                'sp.id',
                '=',
                'spp.sop_page_id'
            )
            ->join(
                'sop_sections as ss',
                'ss.id',
                '=',
                'sp.sop_section_id'
            )
            ->where('spp.user_id', $user->id)
            ->whereColumn('spp.sop_id', 'ss.sop_id')
            ->whereIn('ss.sop_id', $sopIds)
            ->where('ss.is_active', true)
            ->where('sp.is_active', true)
            ->select(
                'ss.sop_id',
                DB::raw(
                    'COUNT(DISTINCT CASE
                        WHEN spp.started_at IS NOT NULL
                        THEN sp.id
                    END) as started_pages'
                ),
                DB::raw(
                    'COUNT(DISTINCT CASE
                        WHEN spp.completed_at IS NOT NULL
                        THEN sp.id
                    END) as completed_pages'
                )
            )
            ->groupBy('ss.sop_id')
            ->get()
            ->keyBy('sop_id');

        // Tentukan status dan persentase setiap SOP.
        foreach ($sops as $sop) {
            $total = (int) $pageTotals->get($sop->id, 0);
            $stats = $progressStats->get($sop->id);

            $started = (int) ($stats->started_pages ?? 0);
            $completed = (int) ($stats->completed_pages ?? 0);

            $completed = min($completed, $total);

            $sop->total_pages = $total;
            $sop->completed_pages = $completed;

            $sop->progress_percent = $total > 0
                ? (int) round(($completed / $total) * 100)
                : 0;

            $sop->reading_status = match (true) {
                $total === 0 => 'no_pages',
                $completed >= $total => 'read',
                $started > 0 => 'in_progress',
                default => 'unread',
            };
        }
    }

    return view(
        'crew.sops.index',
        compact('sops', 'user')
    );
}



    /*
    |--------------------------------------------------------------------------
    | SHOW SOP
    |--------------------------------------------------------------------------
    */

    public function show(
        Sop $sop
    ) {
        $this->authorizeSop(
            $sop
        );


        $this->loadContent(
            $sop
        );


        $pages =
            $this->getPages(
                $sop
            );


        /*
        |--------------------------------------------------------------------------
        | PROGRESS USER
        |--------------------------------------------------------------------------
        */

        $completedPageIds =
            SopPageProgress::query()

                ->where(
                    'user_id',
                    auth()->id()
                )

                ->where(
                    'sop_id',
                    $sop->id
                )

                ->whereNotNull(
                    'completed_at'
                )

                ->pluck(
                    'sop_page_id'
                )

                ->map(
                    fn ($id) =>
                        (int) $id
                )

                ->all();


        /*
        |--------------------------------------------------------------------------
        | PAGE PERTAMA YANG BELUM SELESAI
        |--------------------------------------------------------------------------
        */

        $firstPage =
            $pages->first(
                function ($page)
                use ($completedPageIds) {

                    return !in_array(
                        (int) $page->id,
                        $completedPageIds,
                        true
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | JIKA SEMUA SELESAI
        |--------------------------------------------------------------------------
        */

        if (!$firstPage) {
            $firstPage =
                $pages->first();
        }


        return view(
            'crew.sops.show',
            compact(
                'sop',
                'pages',
                'firstPage',
                'completedPageIds'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | READER
    |--------------------------------------------------------------------------
    */

    public function page(
        Sop $sop,
        SopPage $page
    ) {
        $user =
            auth()->user();


        /*
        |--------------------------------------------------------------------------
        | AUTHORIZE SOP
        |--------------------------------------------------------------------------
        */

        $this->authorizeSop(
            $sop
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD SOP CONTENT
        |--------------------------------------------------------------------------
        */

        $this->loadContent(
            $sop
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD PAGE SECTION
        |--------------------------------------------------------------------------
        */

        $page->load(
            'section'
        );


        /*
        |--------------------------------------------------------------------------
        | PAGE HARUS MILIK SOP
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $page->section
            &&
            (int) $page->section->sop_id
                ===
                (int) $sop->id,
            404
        );


        abort_unless(
            $page->is_active,
            404
        );


        abort_unless(
            $page->section->is_active,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | GET ALL PAGES
        |--------------------------------------------------------------------------
        */

        $pages =
            $this->getPages(
                $sop
            );


        /*
        |--------------------------------------------------------------------------
        | CURRENT INDEX
        |--------------------------------------------------------------------------
        */

        $currentIndex =
            $pages->search(
                fn ($item) =>
                    (int) $item->id
                    ===
                    (int) $page->id
            );


        abort_if(
            $currentIndex === false,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | EXISTING PROGRESSES
        |--------------------------------------------------------------------------
        */

        $progresses =
            SopPageProgress::query()

                ->where(
                    'user_id',
                    $user->id
                )

                ->where(
                    'sop_id',
                    $sop->id
                )

                ->whereIn(
                    'sop_page_id',
                    $pages->pluck('id')
                )

                ->get()

                ->keyBy(
                    'sop_page_id'
                );


        /*
        |--------------------------------------------------------------------------
        | CARI PAGE PERTAMA YANG BELUM SELESAI
        |--------------------------------------------------------------------------
        */

        $firstIncompleteIndex =
            $pages->search(
                function ($item)
                use ($progresses) {

                    $itemProgress =
                        $progresses->get(
                            $item->id
                        );


                    return !$itemProgress
                        ||
                        !$itemProgress->completed_at;
                }
            );


        if (
            $firstIncompleteIndex
            === false
        ) {
            $firstIncompleteIndex =
                null;
        }


        /*
        |--------------------------------------------------------------------------
        | BLOCK LOMPAT KE PAGE DEPAN
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | Page 1 selesai
        | Page 2 sedang dibaca
        | Page 3 LOCK
        | Page 4 LOCK
        |
        */

        if (
            $firstIncompleteIndex
                !== null
            &&
            $currentIndex
                > $firstIncompleteIndex
        ) {

            $allowedPage =
                $pages[
                    $firstIncompleteIndex
                ];


            return redirect()
                ->route(
                    'crew.sops.pages.show',
                    [
                        $sop,
                        $allowedPage,
                    ]
                )
                ->with(
                    'error',
                    'Selesaikan halaman sebelumnya terlebih dahulu.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CREATE PROGRESS SAAT PAGE DIBUKA
        |--------------------------------------------------------------------------
        */

        $progress =
            SopPageProgress::firstOrCreate(
                [
                    'user_id' =>
                        $user->id,

                    'sop_id' =>
                        $sop->id,

                    'sop_page_id' =>
                        $page->id,
                ],
                [
                    'started_at' =>
                        now(),
                ]
            );


        /*
        |--------------------------------------------------------------------------
        | JIKA STARTED AT NULL
        |--------------------------------------------------------------------------
        */

        if (
            !$progress->started_at
        ) {

            $progress->update([
                'started_at' =>
                    now(),
            ]);


            $progress->refresh();
        }


        /*
        |--------------------------------------------------------------------------
        | PAGE COMPLETED?
        |--------------------------------------------------------------------------
        */

        $isCompleted =
            !is_null(
                $progress->completed_at
            );


        /*
        |--------------------------------------------------------------------------
        | TIMER SERVER SIDE
        |--------------------------------------------------------------------------
        */

        $minimumSeconds =
            max(
                0,
                (int)
                $page->minimum_read_seconds
            );


        $elapsedSeconds =
            $progress->started_at

                ? (int)
                    $progress
                        ->started_at
                        ->diffInSeconds(
                            now()
                        )

                : 0;


        $remainingSeconds =
            $isCompleted

                ? 0

                : max(
                    0,
                    $minimumSeconds
                    -
                    $elapsedSeconds
                );


        /*
        |--------------------------------------------------------------------------
        | PREVIOUS PAGE
        |--------------------------------------------------------------------------
        */

        $previousPage =
            $currentIndex > 0

                ? $pages[
                    $currentIndex - 1
                ]

                : null;


        /*
        |--------------------------------------------------------------------------
        | NEXT PAGE
        |--------------------------------------------------------------------------
        */

        $nextPage =
            $currentIndex
                <
            ($pages->count() - 1)

                ? $pages[
                    $currentIndex + 1
                ]

                : null;


        /*
        |--------------------------------------------------------------------------
        | COMPLETED PAGE IDS
        |--------------------------------------------------------------------------
        */

        $completedPageIds =
            SopPageProgress::query()

                ->where(
                    'user_id',
                    $user->id
                )

                ->where(
                    'sop_id',
                    $sop->id
                )

                ->whereIn(
                    'sop_page_id',
                    $pages->pluck('id')
                )

                ->whereNotNull(
                    'completed_at'
                )

                ->pluck(
                    'sop_page_id'
                )

                ->map(
                    fn ($id) =>
                        (int) $id
                )

                ->all();


        /*
        |--------------------------------------------------------------------------
        | PAGE NUMBER
        |--------------------------------------------------------------------------
        */

        $pageNumber =
            $currentIndex + 1;


        $totalPages =
            $pages->count();


        /*
        |--------------------------------------------------------------------------
        | REAL PROGRESS
        |--------------------------------------------------------------------------
        |
        | BUKAN lagi:
        |
        | pageNumber / totalPages
        |
        | tetapi:
        |
        | completedPages / totalPages
        |
        */

        $completedPages =
            count(
                $completedPageIds
            );


        $progressPercent =
            $totalPages > 0

                ? (int) round(
                    (
                        $completedPages
                        /
                        $totalPages
                    )
                    * 100
                )

                : 0;


        return view(
            'crew.sops.reader',
            compact(
                'sop',
                'page',
                'pages',

                'pageNumber',
                'totalPages',

                'progressPercent',

                'previousPage',
                'nextPage',

                'progress',
                'isCompleted',

                'remainingSeconds',

                'completedPageIds',

                'firstIncompleteIndex'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | COMPLETE PAGE
    |--------------------------------------------------------------------------
    |
    | Dipanggil dari JavaScript setelah:
    |
    | 1. waktu minimum selesai
    | 2. user scroll sampai bawah
    |
    */

    public function completePage(
        Request $request,
        Sop $sop,
        SopPage $page
    ) {
        $user =
            auth()->user();


        /*
        |--------------------------------------------------------------------------
        | AUTHORIZE
        |--------------------------------------------------------------------------
        */

        $this->authorizeSop(
            $sop
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD CONTENT
        |--------------------------------------------------------------------------
        */

        $this->loadContent(
            $sop
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD SECTION
        |--------------------------------------------------------------------------
        */

        $page->load(
            'section'
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATE PAGE
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $page->section
            &&
            (int) $page->section->sop_id
                ===
                (int) $sop->id,
            404
        );


        abort_unless(
            $page->is_active
            &&
            $page->section->is_active,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | ALL PAGES
        |--------------------------------------------------------------------------
        */

        $pages =
            $this->getPages(
                $sop
            );


        /*
        |--------------------------------------------------------------------------
        | CURRENT INDEX
        |--------------------------------------------------------------------------
        */

        $currentIndex =
            $pages->search(
                fn ($item) =>
                    (int) $item->id
                    ===
                    (int) $page->id
            );


        abort_if(
            $currentIndex === false,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | PAGE SEBELUMNYA HARUS SELESAI
        |--------------------------------------------------------------------------
        */

        if (
            $currentIndex > 0
        ) {

            $previousPageIds =
                $pages

                    ->slice(
                        0,
                        $currentIndex
                    )

                    ->pluck(
                        'id'
                    );


            $completedPrevious =
                SopPageProgress::query()

                    ->where(
                        'user_id',
                        $user->id
                    )

                    ->where(
                        'sop_id',
                        $sop->id
                    )

                    ->whereIn(
                        'sop_page_id',
                        $previousPageIds
                    )

                    ->whereNotNull(
                        'completed_at'
                    )

                    ->count();


            if (
                $completedPrevious
                !==
                $previousPageIds->count()
            ) {

                return response()->json(
                    [
                        'success' =>
                            false,

                        'message' =>
                            'Selesaikan halaman sebelumnya terlebih dahulu.',
                    ],
                    403
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | PROGRESS
        |--------------------------------------------------------------------------
        */

        $progress =
            SopPageProgress::firstOrCreate(
                [
                    'user_id' =>
                        $user->id,

                    'sop_id' =>
                        $sop->id,

                    'sop_page_id' =>
                        $page->id,
                ],
                [
                    'started_at' =>
                        now(),
                ]
            );


        /*
        |--------------------------------------------------------------------------
        | FIX STARTED AT
        |--------------------------------------------------------------------------
        */

        if (
            !$progress->started_at
        ) {

            $progress->update([
                'started_at' =>
                    now(),
            ]);


            $progress->refresh();
        }


        /*
        |--------------------------------------------------------------------------
        | SUDAH COMPLETED
        |--------------------------------------------------------------------------
        */

        if (
            $progress->completed_at
        ) {

            $nextPage =
                $pages->get(
                    $currentIndex + 1
                );


            return response()->json([
                'success' =>
                    true,

                'completed' =>
                    true,

                'next_url' =>
                    $nextPage

                        ? route(
                            'crew.sops.pages.show',
                            [
                                $sop,
                                $nextPage,
                            ]
                        )

                        : null,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI TIMER SERVER
        |--------------------------------------------------------------------------
        */

        $minimumSeconds =
            max(
                0,
                (int)
                $page->minimum_read_seconds
            );


        $elapsedSeconds =
            (int)
            $progress
                ->started_at
                ->diffInSeconds(
                    now()
                );


        $remainingSeconds =
            max(
                0,
                $minimumSeconds
                -
                $elapsedSeconds
            );


        if (
            $remainingSeconds > 0
        ) {

            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Waktu minimum membaca belum selesai.',

                    'remaining_seconds' =>
                        $remainingSeconds,
                ],
                422
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HARUS SCROLL SAMPAI BAWAH
        |--------------------------------------------------------------------------
        */

        if (
            !$request->boolean(
                'scrolled_to_bottom'
            )
        ) {

            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Silakan baca dan scroll sampai bagian bawah halaman.',
                ],
                422
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SAVE COMPLETE
        |--------------------------------------------------------------------------
        */

        $now =
            now();


        $progress->update([
            'scrolled_to_bottom_at' =>
                $progress
                    ->scrolled_to_bottom_at
                ??
                $now,

            'completed_at' =>
                $now,
        ]);


        /*
        |--------------------------------------------------------------------------
        | NEXT PAGE
        |--------------------------------------------------------------------------
        */

        $nextPage =
            $pages->get(
                $currentIndex + 1
            );


        /*
        |--------------------------------------------------------------------------
        | CALCULATE PROGRESS
        |--------------------------------------------------------------------------
        */

        $completedPages =
            SopPageProgress::query()

                ->where(
                    'user_id',
                    $user->id
                )

                ->where(
                    'sop_id',
                    $sop->id
                )

                ->whereIn(
                    'sop_page_id',
                    $pages->pluck('id')
                )

                ->whereNotNull(
                    'completed_at'
                )

                ->count();


        $progressPercent =
            $pages->count() > 0

                ? (int) round(
                    (
                        $completedPages
                        /
                        $pages->count()
                    )
                    * 100
                )

                : 0;


        return response()->json([
            'success' =>
                true,

            'completed' =>
                true,

            'progress_percent' =>
                $progressPercent,

            'completed_at' =>
                $now->toDateTimeString(),

            'next_url' =>
                $nextPage

                    ? route(
                        'crew.sops.pages.show',
                        [
                            $sop,
                            $nextPage,
                        ]
                    )

                    : null,

            'is_last_page' =>
                is_null(
                    $nextPage
                ),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PRIVATE PAGE IMAGE
    |--------------------------------------------------------------------------
    */

    public function pageImage(
        Sop $sop,
        SopPage $page
    ) {
        /*
        |--------------------------------------------------------------------------
        | AUTHORIZATION
        |--------------------------------------------------------------------------
        */

        $this->authorizeSop(
            $sop
        );


        /*
        |--------------------------------------------------------------------------
        | LOAD SECTION
        |--------------------------------------------------------------------------
        */

        $page->load(
            'section'
        );


        /*
        |--------------------------------------------------------------------------
        | PAGE HARUS MILIK SOP
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $page->section
            &&
            (int) $page->section->sop_id
                ===
                (int) $sop->id,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | PAGE & SECTION ACTIVE
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $page->is_active
            &&
            $page->section->is_active,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | VALID IMAGE
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $page->page_type
                === 'image'
            &&
            $page->page_image,
            404
        );


        /*
        |--------------------------------------------------------------------------
        | PRIVATE STORAGE
        |--------------------------------------------------------------------------
        */

        $disk =
            Storage::disk(
                'local'
            );


        /*
        |--------------------------------------------------------------------------
        | FILE EXISTS
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $disk->exists(
                $page->page_image
            ),
            404
        );


        /*
        |--------------------------------------------------------------------------
        | INLINE RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->file(
            $disk->path(
                $page->page_image
            ),
            [
                'Content-Disposition' =>
                    'inline',

                'Cache-Control' =>
                    'private, no-store, no-cache, must-revalidate, max-age=0',

                'Pragma' =>
                    'no-cache',

                'Expires' =>
                    '0',

                'X-Content-Type-Options' =>
                    'nosniff',

                'X-Frame-Options' =>
                    'SAMEORIGIN',
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | AUTHORIZATION SOP
    |--------------------------------------------------------------------------
    */

    private function authorizeSop(
        Sop $sop
    ): void {
        $exists =
            Sop::query()

                ->forUser(
                    auth()->user()
                )

                ->whereKey(
                    $sop->id
                )

                ->exists();


        abort_unless(
            $exists,
            403,
            'Anda tidak memiliki akses ke SOP ini.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOAD CONTENT
    |--------------------------------------------------------------------------
    */

    private function loadContent(
        Sop $sop
    ): void {
        $sop->load([
            'sections' =>
                function ($query) {

                    $query
                        ->where(
                            'is_active',
                            true
                        )

                        ->orderBy(
                            'sort_order'
                        );
                },

            'sections.pages' =>
                function ($query) {

                    $query
                        ->where(
                            'is_active',
                            true
                        )

                        ->orderBy(
                            'sort_order'
                        );
                },

            'sections.pages.images',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | GET ORDERED PAGES
    |--------------------------------------------------------------------------
    */

    private function getPages(
        Sop $sop
    ): Collection {
        return $sop
            ->sections

            ->flatMap(
                function ($section) {

                    return $section
                        ->pages;
                }
            )

            ->values();
    }
}