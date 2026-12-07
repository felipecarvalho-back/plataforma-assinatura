<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.courses') }}" class="text-xs text-zinc-400 hover:text-white transition">
                &larr; Voltar para cursos
            </a>
            <h2 class="mt-1 text-2xl font-bold text-white">{{ $course->title }}</h2>
            <p class="text-sm text-zinc-400">Gerencie módulos e aulas deste curso.</p>
        </div>

        <a href="{{ route('courses.show', $course) }}" class="rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-2 text-xs font-semibold text-zinc-200 hover:bg-zinc-800 transition self-start">
            Visualizar página pública
        </a>
    </div>

    @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Left Column: Forms --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Add Module --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6">
                <h3 class="text-base font-semibold text-white mb-4">Adicionar módulo</h3>
                <form wire:submit="addModule" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Título do módulo</label>
                        <input type="text" wire:model="moduleTitle" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @error('moduleTitle') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Descrição</label>
                            <input type="text" wire:model="moduleDescription" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Ordem</label>
                            <input type="number" min="1" wire:model="moduleSortOrder" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>
                    <button type="submit" class="rounded-xl bg-zinc-800 border border-zinc-700 px-4 py-2 text-xs font-semibold text-white hover:bg-zinc-700 transition cursor-pointer">
                        + Adicionar módulo
                    </button>
                </form>
            </div>

            {{-- Add / Edit Lesson --}}
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6">
                <h3 class="text-base font-semibold text-white mb-4">
                    {{ $editingLessonId ? 'Editar aula' : 'Nova aula' }}
                </h3>

                @if ($course->modules->isEmpty())
                    <p class="text-xs text-zinc-400">Adicione pelo menos um módulo acima antes de cadastrar aulas.</p>
                @else
                    <form wire:submit="saveLesson" class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Módulo</label>
                            <select wire:model="lessonModuleId" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                                @foreach ($course->modules as $mod)
                                    <option wire:key="lesson-mod-opt-{{ $mod->id }}" value="{{ $mod->id }}">{{ $mod->title }}</option>
                                @endforeach
                            </select>
                            @error('lessonModuleId') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Título da aula</label>
                            <input type="text" wire:model.live="lessonTitle" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            @error('lessonTitle') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Slug</label>
                            <input type="text" wire:model="lessonSlug" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            @error('lessonSlug') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-zinc-300 mb-1">Duração (min)</label>
                                <input type="number" min="1" wire:model="lessonDurationMinutes" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-300 mb-1">Ordem</label>
                                <input type="number" min="1" wire:model="lessonSortOrder" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">URL do vídeo</label>
                            <input type="text" wire:model="lessonVideoUrl" placeholder="https://..." class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Resumo</label>
                            <input type="text" wire:model="lessonSummary" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-zinc-300 mb-1">Conteúdo / Material de apoio</label>
                            <textarea rows="4" wire:model="lessonContent" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none"></textarea>
                        </div>

                        <label class="flex items-center gap-2 text-xs text-zinc-300 pt-1 cursor-pointer">
                            <input type="checkbox" wire:model="lessonIsFreePreview" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600">
                            Liberar como prévia gratuita
                        </label>

                        <div class="flex items-center gap-2 pt-2">
                            <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                                {{ $editingLessonId ? 'Salvar aula' : 'Adicionar aula' }}
                            </button>
                            @if ($editingLessonId)
                                <button type="button" wire:click="cancelLessonEdit" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                                    Cancelar
                                </button>
                            @endif
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Right Column: Curriculum Tree --}}
        <div class="lg:col-span-7 space-y-4">
            @forelse ($course->modules as $module)
                <div wire:key="curriculum-mod-{{ $module->id }}" class="rounded-2xl border border-zinc-800 bg-zinc-900/60 overflow-hidden">
                    <div class="flex items-center justify-between border-b border-zinc-800 bg-zinc-900 px-5 py-3.5">
                        <div>
                            <h4 class="text-sm font-semibold text-white">{{ $module->sort_order }}. {{ $module->title }}</h4>
                            @if ($module->description)
                                <p class="text-xs text-zinc-400">{{ $module->description }}</p>
                            @endif
                        </div>
                        <button type="button"
                                wire:click="deleteModule({{ $module->id }})"
                                wire:confirm="Remover módulo e todas as suas aulas?"
                                class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer">
                            Excluir módulo
                        </button>
                    </div>

                    <div class="divide-y divide-zinc-800/80">
                        @forelse ($module->lessons as $lesson)
                            <div wire:key="curriculum-lesson-{{ $lesson->id }}" class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-200 truncate">
                                        {{ $lesson->sort_order }}. {{ $lesson->title }}
                                        @if ($lesson->is_free_preview)
                                            <span class="ml-1.5 rounded bg-emerald-500/15 px-1.5 py-0.5 text-[10px] text-emerald-300">Grátis</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-zinc-500">{{ $lesson->duration_minutes }} min &middot; /{{ $lesson->slug }}</p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <button type="button" wire:click="editLesson({{ $lesson->id }})" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 cursor-pointer">
                                        Editar
                                    </button>
                                    <button type="button"
                                            wire:click="deleteLesson({{ $lesson->id }})"
                                            wire:confirm="Excluir esta aula?"
                                            class="text-xs font-semibold text-rose-400 hover:text-rose-300 cursor-pointer">
                                        Excluir
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="px-5 py-4 text-xs text-zinc-500">Nenhuma aula neste módulo.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-8 text-center text-sm text-zinc-400">
                    Nenhum módulo cadastrado ainda. Use o formulário ao lado para começar.
                </div>
            @endforelse
        </div>
    </div>
</div>
