<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Crew\DashboardController as CrewDashboardController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\CrewDivisionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StoreConceptController;
use App\Http\Controllers\Admin\SopController;
use App\Http\Controllers\Admin\SopSectionController;
use App\Http\Controllers\Admin\SopPageController;
use App\Http\Controllers\Crew\SopController as CrewSopController;
use App\Http\Controllers\Admin\SopVideoController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Crew\LearningController;
use App\Http\Controllers\Admin\QuizQuestionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', [AuthenticatedSessionController::class, 'create']);
Route::get('/crew/app', [AuthenticatedSessionController::class, 'createForCrew'])->name('crew.app');
Route::post('/crew/app/login', [AuthenticatedSessionController::class, 'storeForCrew'])->name('crew.app.login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->get('/dashboard', function () {

        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()
                ->route('admin.dashboard');
        }

        if ($user->isCrew()) {
            return redirect()
                ->route('crew.dashboard');
        }

        abort(403);

    })
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');

        Route::resource(
            'stores',
            StoreController::class
        )->except(['show']);

        Route::resource(
            'users',
            UserController::class
        );

        Route::resource(
            'crew-divisions',
            CrewDivisionController::class
        )->except(['show']);

        Route::resource(
            'store-concepts',
            StoreConceptController::class
        )->except(['show']);

         Route::resource(
            'sops',
            SopController::class
        );

        /*
        |--------------------------------------------------------------------------
        | SOP SECTION
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/sops/{sop}/sections',
            [SopSectionController::class, 'store']
        )->name('sops.sections.store');


        Route::get(
            '/sops/{sop}/sections/{section}/edit',
            [SopSectionController::class, 'edit']
        )->name('sops.sections.edit');


        Route::put(
            '/sops/{sop}/sections/{section}',
            [SopSectionController::class, 'update']
        )->name('sops.sections.update');


        Route::delete(
            '/sops/{sop}/sections/{section}',
            [SopSectionController::class, 'destroy']
        )->name('sops.sections.destroy');


        Route::patch(
            '/sops/{sop}/sections/{section}/move-up',
            [SopSectionController::class, 'moveUp']
        )->name('sops.sections.move-up');


        Route::patch(
            '/sops/{sop}/sections/{section}/move-down',
            [SopSectionController::class, 'moveDown']
        )->name('sops.sections.move-down');


        /*
        |--------------------------------------------------------------------------
        | SOP PAGE
        |--------------------------------------------------------------------------
        */

        Route::get(
        '/sops/{sop}/sections/{section}/pages/bulk-create',
        [SopPageController::class, 'bulkCreate']
        )->name('sops.pages.bulk-create');


        Route::post(
            '/sops/{sop}/sections/{section}/pages/bulk-store',
            [SopPageController::class, 'bulkStore']
        )->name('sops.pages.bulk-store');


        Route::get(
            '/sops/{sop}/sections/{section}/pages/{page}/preview',
            [SopPageController::class, 'preview']
        )->name('sops.pages.preview');

        Route::get(
            '/sops/{sop}/sections/{section}/pages/create',
            [SopPageController::class, 'create']
        )->name('sops.pages.create');


        Route::post(
            '/sops/{sop}/sections/{section}/pages',
            [SopPageController::class, 'store']
        )->name('sops.pages.store');


        Route::get(
            '/sops/{sop}/sections/{section}/pages/{page}/edit',
            [SopPageController::class, 'edit']
        )->name('sops.pages.edit');


        Route::put(
            '/sops/{sop}/sections/{section}/pages/{page}',
            [SopPageController::class, 'update']
        )->name('sops.pages.update');


        Route::delete(
            '/sops/{sop}/sections/{section}/pages/{page}',
            [SopPageController::class, 'destroy']
        )->name('sops.pages.destroy');

        Route::patch(
            '/sops/{sop}/sections/{section}/pages/{page}/move-up',
            [SopPageController::class, 'moveUp']
        )->name('sops.pages.move-up');

        Route::patch(
            '/sops/{sop}/sections/{section}/pages/{page}/move-down',
            [SopPageController::class, 'moveDown']
        )->name('sops.pages.move-down');

        Route::delete(
            '/sops/page-images/{image}',
            [SopPageController::class, 'destroyImage']
        )->name('sops.pages.images.destroy');
        Route::get(
            '/sops/{sop}/sections/{section}/pages/bulk-create',
            [SopPageController::class, 'bulkCreate']
        )->name('sops.pages.bulk-create');

        Route::post(
            '/sops/{sop}/sections/{section}/pages/bulk-store',
            [SopPageController::class, 'bulkStore']
        )->name('sops.pages.bulk-store');

        Route::get(
            '/sops/{sop}/sections/{section}/pages/{page}/preview',
            [SopPageController::class, 'preview']
        )->name('sops.pages.preview');

        Route::post(
            '/sops/{sop}/pdf',
            [
                SopController::class,
                'uploadPdf'
            ]
        )->name('sops.pdf.upload');


        Route::get(
            '/sops/{sop}/pdf/preview',
            [
                SopController::class,
                'previewPdf'
            ]
        )->name('sops.pdf.preview');


        Route::delete(
            '/sops/{sop}/pdf',
            [
                SopController::class,
                'destroyPdf'
            ]
        )->name('sops.pdf.destroy');

        Route::post(
        '/sops/{sop}/pdf/process',
        [
        SopController::class,
        'processPdf'
                ]
            )->name('sops.pdf.process');

        Route::resource(
            'crew-divisions',
            CrewDivisionController::class
        )->except(['show']);
        Route::resource('quizzes', QuizController::class)
            ->except(['show']);

        Route::get(
            'quizzes/{quiz}/questions',
            [QuizQuestionController::class, 'index']
        )->name('quizzes.questions.index');

        Route::get(
            'quizzes/{quiz}/questions/create',
            [QuizQuestionController::class, 'create']
        )->name('quizzes.questions.create');

        Route::post(
            'quizzes/{quiz}/questions',
            [QuizQuestionController::class, 'store']
        )->name('quizzes.questions.store');

        Route::get(
            'quizzes/{quiz}/questions/{question}/edit',
            [QuizQuestionController::class, 'edit']
        )->name('quizzes.questions.edit');

        Route::put(
            'quizzes/{quiz}/questions/{question}',
            [QuizQuestionController::class, 'update']
        )->name('quizzes.questions.update');

        Route::delete(
            'quizzes/{quiz}/questions/{question}',
            [QuizQuestionController::class, 'destroy']
        )->name('quizzes.questions.destroy');
        Route::get(
            'sop-videos/{sopVideo}/stream',
            [SopVideoController::class, 'stream']
        )->name('sop-videos.stream');

        Route::get(
            'sop-videos/{sopVideo}/preview',
            [SopVideoController::class, 'preview']
        )->name('sop-videos.preview');

        Route::resource('sop-videos', SopVideoController::class)
            ->except(['show']);
    });


