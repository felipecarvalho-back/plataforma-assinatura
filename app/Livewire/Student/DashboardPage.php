<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Meu Painel')]
class DashboardPage extends Component
{
    public function render(): View
    {
        $user = Auth::user();

        if ($user === null) {
            abort(401);
        }

        $activeSubscription = $user->activeSubscription();

        $completedLessonsCount = $user->lessonProgress()
            ->whereNotNull('completed_at')
            ->count();

        $recentProgress = LessonProgress::query()
            ->where('user_id', $user->id)
            ->with(['lesson.module.course.category'])
            ->orderByDesc('last_watched_at')
            ->limit(4)
            ->get();

        $courses = Course::query()
            ->published()
            ->with('category')
            ->withCount('lessons')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $courseProgress = [];

        foreach ($courses as $course) {
            $courseProgress[$course->id] = $course->completionPercentageFor($user);
        }

        $certificates = $user->certificates()
            ->with('course')
            ->orderByDesc('issued_at')
            ->get();

        return view('livewire.student.dashboard-page', [
            'user' => $user,
            'activeSubscription' => $activeSubscription,
            'completedLessonsCount' => $completedLessonsCount,
            'recentProgress' => $recentProgress,
            'courses' => $courses,
            'courseProgress' => $courseProgress,
            'certificates' => $certificates,
        ]);
    }
}
