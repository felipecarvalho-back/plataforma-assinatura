<?php

namespace App\Livewire\Pages;

use App\Enums\CourseLevel;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Catálogo de Cursos e Trilhas')]
class CourseCatalog extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $level = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedLevel(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $slug): void
    {
        $this->category = $this->category === $slug ? '' : $slug;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'level']);
        $this->resetPage();
    }

    public function render(): View
    {
        $categories = Category::query()
            ->withCount(['courses' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $courses = Course::query()
            ->published()
            ->with('category')
            ->withCount('lessons')
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';
                $query->where(function ($subQuery) use ($term): void {
                    $subQuery->where('title', 'like', $term)
                        ->orWhere('summary', 'like', $term)
                        ->orWhere('instructor_name', 'like', $term);
                });
            })
            ->when($this->category !== '', function ($query): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $this->category));
            })
            ->when($this->level !== '', function ($query): void {
                $query->where('level', $this->level);
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('livewire.pages.course-catalog', [
            'categories' => $categories,
            'courses' => $courses,
            'levels' => CourseLevel::cases(),
        ]);
    }
}
