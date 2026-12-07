<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-8">
        <a href="{{ route('courses.index') }}" class="text-xs font-medium text-muted hover:text-ink">
            &larr; Voltar para o catálogo
        </a>
    </div>

    {{-- Course Header --}}
    <header class="mb-14 grid gap-10 border-b border-ink pb-12 lg:grid-cols-12">
        <div class="flex flex-col gap-5 lg:col-span-8">
            <p class="eyebrow">{{ $course->category?->name }}</p>
            <h1 class="font-serif text-4xl font-semibold leading-[1.05] tracking-tight text-ink sm:text-6xl">{{ $course->title }}</h1>
            <p class="max-w-3xl text-lg leading-relaxed text-muted">{{ $course->description }}</p>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="btn-primary px-6 py-3">
                        {{ $progressPercent > 0 ? 'Continuar curso' : 'Assistir primeira aula' }}
                    </a>
                @endif

                @if (! $hasActiveSubscription)
                    <a href="{{ route('plans.index') }}" class="btn-outline px-6 py-3">
                        Desbloquear todas as aulas
                    </a>
                @endif
            </div>
        </div>

        <aside class="flex flex-col gap-6 lg:col-span-4 lg:border-l lg:border-line lg:pl-10">
            <dl class="divide-y divide-line border-y border-line text-sm">
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Instrutor</dt>
                    <dd class="font-semibold text-ink">{{ $course->instructor_name }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Nível</dt>
                    <dd class="font-semibold text-ink">Nível {{ $course->level->label() }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Carga</dt>
                    <dd class="font-semibold text-ink">{{ $course->estimated_hours }}h estimadas</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Módulos</dt>
                    <dd class="font-semibold text-ink">{{ $course->modules->count() }} módulos</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Aulas</dt>
                    <dd class="font-semibold text-ink">{{ $course->modules->sum(fn ($m) => $m->lessons->count()) }} aulas</dd>
                </div>
            </dl>

            @auth
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between text-xs text-muted">
                        <span>Seu progresso neste curso</span>
                        <span class="font-semibold text-ink">{{ $progressPercent }}%</span>
                    </div>
                    <div class="progress">
                        <div style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>
            @endauth
        </aside>
    </header>

    {{-- Curriculum --}}
    <div class="flex flex-col gap-10">
        <h2 class="font-serif text-3xl font-semibold text-ink">Conteúdo Programático</h2>

        @forelse ($course->modules as $module)
            <section wire:key="course-module-{{ $module->id }}" class="grid gap-4 lg:grid-cols-12">
                <div class="flex flex-col gap-2 lg:col-span-4">
                    <span class="eyebrow">Módulo {{ $loop->iteration }}</span>
                    <h3 class="font-serif text-2xl font-semibold leading-snug text-ink">{{ $module->title }}</h3>
                    @if ($module->description)
                        <p class="text-sm text-muted">{{ $module->description }}</p>
                    @endif
                    <span class="text-xs text-muted">{{ $module->lessons->count() }} aulas</span>
                </div>

                <div class="divide-y divide-line border-y border-ink lg:col-span-8">
                    @foreach ($module->lessons as $lesson)
                        @php
                            $isCompleted = in_array($lesson->id, $completedLessonIds, true);
                            $isUnlocked = $lesson->is_free_preview || $hasActiveSubscription || auth()->user()?->isAdmin();
                        @endphp
                        <a wire:key="course-lesson-{{ $lesson->id }}"
                           href="{{ route('lessons.show', [$course, $lesson]) }}"
                           class="flex items-center justify-between gap-4 py-4 hover:bg-sand">
                            <div class="flex min-w-0 items-baseline gap-4">
                                <span class="w-6 shrink-0 text-right font-serif text-sm {{ $isCompleted ? 'font-bold text-forest' : 'text-muted' }}">
                                    {{ $isCompleted ? '✓' : $loop->iteration }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $lesson->title }}</p>
                                    @if ($lesson->summary)
                                        <p class="truncate text-xs text-muted">{{ $lesson->summary }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-3">
                                @if ($lesson->is_free_preview)
                                    <span class="badge-free">Prévia gratuita</span>
                                @elseif (! $isUnlocked)
                                    <span class="badge">Assinantes</span>
                                @endif
                                <span class="text-xs text-muted">{{ $lesson->duration_minutes }} min</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="border-y border-line py-10 text-sm text-muted">
                Os módulos deste curso ainda estão sendo estruturados.
            </div>
        @endforelse
    </div>
</div>
