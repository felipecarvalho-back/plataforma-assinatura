<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin/cursos · CourseManager</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Cursos e Conteúdo</h1>
        </div>
        @if ($editingId)
            <button type="button"
                    wire:click="cancelEdit"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                <span>+ Criar curso</span>
            </button>
        @endif
    </header>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Course Form --}}
        <section class="lg:col-span-5 bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                {{ $editingId ? 'Editar curso' : 'Criar curso' }}
            </h2>

            <form wire:submit="save" class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Trilha / Categoria</span>
                    <select wire:model="category_id"
                            class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @foreach ($categories as $cat)
                            <option wire:key="course-cat-{{ $cat->id }}" value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Título do curso</span>
                    <input type="text"
                           wire:model.live="title"
                           placeholder="Ex.: Laravel 13 e Livewire 4 na Prática"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Slug</span>
                    <input type="text"
                           wire:model="slug"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('slug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Instrutor</span>
                        <input type="text"
                               wire:model="instructor_name"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @error('instructor_name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Carga horária (h)</span>
                        <input type="number"
                               min="1"
                               wire:model="estimated_hours"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md tabular-nums focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @error('estimated_hours') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nível</span>
                    <select wire:model="level"
                            class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @foreach ($levels as $courseLevel)
                            <option wire:key="admin-level-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">{{ $courseLevel->label() }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Resumo</span>
                    <input type="text"
                           wire:model="summary"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('summary') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Descrição completa</span>
                    <textarea rows="3"
                              wire:model="description"
                              class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
                    @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Upload de capa (JPG/PNG/WebP até 2MB)</span>
                    <input type="file"
                           wire:model="thumbnailUpload"
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full px-gutter-sm py-2 bg-surface-container-low text-on-surface border border-border-subtle rounded-none font-body text-body-sm">
                    @error('thumbnailUpload') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Ou URL da capa</span>
                    <input type="text"
                           wire:model="thumbnail_url"
                           placeholder="/images/course_laravel.jpg"
                           class="w-full px-gutter-md py-2 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('thumbnail_url') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="flex items-center gap-gutter-lg">
                    <label class="flex items-center gap-gutter-xs font-body text-body-sm text-on-surface cursor-pointer">
                        <input type="checkbox" wire:model="is_published" class="border-border-subtle text-primary focus:ring-primary">
                        <span>Publicado</span>
                    </label>

                    <label class="flex items-center gap-gutter-xs font-body text-body-sm text-on-surface cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="border-border-subtle text-primary focus:ring-primary">
                        <span>Destaque na Home</span>
                    </label>
                </div>

                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $editingId ? 'save' : 'add' }}</span>
                        <span>{{ $editingId ? 'Salvar alterações' : 'Criar curso' }}</span>
                    </button>

                    @if ($editingId)
                        <button type="button"
                                wire:click="cancelEdit"
                                class="inline-flex items-center justify-center px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </section>

        {{-- Courses Table --}}
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-subtle">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Curso</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Trilha</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Nível</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Aulas</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($courses as $course)
                            <tr wire:key="admin-course-{{ $course->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-4 font-body text-body-md text-on-surface">
                                    {{ $course->title }}
                                </td>
                                <td class="px-gutter-md py-4 font-body text-body-md text-on-surface-variant">
                                    {{ $course->category?->name }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-label-sm text-on-surface uppercase">
                                    {{ $course->level->label() }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $course->lessons_count }}
                                </td>
                                <td class="px-gutter-md py-4">
                                    <button type="button"
                                            wire:click="togglePublish({{ $course->id }})"
                                            class="inline-flex items-center px-gutter-sm py-1 border rounded-none font-mono text-label-sm uppercase cursor-pointer {{ $course->is_published ? 'bg-success-container text-on-success-container border-success' : 'bg-warning-container text-on-warning-container border-warning' }}">
                                        {{ $course->is_published ? 'Publicado' : 'Rascunho' }}
                                    </button>
                                </td>
                                <td class="px-gutter-md py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-gutter-md">
                                        <a href="{{ route('admin.courses.curriculum', $course) }}"
                                           class="font-label text-label-md text-primary hover:underline">
                                            Conteúdo
                                        </a>
                                        <button type="button"
                                                wire:click="edit({{ $course->id }})"
                                                class="font-label text-label-md text-on-surface-variant hover:text-primary cursor-pointer">
                                            Editar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
