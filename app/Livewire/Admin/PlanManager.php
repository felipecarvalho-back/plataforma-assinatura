<?php

namespace App\Livewire\Admin;

use App\Enums\BillingCycle;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Admin — Planos')]
class PlanManager extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public string $priceReais = '59,90';

    public string $billing_cycle = 'monthly';

    public string $featuresText = '';

    public bool $is_featured = false;

    public bool $is_active = true;

    public int $sort_order = 1;

    public function updatedName(string $value): void
    {
        if ($this->editingId === null) {
            $this->slug = Str::slug($value);
        }
    }

    public function edit(int $planId): void
    {
        $plan = Plan::query()->findOrFail($planId);

        $this->editingId = $plan->id;
        $this->name = $plan->name;
        $this->slug = $plan->slug;
        $this->description = $plan->description ?? '';
        $this->priceReais = number_format($plan->price_cents / 100, 2, ',', '');
        $this->billing_cycle = $plan->billing_cycle->value;
        $this->featuresText = implode("\n", $plan->features ?? []);
        $this->is_featured = $plan->is_featured;
        $this->is_active = $plan->is_active;
        $this->sort_order = $plan->sort_order;
    }

    public function cancelEdit(): void
    {
        $this->reset([
            'editingId',
            'name',
            'slug',
            'description',
            'featuresText',
            'is_featured',
        ]);
        $this->priceReais = '59,90';
        $this->billing_cycle = BillingCycle::Monthly->value;
        $this->is_active = true;
        $this->sort_order = 1;
    }

    public function save(): void
    {
        $this->slug = $this->slug !== '' ? Str::slug($this->slug) : Str::slug($this->name);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:140',
                Rule::unique('plans', 'slug')->ignore($this->editingId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'priceReais' => ['required', 'string', 'regex:/^\d+([,\.]\d{1,2})?$/'],
            'billing_cycle' => ['required', Rule::enum(BillingCycle::class)],
            'featuresText' => ['required', 'string'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
        ]);

        $normalizedPrice = (float) str_replace(',', '.', $validated['priceReais']);
        $priceCents = (int) round($normalizedPrice * 100);

        $features = collect(explode("\n", $validated['featuresText']))
            ->map(fn (string $line): string => trim($line))
            ->filter(fn (string $line): bool => $line !== '')
            ->values()
            ->all();

        $attributes = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?: null,
            'price_cents' => $priceCents,
            'billing_cycle' => $validated['billing_cycle'],
            'features' => $features,
            'is_featured' => $validated['is_featured'],
            'is_active' => $validated['is_active'],
            'sort_order' => $validated['sort_order'],
        ];

        if ($this->editingId !== null) {
            $plan = Plan::query()->findOrFail($this->editingId);
            $plan->update($attributes);
            session()->flash('success', 'Plano atualizado com sucesso.');
        } else {
            Plan::create($attributes);
            session()->flash('success', 'Plano criado com sucesso.');
        }

        $this->cancelEdit();
    }

    public function toggleActive(int $planId): void
    {
        $plan = Plan::query()->findOrFail($planId);
        $plan->update(['is_active' => ! $plan->is_active]);
    }

    public function render(): View
    {
        $plans = Plan::query()
            ->withCount('subscriptions')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('livewire.admin.plan-manager', [
            'plans' => $plans,
            'billingCycles' => BillingCycle::cases(),
        ]);
    }
}
