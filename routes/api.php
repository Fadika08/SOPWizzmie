<?php

use App\Http\Controllers\Mobile\CrewTrainingController;
use App\Http\Middleware\CrewMobileToken;
use Illuminate\Support\Facades\Route;

Route::prefix('crew/v1')->group(function () {
    Route::post('session', [CrewTrainingController::class, 'login'])->middleware('throttle:15,1');

    Route::middleware([CrewMobileToken::class, 'throttle:240,1'])->group(function () {
        Route::delete('session', [CrewTrainingController::class, 'logout']);
        Route::get('training', [CrewTrainingController::class, 'training']);
        Route::get('media/{kind}/{id}', [CrewTrainingController::class, 'media'])
            ->whereIn('kind', ['page', 'image', 'video'])->whereNumber('id');
        Route::get('videos/{id}/embed', [CrewTrainingController::class, 'embed'])->whereNumber('id');
        Route::post('progress', [CrewTrainingController::class, 'sync']);
        Route::post('quizzes/{id}/start', [CrewTrainingController::class, 'startQuiz'])->whereNumber('id');
    });
});