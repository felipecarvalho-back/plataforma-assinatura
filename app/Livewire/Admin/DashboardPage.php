<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Admin — Visão Geral')]
class DashboardPage extends Component
{
    public function render(): View
    {
        $totalStudents = User::query()
            ->where('role', UserRole::Student)
            ->count();

        $activeSubscriptionsCount = Subscription::query()
            ->valid()
            ->count();

        $estimatedMrrCents = Subscription::query()
            ->valid()
            ->with('plan')
            ->get()
            ->sum(function (Subscription $subscription): int {
                $plan = $subscription->plan;

                if ($plan === null) {
                    return 0;
                }

                return $plan->billing_cycle->durationInDays() >= 365
                    ? (int) round($plan->price_cents / 12)
                    : $plan->price_cents;
            });

        $publishedCoursesCount = Course::query()->published()->count();
        $totalLessonsCount = Lesson::query()->count();

        $latestSubscriptions = Subscription::query()
            ->with(['user', 'plan'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('livewire.admin.dashboard-page', [
            'totalStudents' => $totalStudents,
            'activeSubscriptionsCount' => $activeSubscriptionsCount,
            'formattedMrr' => 'R$ '.number_format($estimatedMrrCents / 100, 2, ',', '.'),
            'publishedCoursesCount' => $publishedCoursesCount,
            'totalLessonsCount' => $totalLessonsCount,
            'latestSubscriptions' => $latestSubscriptions,
        ]);
    }
}
