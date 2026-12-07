<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-1">
        <p class="eyebrow">Catálogo</p>
        <h2 class="page-title">Cursos</h2>
        <p class="text-sm text-muted">Cadastre novos cursos e gerencie módulos e aulas de cada formação.</p>
    </div>

    @if (session()->has('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="card h-fit p-6 lg:col-span-5">
            <h3 class="mb-5 text-xl font-semibold text-ink">
                {{ $editingId ? 'Editar curso' : 'Novo curso' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-4">
                <div>
                    <label class="label">Trilha / Categoria</label>
                    <select wire:model="category_id" class="field">
                        @foreach ($categories as $cat)
                            <option wire:key="course-cat-{{ $cat->id }}" value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Título</label>
                    <input type="text" wire:model.live="title" class="field">
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Slug</label>
                    <input type="text" wire:model="slug" class="field">
                    @error('slug') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Instrutor</label>
                        <input type="text" wire:model="instructor_name" class="field">
                        @error('instructor_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Carga horária (h)</label>
                        <input type="number" min="1" wire:model="estimated_hours" class="field">
                        @error('estimated_hours') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="label">Nível</label>
                    <select wire:model="level" class="field">
                        @foreach ($levels as $courseLevel)
                            <option wire:key="admin-level-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">{{ $courseLevel->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label">Resumo</label>
                    <input type="text" wire:model="summary" class="field">
                    @error('summary') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Descrição completa</label>
                    <textarea rows="3" wire:model="description" class="field"></textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-6">
                    <label class="flex cursor-pointer items-center gap-2 text-xs text-ink">
                        <input type="checkbox" wire:model="is_published" class="rounded-sm border-line accent-coral">
                        Publicado
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 text-xs text-ink">
                        <input type="checkbox" wire:model="is_featured" class="rounded-sm border-line accent-coral">
                        Destaque na Home
                    </label>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="btn-primary">
                        {{ $editingId ? 'Salvar alterações' : 'Criar curso' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="btn-outline">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap h-fit lg:col-span-7">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="table-head">
                        <tr>
                            <th class="px-4 py-3.5">Curso</th>
                            <th class="px-4 py-3.5">Estrutura</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="table-body text-ink">
                        @foreach ($courses as $course)
                            <tr wire:key="admin-course-{{ $course->id }}">
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-ink">{{ $course->title }}</p>
                                    <p class="text-xs text-muted">{{ $course->category?->name }} &middot; {{ $course->level->label() }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-muted">
                                    {{ $course->modules_count }} mód. / {{ $course->lessons_count }} aulas
                                </td>
                                <td class="px-4 py-3.5">
                                    <button type="button" wire:click="togglePublish({{ $course->id }})"
                                            class="cursor-pointer {{ $course->is_published ? 'badge-free' : 'badge' }}">
                                        {{ $course->is_published ? 'Publicado' : 'Rascunho' }}
                                    </button>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.courses.curriculum', $course) }}" class="text-xs font-semibold text-ink underline underline-offset-4 hover:text-coral">
                                            Módulos &amp; Aulas
                                        </a>
                                        <button type="button" wire:click="edit({{ $course->id }})" class="cursor-pointer text-xs font-semibold text-coral hover:text-coral-dark">
                                            Editar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
