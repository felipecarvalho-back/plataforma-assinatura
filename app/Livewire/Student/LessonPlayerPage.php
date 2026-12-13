<?php

namespace App\Livewire\Student;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonComment;
use App\Models\LessonProgress;
use App\Services\Certificates\CertificateService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class LessonPlayerPage extends Component
{
    public Course $course;

    public Lesson $lesson;

    public string $commentBody = '';

    public ?int $replyingToId = null;

    public string $replyBody = '';

    public function mount(Course $course, Lesson $lesson): void
    {
        $user = Auth::user();

        if (! $course->is_published && $user?->isAdmin() !== true) {
            abort(404);
        }

        $lesson->loadMissing('module');

        if ($lesson->module?->course_id !== $course->id) {
            abort(404);
        }

        $this->course = $course->load(['category', 'modules.lessons']);
        $this->lesson = $lesson;

        if ($user !== null && Gate::allows('view', $this->lesson)) {
            LessonProgress::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'lesson_id' => $this->lesson->id,
                ],
                [
                    'last_watched_at' => now(),
                ],
            );
        }
    }

    public function toggleComplete(CertificateService $certificateService): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(403);
        }

        Gate::authorize('view', $this->lesson);

        $progress = LessonProgress::query()->firstOrNew([
            'user_id' => $user->id,
            'lesson_id' => $this->lesson->id,
        ]);

        $progress->completed_at = $progress->completed_at === null ? now() : null;
        $progress->last_watched_at = now();
        $progress->save();

        if ($progress->completed_at !== null) {
            $certificateService->issueIfCompleted($user, $this->course);
        }
    }

    public function postComment(): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(403);
        }

        Gate::authorize('view', $this->lesson);

        $validated = $this->validate([
            'commentBody' => ['required', 'string', 'min:3', 'max:1500'],
        ]);

        LessonComment::create([
            'lesson_id' => $this->lesson->id,
            'user_id' => $user->id,
            'parent_id' => null,
            'body' => trim($validated['commentBody']),
        ]);

        $this->reset('commentBody');
    }

    public function startReply(int $commentId): void
    {
        $this->replyingToId = $commentId;
        $this->replyBody = '';
    }

    public function cancelReply(): void
    {
        $this->reset(['replyingToId', 'replyBody']);
    }

    public function postReply(): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(403);
        }

        Gate::authorize('view', $this->lesson);

        $validated = $this->validate([
            'replyingToId' => ['required', 'integer'],
            'replyBody' => ['required', 'string', 'min:2', 'max:1500'],
        ]);

        $parent = LessonComment::query()
            ->where('lesson_id', $this->lesson->id)
            ->whereNull('parent_id')
            ->whereKey($validated['replyingToId'])
            ->firstOrFail();

        LessonComment::create([
            'lesson_id' => $this->lesson->id,
            'user_id' => $user->id,
            'parent_id' => $parent->id,
            'body' => trim($validated['replyBody']),
        ]);

        $this->reset(['replyingToId', 'replyBody']);
    }

    public function deleteComment(int $commentId): void
    {
        $user = Auth::user();

        if ($user === null) {
            abort(403);
        }

        $comment = LessonComment::query()
            ->where('lesson_id', $this->lesson->id)
            ->findOrFail($commentId);

        if ($comment->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $comment->delete();
    }

    public function render(): View
    {
        $user = Auth::user();
        $canWatch = Gate::allows('view', $this->lesson);

        $orderedLessons = $this->course->modules
            ->flatMap(fn ($module) => $module->lessons)
            ->values();

        $currentIndex = $orderedLessons->search(fn (Lesson $item): bool => $item->id === $this->lesson->id);

        $previousLesson = is_int($currentIndex) && $currentIndex > 0
            ? $orderedLessons->get($currentIndex - 1)
            : null;

        $nextLesson = is_int($currentIndex) && $currentIndex < ($orderedLessons->count() - 1)
            ? $orderedLessons->get($currentIndex + 1)
            : null;

        $completedLessonIds = [];
        $progressPercent = 0;
        $certificate = null;

        if ($user !== null) {
            $lessonIds = $orderedLessons->pluck('id')->all();

            if ($lessonIds !== []) {
                $completedLessonIds = LessonProgress::query()
                    ->where('user_id', $user->id)
                    ->whereNotNull('completed_at')
                    ->whereIn('lesson_id', $lessonIds)
                    ->pluck('lesson_id')
                    ->all();
            }

            $progressPercent = $this->course->completionPercentageFor($user);

            $certificate = Certificate::query()
                ->where('user_id', $user->id)
                ->where('course_id', $this->course->id)
                ->first();
        }

        $isCompleted = in_array($this->lesson->id, $completedLessonIds, true);

        $comments = $canWatch
            ? LessonComment::query()
                ->where('lesson_id', $this->lesson->id)
                ->whereNull('parent_id')
                ->with(['user', 'replies.user'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
            : new Collection;

        return view('livewire.student.lesson-player-page', [
            'canWatch' => $canWatch,
            'isCompleted' => $isCompleted,
            'completedLessonIds' => $completedLessonIds,
            'progressPercent' => $progressPercent,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
            'certificate' => $certificate,
            'comments' => $comments,
        ])->title($this->lesson->title.' — '.$this->course->title);
    }
}
