<?php

namespace App\Livewire\Admin;

use App\Enums\CourseLevel;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Admin — Cursos')]
class CourseManager extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;

    public ?int $category_id = null;

    public string $title = '';

    public string $slug = '';

    public string $summary = '';

    public string $description = '';

    public string $instructor_name = '';

    public string $level = 'beginner';

    public string $thumbnail_url = '';

    /** @var TemporaryUploadedFile|null */
    public mixed $thumbnailUpload = null;

    public int $estimated_hours = 8;

    public bool $is_published = true;

    public bool $is_featured = false;

    public function mount(): void
    {
        $this->category_id = Category::query()->orderBy('sort_order')->value('id');
    }

    public function updatedTitle(string $value): void
    {
        if ($this->editingId === null) {
            $this->slug = Str::slug($value);
        }
    }

    public function edit(int $courseId): void
    {
        $course = Course::query()->findOrFail($courseId);

        $this->editingId = $course->id;
        $this->category_id = $course->category_id;
        $this->title = $course->title;
        $this->slug = $course->slug;
        $this->summary = $course->summary;
        $this->description = $course->description;
        $this->instructor_name = $course->instructor_name;
        $this->level = $course->level->value;
        $this->thumbnail_url = $course->thumbnail_url ?? '';
        $this->thumbnailUpload = null;
        $this->estimated_hours = $course->estimated_hours;
        $this->is_published = $course->is_published;
        $this->is_featured = $course->is_featured;
    }

    public function cancelEdit(): void
    {
        $this->reset([
            'editingId',
            'title',
            'slug',
            'summary',
            'description',
            'instructor_name',
            'thumbnail_url',
            'thumbnailUpload',
            'is_featured',
        ]);
        $this->level = CourseLevel::Beginner->value;
        $this->estimated_hours = 8;
        $this->is_published = true;
        $this->category_id = Category::query()->orderBy('sort_order')->value('id');
    }

    public function save(): void
    {
        $this->slug = $this->slug !== '' ? Str::slug($this->slug) : Str::slug($this->title);

        $validated = $this->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:200',
                Rule::unique('courses', 'slug')->ignore($this->editingId),
            ],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'instructor_name' => ['required', 'string', 'max:120'],
            'level' => ['required', Rule::enum(CourseLevel::class)],
            'thumbnail_url' => ['nullable', 'string', 'max:255'],
            'thumbnailUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'estimated_hours' => ['required', 'integer', 'min:1', 'max:500'],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
        ]);

        $thumbnailPath = $validated['thumbnail_url'] ?: null;

        if ($this->thumbnailUpload instanceof TemporaryUploadedFile) {
            $stored = $this->thumbnailUpload->store('courses/thumbnails', 'public');

            if (is_string($stored)) {
                $thumbnailPath = $stored;
            }
        }

        $attributes = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'instructor_name' => $validated['instructor_name'],
            'level' => $validated['level'],
            'thumbnail_url' => $thumbnailPath,
            'estimated_hours' => $validated['estimated_hours'],
            'is_published' => $validated['is_published'],
            'is_featured' => $validated['is_featured'],
            'published_at' => $validated['is_published'] ? now() : null,
        ];

        if ($this->editingId !== null) {
            $course = Course::query()->findOrFail($this->editingId);
            $course->update($attributes);
            session()->flash('success', 'Curso atualizado com sucesso.');
        } else {
            Course::create($attributes);
            session()->flash('success', 'Curso criado com sucesso.');
        }

        $this->cancelEdit();
    }

    public function togglePublish(int $courseId): void
    {
        $course = Course::query()->findOrFail($courseId);
        $published = ! $course->is_published;

        $course->update([
            'is_published' => $published,
            'published_at' => $published ? ($course->published_at ?? now()) : null,
        ]);
    }

    public function render(): View
    {
        $courses = Course::query()
            ->with('category')
            ->withCount(['modules', 'lessons'])
            ->orderByDesc('id')
            ->get();

        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.course-manager', [
            'courses' => $courses,
            'categories' => $categories,
            'levels' => CourseLevel::cases(),
        ]);
    }
}
