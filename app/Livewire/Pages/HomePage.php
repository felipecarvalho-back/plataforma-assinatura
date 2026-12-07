<?php

namespace App\Livewire\Pages;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Plataforma de Assinatura de Cursos de TI')]
class HomePage extends Component
{
    public function render(): View
    {
        $categories = Category::query()
            ->withCount(['courses' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredCourses = Course::query()
            ->published()
            ->with('category')
            ->withCount('lessons')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $plans = Plan::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('price_cents')
            ->get();

        $stats = [
            'courses' => Course::query()->published()->count(),
            'lessons' => Lesson::query()
                ->whereHas('module.course', fn ($query) => $query->published())
                ->count(),
            'categories' => $categories->count(),
        ];

        return view('livewire.pages.home-page', [
            'categories' => $categories,
            'featuredCourses' => $featuredCourses,
            'plans' => $plans,
            'stats' => $stats,
        ]);
    }
}
