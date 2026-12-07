<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class CourseCurriculumManager extends Component
{
    public Course $course;

    // Module form
    public string $moduleTitle = '';

    public string $moduleDescription = '';

    public int $moduleSortOrder = 1;

    // Lesson form
    public ?int $editingLessonId = null;

    public ?int $lessonModuleId = null;

    public string $lessonTitle = '';

    public string $lessonSlug = '';

    public string $lessonSummary = '';

    public string $lessonContent = '';

    public string $lessonVideoUrl = '';

    public int $lessonDurationMinutes = 15;

    public bool $lessonIsFreePreview = false;

    public int $lessonSortOrder = 1;

    public function mount(Course $course): void
    {
        $this->course = $course->load(['modules.lessons']);
        $this->moduleSortOrder = $this->course->modules->count() + 1;
        $this->lessonModuleId = $this->course->modules->first()?->id;
    }

    public function updatedLessonTitle(string $value): void
    {
        if ($this->editingLessonId === null) {
            $this->lessonSlug = Str::slug($value);
        }
    }

    public function addModule(): void
    {
        $validated = $this->validate([
            'moduleTitle' => ['required', 'string', 'max:180'],
            'moduleDescription' => ['nullable', 'string', 'max:255'],
            'moduleSortOrder' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $module = CourseModule::create([
            'course_id' => $this->course->id,
            'title' => $validated['moduleTitle'],
            'description' => $validated['moduleDescription'] ?: null,
            'sort_order' => $validated['moduleSortOrder'],
        ]);

        $this->reset(['moduleTitle', 'moduleDescription']);
        $this->course->load(['modules.lessons']);
        $this->moduleSortOrder = $this->course->modules->count() + 1;
        $this->lessonModuleId ??= $module->id;

        session()->flash('success', 'Módulo adicionado ao curso.');
    }

    public function deleteModule(int $moduleId): void
    {
        $module = CourseModule::query()
            ->where('course_id', $this->course->id)
            ->findOrFail($moduleId);

        $module->delete();
        $this->course->load(['modules.lessons']);
        $this->lessonModuleId = $this->course->modules->first()?->id;

        session()->flash('success', 'Módulo removido.');
    }

    public function editLesson(int $lessonId): void
    {
        $lesson = Lesson::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
            ->findOrFail($lessonId);

        $this->editingLessonId = $lesson->id;
        $this->lessonModuleId = $lesson->course_module_id;
        $this->lessonTitle = $lesson->title;
        $this->lessonSlug = $lesson->slug;
        $this->lessonSummary = $lesson->summary ?? '';
        $this->lessonContent = $lesson->content ?? '';
        $this->lessonVideoUrl = $lesson->video_url ?? '';
        $this->lessonDurationMinutes = $lesson->duration_minutes;
        $this->lessonIsFreePreview = $lesson->is_free_preview;
        $this->lessonSortOrder = $lesson->sort_order;
    }

    public function cancelLessonEdit(): void
    {
        $this->reset([
            'editingLessonId',
            'lessonTitle',
            'lessonSlug',
            'lessonSummary',
            'lessonContent',
            'lessonVideoUrl',
            'lessonIsFreePreview',
        ]);
        $this->lessonDurationMinutes = 15;
        $this->lessonSortOrder = 1;
    }

    public function saveLesson(): void
    {
        $this->lessonSlug = $this->lessonSlug !== ''
            ? Str::slug($this->lessonSlug)
            : Str::slug($this->lessonTitle);

        $validated = $this->validate([
            'lessonModuleId' => [
                'required',
                'integer',
                Rule::exists('course_modules', 'id')->where('course_id', $this->course->id),
            ],
            'lessonTitle' => ['required', 'string', 'max:180'],
            'lessonSlug' => [
                'required',
                'string',
                'max:200',
                Rule::unique('lessons', 'slug')
                    ->where('course_module_id', $this->lessonModuleId)
                    ->ignore($this->editingLessonId),
            ],
            'lessonSummary' => ['nullable', 'string', 'max:1000'],
            'lessonContent' => ['nullable', 'string'],
            'lessonVideoUrl' => ['nullable', 'string', 'max:255'],
            'lessonDurationMinutes' => ['required', 'integer', 'min:1', 'max:600'],
            'lessonIsFreePreview' => ['boolean'],
            'lessonSortOrder' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $attributes = [
            'course_module_id' => $validated['lessonModuleId'],
            'title' => $validated['lessonTitle'],
            'slug' => $validated['lessonSlug'],
            'summary' => $validated['lessonSummary'] ?: null,
            'content' => $validated['lessonContent'] ?: null,
            'video_url' => $validated['lessonVideoUrl'] ?: null,
            'duration_minutes' => $validated['lessonDurationMinutes'],
            'is_free_preview' => $validated['lessonIsFreePreview'],
            'sort_order' => $validated['lessonSortOrder'],
        ];

        if ($this->editingLessonId !== null) {
            $lesson = Lesson::query()
                ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
                ->findOrFail($this->editingLessonId);
            $lesson->update($attributes);
            session()->flash('success', 'Aula atualizada com sucesso.');
        } else {
            Lesson::create($attributes);
            session()->flash('success', 'Aula adicionada com sucesso.');
        }

        $this->cancelLessonEdit();
        $this->course->load(['modules.lessons']);
    }

    public function deleteLesson(int $lessonId): void
    {
        $lesson = Lesson::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
            ->findOrFail($lessonId);

        $lesson->delete();
        $this->course->load(['modules.lessons']);

        session()->flash('success', 'Aula removida.');
    }

    public function render(): View
    {
        return view('livewire.admin.course-curriculum-manager')
            ->title('Conteúdo — '.$this->course->title);
    }
}
