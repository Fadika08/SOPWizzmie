<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SopPage;
use App\Models\SopVideo;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

final class CrewMobileTraining
{
    public function __construct(private readonly CrewTrainingProgress $training)
    {
        (new Collection($this->training->pages->all()))->loadMissing(['images', 'section']);
        $this->training->quizzes->loadMissing('questions.options');
    }

    public function revision(): string
    {
        $models = [
            $this->training->sops->map(fn ($sop) => [$sop->id, $sop->title, $sop->version]),
            $this->training->pages->map(fn ($page) => [
                $page->getAttributes(), $page->section->title, $page->images->map->getAttributes(),
            ]),
            $this->training->videos->map->getAttributes(),
            $this->training->quizzes->map(fn ($quiz) => [
                $quiz->getAttributes(), $quiz->questions->map(fn ($q) => [
                    $q->getAttributes(), $q->options->sortBy('id')->map->getAttributes()->values(),
                ]),
            ]),
        ];

        return hash_hmac('sha256', json_encode($models, JSON_THROW_ON_ERROR), (string) config('app.key'));
    }

    public function asset(string $kind, int $id): ?array
    {
        $disk = 'local';
        $path = match ($kind) {
            'page' => $this->training->pages->firstWhere('id', $id)?->page_image,
            'image' => $this->training->pages->flatMap(fn (SopPage $page) => $page->images)->firstWhere('id', $id)?->path,
            'video' => $this->training->videos->first(fn (SopVideo $video) => $video->id === $id && $video->video_source === 'upload')?->video_path,
            default => null,
        };
        if (!$path) {
            return null;
        }
        if ($kind === 'image' && !Storage::disk('local')->exists($path)) {
            $disk = 'public';
        }

        return [$disk, $path];
    }

    public function snapshot(): array
    {
        $snapshot = $this->training;
        $attempts = $snapshot->attempts;
        $canReview = $snapshot->reviewUnlocked();
        if ($canReview) {
            $attempts->loadMissing('answers');
        }

        return [
            'revision' => $this->revision(),
            'sops' => $snapshot->sops->map(fn ($sop) => [
                'id' => $sop->id, 'title' => $sop->title, 'version' => $sop->version,
            ])->values(),
            'pages' => $snapshot->pages->map(fn (SopPage $page) => [
                'id' => $page->id,
                'sop_id' => $page->section->sop_id,
                'section' => $page->section->title,
                'title' => $page->title,
                'html' => $page->page_type === 'image' ? '' : ($page->content ?? ''),
                'seconds' => max(0, (int) $page->minimum_read_seconds),
                'media' => array_values(array_filter([
                    $page->page_type === 'image' && $page->page_image ? "page/{$page->id}" : null,
                    ...$page->images->map(fn ($image) => "image/{$image->id}")->all(),
                ])),
                'completed' => $snapshot->completedPageIds->contains($page->id),
            ])->values(),
            'videos' => $snapshot->videos->map(fn (SopVideo $video) => [
                'id' => $video->id, 'title' => $video->title, 'sop_id' => $video->sop_id,
                'description' => $video->description,
                'source' => $video->video_source,
                'media' => $video->video_source === 'upload' && $video->video_path ? "video/{$video->id}" : null,
                'linked' => $video->crew_embed_url !== null,
                'sharepoint' => $video->crew_share_point_url !== null,
                'completed' => $snapshot->completedVideoIds->contains($video->id),
            ])->values(),
            'quizzes' => $snapshot->quizzes->map(function (Quiz $quiz) use ($attempts, $canReview) {
                $attempt = $attempts->get($quiz->id);
                $submitted = $attempt?->status === 'submitted';

                return [
                    'id' => $quiz->id, 'sop_id' => $quiz->sop_id, 'title' => $quiz->title,
                    'time_limit' => (int) $quiz->time_limit_minutes,
                    'passing_score' => $quiz->passing_score,
                    'submitted' => $submitted,
                    'reviewed' => $canReview && (bool) $attempt?->reviewed_at,
                    'score' => $canReview ? $attempt?->score : null,
                    'questions' => !$submitted && $quiz->time_limit_minutes
                        ? []
                        : $this->questions($quiz, $canReview ? $attempt : null),
                ];
            })->values(),
        ];
    }

    public function questions(Quiz $quiz, ?QuizAttempt $review = null): array
    {
        return $quiz->questions->map(fn ($question) => [
            'id' => $question->id,
            'text' => $question->question_text,
            'options' => $question->options->sortBy([['sort_order', 'asc'], ['id', 'asc']])->map(fn ($option) => [
                'id' => $option->id, 'text' => $option->option_text,
            ])->values()->all(),
        ] + ($review ? [
            'correct' => $question->options->firstWhere('is_correct', true)?->id,
            'selected' => $review->answers->firstWhere('question_id', $question->id)?->selected_option_id,
            'explanation' => $question->explanation,
        ] : []))->values()->all();
    }
}