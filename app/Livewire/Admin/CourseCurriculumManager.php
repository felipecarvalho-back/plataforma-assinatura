<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class CourseCurriculumManager extends Component
{
    use WithFileUploads;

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

    /** @var TemporaryUploadedFile|null */
    public mixed $lessonAttachment = null;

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

    public function moveModule(int $moduleId, string $direction): void
    {
        $modules = $this->course->modules()->get()->values();
        $index = $modules->search(fn (CourseModule $item): bool => $item->id === $moduleId);

        if (! is_int($index)) {
            return;
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;
        $current = $modules->get($index);
        $target = $modules->get($swapIndex);

        if ($current === null || $target === null) {
            return;
        }

        $currentOrder = $current->sort_order;
        $targetOrder = $target->sort_order === $currentOrder
            ? ($direction === 'up' ? max(1, $currentOrder - 1) : $currentOrder + 1)
            : $target->sort_order;

        $current->update(['sort_order' => $targetOrder]);
        $target->update(['sort_order' => $currentOrder]);

        $this->course->load(['modules.lessons']);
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
        $this->lessonAttachment = null;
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
            'lessonAttachment',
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
            'lessonAttachment' => ['nullable', 'file', 'mimes:pdf,zip,txt,md', 'max:10240'],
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

        if ($this->lessonAttachment instanceof TemporaryUploadedFile) {
            $storedPath = $this->lessonAttachment->store('lessons/attachments', 'local');

            if (is_string($storedPath)) {
                $attributes['attachment_path'] = $storedPath;
                $attributes['attachment_name'] = $this->lessonAttachment->getClientOriginalName();
            }
        }

        if ($this->editingLessonId !== null) {
            $lesson = Lesson::query()
                ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
                ->findOrFail($this->editingLessonId);

            if (isset($attributes['attachment_path']) && $lesson->attachment_path !== null) {
                Storage::disk('local')->delete($lesson->attachment_path);
            }

            $lesson->update($attributes);
            session()->flash('success', 'Aula atualizada com sucesso.');
        } else {
            Lesson::create($attributes);
            session()->flash('success', 'Aula adicionada com sucesso.');
        }

        $this->cancelLessonEdit();
        $this->course->load(['modules.lessons']);
    }

    public function moveLesson(int $lessonId, string $direction): void
    {
        $lesson = Lesson::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
            ->findOrFail($lessonId);

        $siblings = Lesson::query()
            ->where('course_module_id', $lesson->course_module_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $siblings->search(fn (Lesson $item): bool => $item->id === $lesson->id);

        if (! is_int($index)) {
            return;
        }

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;
        $target = $siblings->get($swapIndex);

        if ($target === null) {
            return;
        }

        $currentOrder = $lesson->sort_order;
        $targetOrder = $target->sort_order === $currentOrder
            ? ($direction === 'up' ? max(1, $currentOrder - 1) : $currentOrder + 1)
            : $target->sort_order;

        $lesson->update(['sort_order' => $targetOrder]);
        $target->update(['sort_order' => $currentOrder]);

        $this->course->load(['modules.lessons']);
    }

    public function removeLessonAttachment(int $lessonId): void
    {
        $lesson = Lesson::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
            ->findOrFail($lessonId);

        if ($lesson->attachment_path !== null) {
            Storage::disk('local')->delete($lesson->attachment_path);
            $lesson->update([
                'attachment_path' => null,
                'attachment_name' => null,
            ]);
        }

        $this->course->load(['modules.lessons']);
        session()->flash('success', 'Material complementar removido.');
    }

    public function deleteLesson(int $lessonId): void
    {
        $lesson = Lesson::query()
            ->whereHas('module', fn ($q) => $q->where('course_id', $this->course->id))
            ->findOrFail($lessonId);

        if ($lesson->attachment_path !== null) {
            Storage::disk('local')->delete($lesson->attachment_path);
        }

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
