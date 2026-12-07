<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-col gap-1">
            <a href="{{ route('admin.courses') }}" class="text-xs font-semibold text-muted transition hover:text-coral">
                &larr; Voltar para cursos
            </a>
            <h2 class="page-title">{{ $course->title }}</h2>
            <p class="text-sm text-muted">Gerencie módulos e aulas deste curso.</p>
        </div>

        <a href="{{ route('courses.show', $course) }}" class="btn-outline btn-sm self-start">
            Visualizar página pública
        </a>
    </div>

    @if (session()->has('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Forms --}}
        <div class="flex flex-col gap-6 lg:col-span-5">
            {{-- Add Module --}}
            <div class="card p-6">
                <h3 class="mb-5 text-xl font-semibold text-ink">Adicionar módulo</h3>
                <form wire:submit="addModule" class="flex flex-col gap-3">
                    <div>
                        <label class="label">Título do módulo</label>
                        <input type="text" wire:model="moduleTitle" class="field">
                        @error('moduleTitle') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="label">Descrição</label>
                            <input type="text" wire:model="moduleDescription" class="field">
                        </div>
                        <div>
                            <label class="label">Ordem</label>
                            <input type="number" min="1" wire:model="moduleSortOrder" class="field">
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn-dark btn-sm">
                            + Adicionar módulo
                        </button>
                    </div>
                </form>
            </div>

            {{-- Add / Edit Lesson --}}
            <div class="card p-6">
                <h3 class="mb-5 text-xl font-semibold text-ink">
                    {{ $editingLessonId ? 'Editar aula' : 'Nova aula' }}
                </h3>

                @if ($course->modules->isEmpty())
                    <p class="text-xs text-muted">Adicione pelo menos um módulo acima antes de cadastrar aulas.</p>
                @else
                    <form wire:submit="saveLesson" class="flex flex-col gap-3">
                        <div>
                            <label class="label">Módulo</label>
                            <select wire:model="lessonModuleId" class="field">
                                @foreach ($course->modules as $mod)
                                    <option wire:key="lesson-mod-opt-{{ $mod->id }}" value="{{ $mod->id }}">{{ $mod->title }}</option>
                                @endforeach
                            </select>
                            @error('lessonModuleId') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label">Título da aula</label>
                            <input type="text" wire:model.live="lessonTitle" class="field">
                            @error('lessonTitle') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="label">Slug</label>
                            <input type="text" wire:model="lessonSlug" class="field">
                            @error('lessonSlug') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="label">Duração (min)</label>
                                <input type="number" min="1" wire:model="lessonDurationMinutes" class="field">
                            </div>
                            <div>
                                <label class="label">Ordem</label>
                                <input type="number" min="1" wire:model="lessonSortOrder" class="field">
                            </div>
                        </div>

                        <div>
                            <label class="label">URL do vídeo</label>
                            <input type="text" wire:model="lessonVideoUrl" placeholder="https://..." class="field">
                        </div>

                        <div>
                            <label class="label">Resumo</label>
                            <input type="text" wire:model="lessonSummary" class="field">
                        </div>

                        <div>
                            <label class="label">Conteúdo / Material de apoio</label>
                            <textarea rows="4" wire:model="lessonContent" class="field"></textarea>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2 text-xs text-ink">
                            <input type="checkbox" wire:model="lessonIsFreePreview" class="rounded-sm border-line accent-coral">
                            Liberar como prévia gratuita
                        </label>

                        <div class="flex items-center gap-2 pt-2">
                            <button type="submit" class="btn-primary">
                                {{ $editingLessonId ? 'Salvar aula' : 'Adicionar aula' }}
                            </button>
                            @if ($editingLessonId)
                                <button type="button" wire:click="cancelLessonEdit" class="btn-outline">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Right Column: Curriculum Tree --}}
        <div class="flex flex-col gap-4 lg:col-span-7">
            @forelse ($course->modules as $module)
                <div wire:key="curriculum-mod-{{ $module->id }}" class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-4 border-b border-line bg-sand px-5 py-3.5">
                        <div>
                            <h4 class="font-serif text-base font-semibold text-ink">{{ $module->sort_order }}. {{ $module->title }}</h4>
                            @if ($module->description)
                                <p class="text-xs text-muted">{{ $module->description }}</p>
                            @endif
                        </div>
                        <button type="button"
                                wire:click="deleteModule({{ $module->id }})"
                                wire:confirm="Remover módulo e todas as suas aulas?"
                                class="shrink-0 cursor-pointer text-xs font-semibold text-danger hover:underline">
                            Excluir módulo
                        </button>
                    </div>

                    <div class="divide-y divide-line">
                        @forelse ($module->lessons as $lesson)
                            <div wire:key="curriculum-lesson-{{ $lesson->id }}" class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-ink">
                                        {{ $lesson->sort_order }}. {{ $lesson->title }}
                                        @if ($lesson->is_free_preview)
                                            <span class="badge-free ml-1.5">Grátis</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-muted">{{ $lesson->duration_minutes }} min &middot; /{{ $lesson->slug }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-4">
                                    <button type="button" wire:click="editLesson({{ $lesson->id }})" class="cursor-pointer text-xs font-semibold text-coral hover:text-coral-dark">
                                        Editar
                                    </button>
                                    <button type="button"
                                            wire:click="deleteLesson({{ $lesson->id }})"
                                            wire:confirm="Excluir esta aula?"
                                            class="cursor-pointer text-xs font-semibold text-danger hover:underline">
                                        Excluir
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="px-5 py-4 text-xs text-muted">Nenhuma aula neste módulo.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="card p-8 text-center text-sm text-muted">
                    Nenhum módulo cadastrado ainda. Use o formulário ao lado para começar.
                </div>
            @endforelse
        </div>
    </div>
</div>
