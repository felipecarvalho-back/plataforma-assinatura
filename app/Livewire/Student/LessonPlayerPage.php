<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class LessonPlayerPage extends Component
{
    public Course $course;

    public Lesson $lesson;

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

    public function toggleComplete(): void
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
        }

        $isCompleted = in_array($this->lesson->id, $completedLessonIds, true);

        return view('livewire.student.lesson-player-page', [
            'canWatch' => $canWatch,
            'isCompleted' => $isCompleted,
            'completedLessonIds' => $completedLessonIds,
            'progressPercent' => $progressPercent,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
        ])->title($this->lesson->title.' — '.$this->course->title);
    }
}
