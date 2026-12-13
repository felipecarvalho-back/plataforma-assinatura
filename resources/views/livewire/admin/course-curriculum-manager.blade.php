<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <a href="{{ route('admin.courses') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-surface-variant hover:text-primary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Voltar para cursos</span>
            </a>
            <span class="font-mono text-label-sm text-primary uppercase">CourseCurriculumManager · {{ $course->title }}</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Módulos e Aulas</h1>
        </div>

        <a href="{{ route('courses.show', $course) }}"
           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
            <span>Visualizar página pública</span>
        </a>
    </header>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Left Column: Module & Lesson Forms --}}
        <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            {{-- Add Module --}}
            <section class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                    Adicionar módulo
                </h2>

                <form wire:submit="addModule" class="flex flex-col gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Título do módulo</span>
                        <input type="text"
                               wire:model="moduleTitle"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @error('moduleTitle') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <div class="grid grid-cols-3 gap-gutter-sm">
                        <label class="col-span-2 flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Descrição</span>
                            <input type="text"
                                   wire:model="moduleDescription"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        </label>
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Ordem</span>
                            <input type="number"
                                   min="1"
                                   wire:model="moduleSortOrder"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        </label>
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer self-start">
                        <span>Adicionar módulo</span>
                    </button>
                </form>
            </section>

            {{-- Add / Edit Lesson --}}
            <section class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                    {{ $editingLessonId ? 'Editar aula' : 'Nova aula' }}
                </h2>

                @if ($course->modules->isEmpty())
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Adicione pelo menos um módulo acima antes de cadastrar aulas.
                    </p>
                @else
                    <form wire:submit="saveLesson" class="flex flex-col gap-gutter-md">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Módulo</span>
                            <select wire:model="lessonModuleId"
                                    class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                @foreach ($course->modules as $mod)
                                    <option wire:key="lesson-mod-opt-{{ $mod->id }}" value="{{ $mod->id }}">{{ $mod->title }}</option>
                                @endforeach
                            </select>
                            @error('lessonModuleId') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Título da aula</span>
                            <input type="text"
                                   wire:model.live="lessonTitle"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            @error('lessonTitle') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Slug</span>
                            <input type="text"
                                   wire:model="lessonSlug"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            @error('lessonSlug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                        </label>

                        <div class="grid grid-cols-2 gap-gutter-md">
                            <label class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-on-surface">Duração (min)</span>
                                <input type="number"
                                       min="1"
                                       wire:model="lessonDurationMinutes"
                                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            </label>
                            <label class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-on-surface">Ordem</span>
                                <input type="number"
                                       min="1"
                                       wire:model="lessonSortOrder"
                                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            </label>
                        </div>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">URL do vídeo (YouTube, Vimeo ou MP4)</span>
                            <input type="text"
                                   wire:model="lessonVideoUrl"
                                   placeholder="https://www.youtube.com/watch?v=... ou .mp4"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Material complementar (PDF, ZIP, MD ou TXT até 10MB)</span>
                            <input type="file"
                                   wire:model="lessonAttachment"
                                   accept=".pdf,.zip,.txt,.md"
                                   class="w-full px-gutter-sm py-2 bg-surface-container-low text-on-surface border border-border-subtle rounded-none font-body text-body-sm">
                            @error('lessonAttachment') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Resumo</span>
                            <input type="text"
                                   wire:model="lessonSummary"
                                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        </label>

                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-on-surface">Conteúdo / Material técnico</span>
                            <textarea rows="4"
                                      wire:model="lessonContent"
                                      class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
                        </label>

                        <label class="flex items-center gap-gutter-xs font-body text-body-sm text-on-surface cursor-pointer">
                            <input type="checkbox" wire:model="lessonIsFreePreview" class="border-border-subtle text-primary focus:ring-primary">
                            <span>Liberar como prévia gratuita (is_free_preview = true)</span>
                        </label>

                        <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $editingLessonId ? 'save' : 'add' }}</span>
                                <span>{{ $editingLessonId ? 'Salvar aula' : 'Adicionar aula' }}</span>
                            </button>
                            @if ($editingLessonId)
                                <button type="button"
                                        wire:click="cancelLessonEdit"
                                        class="inline-flex items-center justify-center px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                @endif
            </section>
        </div>

        {{-- Right Column: Curriculum Tree --}}
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            @forelse ($course->modules as $module)
                <section wire:key="curriculum-mod-{{ $module->id }}"
                         class="bg-surface-container-low border border-border-subtle p-gutter-md flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <div class="flex flex-col">
                            <span class="font-label text-label-lg text-on-surface">
                                Módulo {{ str_pad((string) $module->sort_order, 2, '0', STR_PAD_LEFT) }} · {{ $module->title }}
                            </span>
                            @if ($module->description)
                                <span class="font-body text-body-sm text-on-surface-variant">{{ $module->description }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-gutter-md shrink-0">
                            <span class="font-mono text-label-sm text-on-surface-variant">{{ $module->lessons->count() }} aulas</span>
                            <div class="flex items-center gap-gutter-xs">
                                <button type="button"
                                        wire:click="moveModule({{ $module->id }}, 'up')"
                                        title="Mover módulo para cima"
                                        class="px-1.5 py-0.5 bg-surface-container-lowest border border-border-subtle font-mono text-label-sm hover:border-on-surface cursor-pointer">
                                    ↑
                                </button>
                                <button type="button"
                                        wire:click="moveModule({{ $module->id }}, 'down')"
                                        title="Mover módulo para baixo"
                                        class="px-1.5 py-0.5 bg-surface-container-lowest border border-border-subtle font-mono text-label-sm hover:border-on-surface cursor-pointer">
                                    ↓
                                </button>
                            </div>
                            <button type="button"
                                    wire:click="deleteModule({{ $module->id }})"
                                    wire:confirm="Remover módulo e todas as suas aulas?"
                                    class="font-label text-label-md text-error hover:underline cursor-pointer">
                                Excluir módulo
                            </button>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest border border-border-subtle divide-y divide-border-subtle">
                        @forelse ($module->lessons as $lesson)
                            <div wire:key="curriculum-lesson-{{ $lesson->id }}"
                                 class="px-gutter-md py-3 flex items-center justify-between gap-gutter-md">
                                <div class="flex flex-col min-w-0">
                                    <span class="font-body text-body-md text-on-surface truncate">
                                        {{ str_pad((string) $lesson->sort_order, 2, '0', STR_PAD_LEFT) }}. {{ $lesson->title }}
                                    </span>
                                    <span class="font-mono text-label-sm text-on-surface-variant">
                                        {{ $lesson->duration_minutes }} min · /{{ $lesson->slug }}
                                        @if ($lesson->attachment_name)
                                            · Anexo: {{ $lesson->attachment_name }}
                                        @endif
                                    </span>
                                </div>

                                <div class="flex items-center gap-gutter-sm shrink-0">
                                    <button type="button"
                                            wire:click="moveLesson({{ $lesson->id }}, 'up')"
                                            title="Subir aula"
                                            class="px-1.5 py-0.5 bg-surface-container-low border border-border-subtle font-mono text-label-sm hover:border-on-surface cursor-pointer">
                                        ↑
                                    </button>
                                    <button type="button"
                                            wire:click="moveLesson({{ $lesson->id }}, 'down')"
                                            title="Descer aula"
                                            class="px-1.5 py-0.5 bg-surface-container-low border border-border-subtle font-mono text-label-sm hover:border-on-surface cursor-pointer">
                                        ↓
                                    </button>
                                    @if ($lesson->is_free_preview)
                                        <span class="inline-flex items-center px-gutter-sm py-0.5 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                                            Prévia grátis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-gutter-sm py-0.5 bg-surface-container text-on-surface-variant border border-border-subtle font-mono text-label-sm uppercase">
                                            Exclusiva
                                        </span>
                                    @endif

                                    @if ($lesson->attachment_path)
                                        <button type="button"
                                                wire:click="removeLessonAttachment({{ $lesson->id }})"
                                                class="font-label text-label-md text-on-surface-variant hover:text-error cursor-pointer">
                                            Remover anexo
                                        </button>
                                    @endif

                                    <button type="button"
                                            wire:click="editLesson({{ $lesson->id }})"
                                            class="font-label text-label-md text-primary hover:underline cursor-pointer">
                                        Editar
                                    </button>
                                    <button type="button"
                                            wire:click="deleteLesson({{ $lesson->id }})"
                                            wire:confirm="Excluir esta aula?"
                                            class="font-label text-label-md text-error hover:underline cursor-pointer">
                                        Excluir
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="px-gutter-md py-4 font-body text-body-sm text-on-surface-variant">
                                Nenhuma aula neste módulo.
                            </p>
                        @endforelse
                    </div>
                </section>
            @empty
                <div class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                    Nenhum módulo cadastrado ainda. Use o formulário ao lado para começar.
                </div>
            @endforelse
        </div>
    </div>
</div>
