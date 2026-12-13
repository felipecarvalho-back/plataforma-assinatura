<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Plan;
use App\Models\User;
use App\Services\Subscriptions\SubscriptionService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Admin — Alunos')]
class StudentManager extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    public ?int $selectedStudentId = null;

    public ?int $courtesyPlanId = null;

    public int $courtesyDays = 30;

    public function mount(): void
    {
        $this->courtesyPlanId = Plan::query()->active()->orderBy('sort_order')->value('id');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function selectForCourtesy(int $studentId): void
    {
        $this->selectedStudentId = $studentId;
    }

    public function cancelCourtesy(): void
    {
        $this->selectedStudentId = null;
        $this->courtesyDays = 30;
    }

    public function grantCourtesy(SubscriptionService $service): void
    {
        $validated = $this->validate([
            'selectedStudentId' => ['required', 'integer', 'exists:users,id'],
            'courtesyPlanId' => ['required', 'integer', 'exists:plans,id'],
            'courtesyDays' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        $student = User::query()
            ->where('role', UserRole::Student)
            ->whereKey($validated['selectedStudentId'])
            ->firstOrFail();

        $plan = Plan::query()
            ->whereKey($validated['courtesyPlanId'])
            ->firstOrFail();

        $service->grantCourtesy($student, $plan, (int) $validated['courtesyDays']);

        session()->flash('success', "Acesso cortesia ({$validated['courtesyDays']} dias) concedido para {$student->name}.");
        $this->cancelCourtesy();
    }

    public function render(): View
    {
        $students = User::query()
            ->where('role', UserRole::Student)
            ->with(['subscriptions' => fn ($query) => $query->valid()->with('plan')])
            ->withCount([
                'lessonProgress as completed_lessons_count' => fn ($query) => $query->whereNotNull('completed_at'),
                'certificates',
            ])
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';
                $query->where(function ($sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            })
            ->orderByDesc('id')
            ->paginate(12);

        $plans = Plan::query()
            ->active()
            ->orderBy('sort_order')
            ->get();

        return view('livewire.admin.student-manager', [
            'students' => $students,
            'plans' => $plans,
        ]);
    }
}
