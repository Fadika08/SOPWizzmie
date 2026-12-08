<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Sop;
use App\Models\SopPage;
use App\Models\SopPageProgress;
use App\Models\SopVideo;
use App\Models\SopVideoProgress;
use App\Models\User;
use Illuminate\Support\Collection;

final class CrewTrainingProgress
{
    public function __construct(
        public readonly Collection $sops,
        public readonly Collection $pages,
        public readonly Collection $completedPageIds,
        public readonly Collection $videos,
        public readonly Collection $completedVideoIds,
        public readonly Collection $quizzes,
        public readonly Collection $attempts,
    ) {}

    public static function forCrew(User $user): self
    {
        $sops = Sop::query()->forUser($user)
            ->with([
                'sections' => fn ($query) => $query->where('is_active', true)->orderBy('id'),
                'sections.pages' => fn ($query) => $query->where('is_active', true)->orderBy('id'),
            ])
            ->orderBy('title')->orderBy('id')->get();
        $sopIds = $sops->modelKeys();
        $pages = $sops->flatMap(fn (Sop $sop) => $sop->sections->flatMap(fn ($section) => $section->pages));

        $completedPageIds = SopPageProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('sop_id', $sopIds)
            ->whereIn('sop_page_id', $pages->pluck('id'))
            ->whereNotNull('completed_at')
            ->distinct()->pluck('sop_page_id');

        $videos = SopVideo::query()->with('sop')->whereIn('sop_id', $sopIds)
            ->where('is_active', true)->orderBy('sop_id')->get();
        $completedVideoIds = SopVideoProgress::query()->where('user_id', $user->id)
            ->whereIn('sop_video_id', $videos->modelKeys())->pluck('sop_video_id');

        $quizzes = Quiz::query()->with('sop')->whereIn('sop_id', $sopIds)
            ->where('is_active', true)->orderBy('sop_id')->get();
        $attempts = QuizAttempt::query()->where('user_id', $user->id)
            ->whereIn('quiz_id', $quizzes->modelKeys())->get()->keyBy('quiz_id');

        return new self($sops, $pages, $completedPageIds, $videos, $completedVideoIds, $quizzes, $attempts);
    }

    public function pagesCompleted(): bool
    {
        return $this->pages->isNotEmpty() && $this->pages->count() === $this->completedPageIds->count();
    }

    public function videoUnlocked(): bool
    {
        return $this->pagesCompleted() && $this->videos->isNotEmpty();
    }

    public function videoCompleted(): bool
    {
        return $this->videoUnlocked() && $this->videos->count() === $this->completedVideoIds->count();
    }

    public function quizUnlocked(): bool
    {
        return $this->videoCompleted() && $this->quizzes->isNotEmpty();
    }

    public function reviewUnlocked(): bool
    {
        return $this->quizUnlocked() && $this->quizzes->every(
            fn (Quiz $quiz) => $this->attempts->get($quiz->id)?->status === 'submitted',
        );
    }

    public function reviewCompleted(): bool
    {
        return $this->reviewUnlocked() && $this->quizzes->every(
            fn (Quiz $quiz) => $this->attempts->get($quiz->id)?->reviewed_at !== null,
        );
    }

    public function nextUnreadPage(?Sop $sop = null): ?SopPage
    {
        $pages = $sop ? $this->sops->find($sop->id)?->sections->flatMap(fn ($section) => $section->pages) : $this->pages;

        return $pages?->first(fn ($page) => !$this->completedPageIds->contains($page->id));
    }
}