/*
|--------------------------------------------------------------------------
| Crew
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'crew',
    'active.user',
])
    ->prefix('crew')
    ->name('crew.')
    ->group(function () {

    Route::get(
        '/dashboard',
        [
            CrewDashboardController::class,
            'index'
        ]
    )->name('dashboard');

    Route::get(
    '/sops',
    [
        CrewSopController::class,
        'index'
    ]
    )->name('sops.index');


    Route::get(
        '/sops/{sop}',
        [
            CrewSopController::class,
            'show'
        ]
    )->name('sops.show');


    Route::get(
        '/sops/{sop}/pages/{page}',
        [
            CrewSopController::class,
            'page'
        ]
    )->name('sops.pages.show');

    Route::get(
    '/sops/{sop}/pages/{page}/image',
    [
        CrewSopController::class,
        'pageImage'
    ]
    )->name('sops.pages.image');

    Route::post(
    '/sops/{sop}/pages/{page}/complete',
    [
        CrewSopController::class,
        'completePage'
    ]
)->name('sops.pages.complete');

    // Lanjutkan dari tahap terakhir yang belum selesai.
    Route::get(
        'learning/{sop}/continue',
        [LearningController::class, 'continue']
    )->name('learning.continue');

    // Quiz.
    Route::get(
        'quizzes/{quiz}',
        [LearningController::class, 'showQuiz']
    )->name('quizzes.show');

    Route::post(
        'quizzes/{quiz}/submit',
        [LearningController::class, 'submitQuiz']
    )->name('quizzes.submit');

    // Review quiz.
    Route::get(
        'quizzes/{quiz}/review',
        [LearningController::class, 'reviewQuiz']
    )->name('quizzes.review');

    // Video SOP.
    Route::get(
        'videos/{sopVideo}',
        [LearningController::class, 'showVideo']
    )->name('videos.show');

    Route::get(
        'videos/{sopVideo}/stream',
        [LearningController::class, 'streamVideo']
    )->name('videos.stream');

    Route::post(
        'videos/{sopVideo}/complete',
        [LearningController::class, 'completeVideo']
    )->name('videos.complete');

    Route::get('quizzes', [LearningController::class, 'indexQuizzes'])
    ->name('quizzes.index');

    Route::get('reviews', [LearningController::class, 'indexReviews'])
        ->name('reviews.index');

    Route::get('videos', [LearningController::class, 'indexVideos'])
        ->name('videos.index');

    });




require __DIR__.'/auth.php';
