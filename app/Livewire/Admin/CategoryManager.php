<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Admin — Trilhas e Categorias')]
class CategoryManager extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public string $color = 'indigo';

    public int $sort_order = 1;

    public function updatedName(string $value): void
    {
        if ($this->editingId === null) {
            $this->slug = Str::slug($value);
        }
    }

    public function edit(int $categoryId): void
    {
        $category = Category::query()->findOrFail($categoryId);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description ?? '';
        $this->color = $category->color;
        $this->sort_order = $category->sort_order;
    }

    public function cancelEdit(): void
    {
        $this->reset(['editingId', 'name', 'slug', 'description']);
        $this->color = 'indigo';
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
                Rule::unique('categories', 'slug')->ignore($this->editingId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['required', 'string', Rule::in(['indigo', 'violet', 'emerald', 'cyan'])],
            'sort_order' => ['integer', 'min:0', 'max:999'],
        ]);

        $attributes = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?: null,
            'color' => $validated['color'],
            'sort_order' => $validated['sort_order'],
        ];

        if ($this->editingId !== null) {
            $category = Category::query()->findOrFail($this->editingId);
            $category->update($attributes);
            session()->flash('success', 'Trilha atualizada com sucesso.');
        } else {
            Category::create($attributes);
            session()->flash('success', 'Trilha criada com sucesso.');
        }

        $this->cancelEdit();
    }

    public function delete(int $categoryId): void
    {
        $category = Category::query()->findOrFail($categoryId);

        if ($category->courses()->exists()) {
            session()->flash('error', 'Não é possível excluir uma trilha que possui cursos vinculados.');

            return;
        }

        $category->delete();
        session()->flash('success', 'Trilha removida com sucesso.');
    }

    public function render(): View
    {
        $categories = Category::query()
            ->withCount('courses')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.category-manager', [
            'categories' => $categories,
        ]);
    }
}
