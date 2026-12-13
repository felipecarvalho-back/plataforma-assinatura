@php
    $totalLessons = $course->modules->sum(fn ($m) => $m->lessons->count());
    $freeLessonsCount = $course->modules->sum(fn ($m) => $m->lessons->where('is_free_preview', true)->count());
@endphp

<div class="max-w-7xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    {{-- Breadcrumb & Course Hero --}}
    <section class="border-b border-border-subtle pb-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm font-mono text-label-sm text-on-surface-variant">
                <a href="{{ route('courses.index') }}" class="hover:text-primary transition-colors duration-state-change">Catálogo</a>
                <span aria-hidden="true">/</span>
                <span class="text-primary uppercase">{{ $course->category?->name }}</span>
            </div>

            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface text-balance">
                {{ $course->title }}
            </h1>

            <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                {{ $course->description }}
            </p>

            {{-- Metadata Row --}}
            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                <span class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-on-surface border border-border-subtle rounded-none font-mono text-label-sm uppercase">
                    {{ $course->level->label() }}
                </span>
                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                    {{ $course->modules->count() }} módulos · {{ $totalLessons }} aulas · {{ $course->estimated_hours }}h
                </span>
                @if ($freeLessonsCount > 0)
                    <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success rounded-none font-mono text-label-sm uppercase">
                        {{ $freeLessonsCount }} {{ $freeLessonsCount === 1 ? 'Prévia Grátis' : 'Prévias Grátis' }}
                    </span>
                @endif
            </div>

            {{-- Student Progress Box --}}
            @auth
                <div class="mt-gutter-sm bg-surface-container-low border border-border-subtle p-gutter-md flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <span class="font-label text-label-md text-on-surface">Seu progresso no curso</span>
                        <span class="font-mono text-label-sm text-primary tabular-nums">
                            {{ count($completedLessonIds) }} / {{ $totalLessons }} aulas ({{ $progressPercent }}%)
                        </span>
                    </div>
                    <div class="w-full h-2 bg-surface-container-highest overflow-hidden">
                        <div class="h-full bg-primary transition-all" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>
            @endauth

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                        <span>{{ $progressPercent > 0 ? 'Continuar curso' : 'Assistir primeira aula' }}</span>
                    </a>
                @endif

                @auth
                    @if ($certificate)
                        <a href="{{ route('certificates.verify', $certificate->code) }}"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-success text-on-success rounded-none border border-success font-label text-label-lg">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">workspace_premium</span>
                            <span>Ver certificado</span>
                        </a>
                    @elseif ($progressPercent === 100)
                        <button type="button"
                                wire:click="issueCertificate"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-success text-on-success rounded-none border border-success font-label text-label-lg cursor-pointer">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">workspace_premium</span>
                            <span>Emitir certificado</span>
                        </button>
                    @endif
                @endauth

                @if (! $hasActiveSubscription)
                    <a href="{{ route('plans.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                        <span>Desbloquear todas as aulas</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-surface-container-lowest border border-on-surface rounded-sm overflow-hidden">
                <div class="aspect-video w-full bg-surface-container-high border-b border-border-subtle">
                    <img src="{{ $course->coverImageUrl() }}"
                         alt="Capa do curso {{ $course->title }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Instrutor responsável</span>
                    <p class="font-body text-body-md text-on-surface">{{ $course->instructor_name }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Full Syllabus (Modules & Lessons) --}}
    <section class="flex flex-col gap-gutter-lg">
        <div class="flex items-baseline justify-between gap-gutter-md">
            <h2 class="font-headline text-headline-lg text-on-surface">Ementa completa</h2>
            <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">{{ $totalLessons }} aulas publicadas</span>
        </div>

        @if ($course->modules->isEmpty())
            <div class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-xl text-center font-body text-body-md text-on-surface-variant">
                Os módulos deste curso ainda estão sendo estruturados.
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-start">
                @foreach ($course->modules as $module)
                    @php
                        $moduleCompletedCount = $module->lessons->whereIn('id', $completedLessonIds)->count();
                    @endphp
                    <article wire:key="course-module-{{ $module->id }}"
                             class="bg-surface-container-lowest border border-border-subtle rounded-sm overflow-hidden">
                        <header class="px-gutter-lg py-gutter-md bg-surface-container-low border-b border-border-subtle flex items-center justify-between gap-gutter-sm">
                            <div>
                                <h3 class="font-headline text-headline-md text-on-surface">
                                    Módulo {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $module->title }}
                                </h3>
                                @if ($module->description)
                                    <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">{{ $module->description }}</p>
                                @endif
                            </div>
                            <span class="font-mono text-label-sm {{ $moduleCompletedCount > 0 && $moduleCompletedCount === $module->lessons->count() ? 'text-success' : 'text-on-surface-variant' }} tabular-nums shrink-0">
                                @auth
                                    {{ $moduleCompletedCount }}/{{ $module->lessons->count() }} concluídas
                                @else
                                    {{ $module->lessons->count() }} aulas
                                @endauth
                            </span>
                        </header>

                        <ul class="divide-y divide-border-subtle">
                            @foreach ($module->lessons as $lesson)
                                @php
                                    $isCompleted = in_array($lesson->id, $completedLessonIds, true);
                                    $isUnlocked = $lesson->is_free_preview || $hasActiveSubscription || auth()->user()?->isAdmin();
                                @endphp
                                <li wire:key="course-lesson-{{ $lesson->id }}">
                                    <a href="{{ route('lessons.show', [$course, $lesson]) }}"
                                       class="px-gutter-lg py-4 flex items-center justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change">
                                        <div class="flex items-center gap-gutter-sm min-w-0">
                                            @if ($isCompleted)
                                                <span class="material-symbols-outlined text-success text-title-lg shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                                            @elseif ($isUnlocked)
                                                <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">play_circle</span>
                                            @else
                                                <span class="material-symbols-outlined text-on-surface-variant text-title-lg shrink-0" aria-hidden="true">lock</span>
                                            @endif
                                            <span class="font-body text-body-md text-on-surface truncate">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}. {{ $lesson->title }}
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-gutter-sm shrink-0">
                                            @if ($lesson->is_free_preview)
                                                <span class="inline-flex items-center px-gutter-sm py-0.5 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                                                    Prévia gratuita
                                                </span>
                                            @endif
                                            <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                                                {{ $lesson->duration_minutes }} min
                                            </span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
