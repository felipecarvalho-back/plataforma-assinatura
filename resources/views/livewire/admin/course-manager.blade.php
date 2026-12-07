<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-bold text-white">Cursos</h2>
        <p class="mt-1 text-sm text-zinc-400">Cadastre novos cursos e gerencie módulos e aulas de cada formação.</p>
    </div>

    @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 h-fit">
            <h3 class="text-base font-semibold text-white mb-4">
                {{ $editingId ? 'Editar curso' : 'Novo curso' }}
            </h3>

            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Trilha / Categoria</label>
                    <select wire:model="category_id" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @foreach ($categories as $cat)
                            <option wire:key="course-cat-{{ $cat->id }}" value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Título</label>
                    <input type="text" wire:model.live="title" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Slug</label>
                    <input type="text" wire:model="slug" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Instrutor</label>
                        <input type="text" wire:model="instructor_name" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @error('instructor_name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Carga horária (h)</label>
                        <input type="number" min="1" wire:model="estimated_hours" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @error('estimated_hours') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Nível</label>
                    <select wire:model="level" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @foreach ($levels as $courseLevel)
                            <option wire:key="admin-level-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">{{ $courseLevel->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Resumo</label>
                    <input type="text" wire:model="summary" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('summary') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Descrição completa</label>
                    <textarea rows="3" wire:model="description" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none"></textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-6 pt-1">
                    <label class="flex items-center gap-2 text-xs text-zinc-300 cursor-pointer">
                        <input type="checkbox" wire:model="is_published" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600">
                        Publicado
                    </label>
                    <label class="flex items-center gap-2 text-xs text-zinc-300 cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600">
                        Destaque na Home
                    </label>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                        {{ $editingId ? 'Salvar alterações' : 'Criar curso' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 h-fit">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-800 bg-zinc-900 text-xs uppercase text-zinc-400">
                        <tr>
                            <th class="px-4 py-3.5">Curso</th>
                            <th class="px-4 py-3.5">Estrutura</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/80 text-zinc-300">
                        @foreach ($courses as $course)
                            <tr wire:key="admin-course-{{ $course->id }}">
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-white">{{ $course->title }}</p>
                                    <p class="text-xs text-zinc-500">{{ $course->category?->name }} &middot; {{ $course->level->label() }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-zinc-400">
                                    {{ $course->modules_count }} mód. / {{ $course->lessons_count }} aulas
                                </td>
                                <td class="px-4 py-3.5">
                                    <button type="button" wire:click="togglePublish({{ $course->id }})"
                                            class="rounded-full px-2.5 py-0.5 text-xs font-medium cursor-pointer {{ $course->is_published ? 'bg-emerald-500/15 text-emerald-300' : 'bg-zinc-800 text-zinc-400' }}">
                                        {{ $course->is_published ? 'Publicado' : 'Rascunho' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('admin.courses.curriculum', $course) }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300">
                                        Módulos &amp; Aulas
                                    </a>
                                    <button type="button" wire:click="edit({{ $course->id }})" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 cursor-pointer">
                                        Editar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
