<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Services\CrewTrainingProgress;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $progress = CrewTrainingProgress::forCrew($user);
        $sops = $progress->sops;

        $sopProgress = $sops->map(function ($sop) use ($progress) {
            $pages = $sop->sections->flatMap(fn ($section) => $section->pages);
            $total = $pages->count();
            $completed = $pages->whereIn('id', $progress->completedPageIds)->count();

            return [
                'sop' => $sop,
                'total_pages' => $total,
                'completed_pages' => $completed,
                'percent' => $total > 0 ? (int) round($completed / $total * 100) : 0,
                'completed' => $total > 0 && $completed === $total,
                'next_page' => $progress->nextUnreadPage($sop),
            ];
        });

        $totalPages = $progress->pages->count();
        $completedPages = $progress->completedPageIds->count();
        $sopPercent = $totalPages > 0 ? (int) round($completedPages / $totalPages * 100) : 0;
        $allSopsCompleted = $progress->pagesCompleted();
        $nextLearningPage = $progress->nextUnreadPage();
        $videoAvailable = $progress->videos->isNotEmpty();
        $quizAvailable = $progress->quizzes->isNotEmpty();
        $videoUnlocked = $progress->videoUnlocked();
        $videoCompleted = $progress->videoCompleted();
        $quizUnlocked = $progress->quizUnlocked();
        $quizCompleted = $reviewUnlocked = $progress->reviewUnlocked();
        $reviewCompleted = $trainingCompleted = $progress->reviewCompleted();

        return view('crew.dashboard', compact(
            'user', 'sops', 'sopProgress', 'totalPages', 'completedPages',
            'sopPercent', 'allSopsCompleted', 'nextLearningPage', 'videoAvailable',
            'quizAvailable', 'videoUnlocked', 'videoCompleted', 'quizUnlocked',
            'quizCompleted', 'reviewUnlocked', 'reviewCompleted', 'trainingCompleted'
        ));
    }
}
