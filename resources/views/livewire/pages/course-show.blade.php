<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('courses.index') }}" class="text-xs font-medium text-zinc-400 hover:text-white transition">
            &larr; Voltar para o catálogo
        </a>
    </div>

    {{-- Course Header --}}
    <div class="rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-indigo-950/30 p-6 sm:p-10 mb-10">
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <span class="rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-300">
                {{ $course->category?->name }}
            </span>
            <span class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-medium text-zinc-300">
                Nível {{ $course->level->label() }}
            </span>
            <span class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-medium text-zinc-300">
                {{ $course->estimated_hours }}h estimadas
            </span>
        </div>

        <h1 class="text-3xl font-bold text-white sm:text-4xl">{{ $course->title }}</h1>
        <p class="mt-3 max-w-3xl text-base text-zinc-300 leading-relaxed">{{ $course->description }}</p>

        <div class="mt-6 flex flex-wrap items-center gap-6 text-sm text-zinc-400">
            <span>Instrutor: <strong class="text-white">{{ $course->instructor_name }}</strong></span>
            <span>{{ $course->modules->count() }} módulos</span>
            <span>{{ $course->modules->sum(fn ($m) => $m->lessons->count()) }} aulas</span>
        </div>

        @auth
            <div class="mt-6 max-w-md">
                <div class="flex items-center justify-between text-xs text-zinc-400 mb-1.5">
                    <span>Seu progresso neste curso</span>
                    <span class="font-semibold text-emerald-400">{{ $progressPercent }}%</span>
                </div>
                <div class="h-2 w-full rounded-full bg-zinc-800 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $progressPercent }}%"></div>
                </div>
            </div>
        @endauth

        <div class="mt-8 flex flex-wrap items-center gap-4">
            @if ($nextLesson)
                <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                   class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition">
                    {{ $progressPercent > 0 ? 'Continuar curso' : 'Assistir primeira aula' }}
                </a>
            @endif

            @if (! $hasActiveSubscription)
                <a href="{{ route('plans.index') }}"
                   class="inline-flex items-center rounded-xl border border-zinc-700 bg-zinc-900 px-5 py-3 text-sm font-semibold text-zinc-200 hover:bg-zinc-800 transition">
                    Desbloquear todas as aulas
                </a>
            @endif
        </div>
    </div>

    {{-- Curriculum --}}
    <div class="space-y-6">
        <h2 class="text-xl font-bold text-white">Conteúdo Programático</h2>

        @forelse ($course->modules as $module)
            <div wire:key="course-module-{{ $module->id }}"
                 class="rounded-2xl border border-zinc-800 bg-zinc-900/60 overflow-hidden">
                <div class="border-b border-zinc-800 bg-zinc-900 px-6 py-4 flex items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">
                            Módulo {{ $loop->iteration }}
                        </span>
                        <h3 class="text-base font-semibold text-white">{{ $module->title }}</h3>
                        @if ($module->description)
                            <p class="mt-1 text-xs text-zinc-400">{{ $module->description }}</p>
                        @endif
                    </div>
                    <span class="text-xs text-zinc-500 shrink-0">{{ $module->lessons->count() }} aulas</span>
                </div>

                <div class="divide-y divide-zinc-800/80">
                    @foreach ($module->lessons as $lesson)
                        @php
                            $isCompleted = in_array($lesson->id, $completedLessonIds, true);
                            $isUnlocked = $lesson->is_free_preview || $hasActiveSubscription || auth()->user()?->isAdmin();
                        @endphp
                        <a wire:key="course-lesson-{{ $lesson->id }}"
                           href="{{ route('lessons.show', [$course, $lesson]) }}"
                           class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-zinc-800/50 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-semibold {{ $isCompleted ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-zinc-800 text-zinc-400' }}">
                                    {{ $isCompleted ? '✓' : $loop->iteration }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-zinc-100 truncate">{{ $lesson->title }}</p>
                                    @if ($lesson->summary)
                                        <p class="text-xs text-zinc-500 truncate">{{ $lesson->summary }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                @if ($lesson->is_free_preview)
                                    <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-medium text-emerald-300">
                                        Prévia gratuita
                                    </span>
                                @elseif (! $isUnlocked)
                                    <span class="rounded-full border border-zinc-700 bg-zinc-800 px-2.5 py-0.5 text-[11px] text-zinc-400">
                                        Assinantes
                                    </span>
                                @endif
                                <span class="text-xs text-zinc-500">{{ $lesson->duration_minutes }} min</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-8 text-center text-sm text-zinc-400">
                Os módulos deste curso ainda estão sendo estruturados.
            </div>
        @endforelse
    </div>
</div>
