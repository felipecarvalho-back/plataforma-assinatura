<?php

namespace App\Livewire\Pages;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CourseShow extends Component
{
    public Course $course;

    public function mount(Course $course): void
    {
        $user = Auth::user();

        if (! $course->is_published && $user?->isAdmin() !== true) {
            abort(404);
        }

        $this->course = $course->load([
            'category',
            'modules.lessons',
        ]);
    }

    public function render(): View
    {
        $user = Auth::user();
        $firstLesson = $this->course->firstLesson();

        $completedLessonIds = [];
        $progressPercent = 0;

        if ($user !== null) {
            $lessonIds = $this->course->modules
                ->flatMap(fn ($module) => $module->lessons->pluck('id'))
                ->all();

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

        $nextLesson = $this->resolveNextLesson($completedLessonIds, $firstLesson);

        return view('livewire.pages.course-show', [
            'firstLesson' => $firstLesson,
            'nextLesson' => $nextLesson,
            'completedLessonIds' => $completedLessonIds,
            'progressPercent' => $progressPercent,
            'hasActiveSubscription' => $user?->hasActiveSubscription() ?? false,
        ])->title($this->course->title);
    }

    /**
     * @param  array<int, int>  $completedLessonIds
     */
    private function resolveNextLesson(array $completedLessonIds, ?Lesson $fallback): ?Lesson
    {
        foreach ($this->course->modules as $module) {
            foreach ($module->lessons as $lesson) {
                if (! in_array($lesson->id, $completedLessonIds, true)) {
                    return $lesson;
                }
            }
        }

        return $fallback;
    }
}
