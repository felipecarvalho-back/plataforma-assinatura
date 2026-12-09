@php
    $totalLessons = $course->modules->sum(fn ($m) => $m->lessons->count());
@endphp

<div>
    {{-- Contextual Player Bar --}}
    <div class="bg-surface-container-low border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-page-margin py-3 flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md min-w-0">
                <a href="{{ route('courses.show', $course) }}"
                   class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
                    <span>Voltar ao curso</span>
                </a>
                <span class="text-border-subtle hidden sm:inline" aria-hidden="true">|</span>
                <span class="font-headline text-title-lg text-on-surface hidden sm:inline truncate">{{ $course->title }}</span>
            </div>

            @auth
                <div class="flex items-center gap-gutter-md">
                    <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                        {{ count($completedLessonIds) }} de {{ $totalLessons }} aulas concluídas ({{ $progressPercent }}%)
                    </span>
                    @if (auth()->user()->hasActiveSubscription())
                        <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success rounded-none font-mono text-label-sm uppercase">
                            Assinatura Ativa
                        </span>
                    @endif
                </div>
            @endauth
        </div>
    </div>

    {{-- Main Player + Curriculum Split --}}
    <div class="max-w-7xl w-full mx-auto px-page-margin py-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Left Column: Video Player & Lesson Controls --}}
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            @if ($canWatch)
                {{-- Video Frame --}}
                <div class="bg-surface-container-lowest border border-on-surface rounded-sm overflow-hidden">
                    <div class="aspect-video w-full relative bg-inverse-surface overflow-hidden">
                        <img src="{{ asset('images/lesson_video_frame.jpg') }}"
                             alt="{{ $lesson->title }}"
                             class="w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="w-16 h-16 bg-primary text-on-primary border border-on-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-display-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_arrow</span>
                            </span>
                        </div>
                    </div>

                    {{-- Minimalist Editorial Player Controls Bar --}}
                    <div class="px-gutter-lg py-3 bg-surface-container-low border-t border-border-subtle flex items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-md min-w-0">
                            <span class="font-mono text-mono-md text-on-surface tabular-nums shrink-0">
                                00:00 / {{ str_pad((string) $lesson->duration_minutes, 2, '0', STR_PAD_LEFT) }}:00
                            </span>
                            @if ($lesson->video_url)
                                <span class="font-mono text-label-sm text-on-surface-variant truncate">
                                    {{ $lesson->video_url }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-gutter-sm shrink-0">
                            <span class="material-symbols-outlined text-on-surface-variant text-title-lg" aria-hidden="true">closed_caption</span>
                            <span class="material-symbols-outlined text-on-surface-variant text-title-lg" aria-hidden="true">fullscreen</span>
                        </div>
                    </div>
                </div>

                {{-- Lesson Header & Actions --}}
                <div class="flex flex-col gap-gutter-md border-b border-border-subtle pb-gutter-lg">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="font-mono text-label-sm text-primary uppercase">
                                {{ $lesson->module?->title }}
                            </span>
                            @if ($lesson->is_free_preview)
                                <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success rounded-none font-mono text-label-sm uppercase">
                                    Prévia Gratuita
                                </span>
                            @else
                                <span class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-on-surface border border-border-subtle rounded-none font-mono text-label-sm uppercase">
                                    Exclusivo Assinantes
                                </span>
                            @endif
                        </div>

                        @auth
                            <button type="button"
                                    wire:click="toggleComplete"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-none border font-label text-label-lg transition-colors duration-state-change cursor-pointer {{ $isCompleted ? 'bg-success text-on-success border-success' : 'bg-primary text-on-primary border-primary hover:bg-primary-container' }}">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                                <span>{{ $isCompleted ? 'Aula concluída' : 'Marcar como concluída' }}</span>
                            </button>
                        @endauth
                    </div>

                    <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">
                        {{ $lesson->title }}
                    </h1>

                    @if ($lesson->summary)
                        <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                            {{ $lesson->summary }}
                        </p>
                    @endif
                </div>

                {{-- Study Notes / Content --}}
                @if ($lesson->content)
                    <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-sm">
                        <span class="font-mono text-label-sm text-primary uppercase">Notas técnicas da aula</span>
                        <div class="font-body text-body-md text-on-surface whitespace-pre-line leading-relaxed">
                            {{ $lesson->content }}
                        </div>
                    </article>
                @endif
            @else
                {{-- Locked Paywall --}}
                <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col items-start gap-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-primary text-headline-lg" aria-hidden="true">lock</span>
                        <span class="font-mono text-label-sm text-primary uppercase">Acesso Restrito · LessonPolicy</span>
                    </div>

                    <div class="flex flex-col gap-gutter-sm max-w-xl">
                        <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">
                            Aula exclusiva para assinantes DevStream
                        </h1>
                        <p class="font-body text-body-lg text-on-surface-variant">
                            Assine um dos nossos planos para desbloquear <strong>{{ $lesson->title }}</strong> e todas as demais aulas, trilhas e materiais técnicos da plataforma.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <a href="{{ route('plans.index') }}"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
                            <span>Conhecer planos</span>
                        </a>
                        @guest
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                                <span>Já sou assinante (Entrar)</span>
                            </a>
                        @endguest
                    </div>
                </section>
            @endif

            {{-- Previous / Next Lesson Navigation --}}
            <div class="flex items-center justify-between gap-gutter-md">
                @if ($previousLesson)
                    <a href="{{ route('lessons.show', [$course, $previousLesson]) }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        <span>Aula anterior</span>
                    </a>
                @else
                    <span></span>
                @endif

                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                        <span>Próxima aula</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Right Column: Curriculum Sidebar --}}
        <aside class="lg:col-span-4 bg-surface-container-lowest border border-border-subtle rounded-sm flex flex-col overflow-hidden">
            <div class="p-gutter-lg border-b border-border-subtle bg-surface-container-low flex items-center justify-between">
                <h2 class="font-headline text-headline-md text-on-surface">Ementa do Curso</h2>
                <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">{{ $totalLessons }} aulas</span>
            </div>

            <div class="divide-y divide-border-subtle">
                @foreach ($course->modules as $module)
                    @php
                        $modDone = $module->lessons->whereIn('id', $completedLessonIds)->count();
                    @endphp
                    <div wire:key="player-mod-{{ $module->id }}">
                        <div class="px-gutter-lg py-3 bg-surface-container border-b border-border-subtle flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-md text-on-surface uppercase truncate">
                                Módulo {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $module->title }}
                            </span>
                            <span class="font-mono text-label-sm text-on-surface-variant tabular-nums shrink-0">
                                {{ $modDone }}/{{ $module->lessons->count() }}
                            </span>
                        </div>

                        <ul class="divide-y divide-border-subtle">
                            @foreach ($module->lessons as $item)
                                @php
                                    $isCurrent = $item->id === $lesson->id;
                                    $itemDone = in_array($item->id, $completedLessonIds, true);
                                @endphp
                                <li wire:key="player-lesson-{{ $item->id }}">
                                    <a href="{{ route('lessons.show', [$course, $item]) }}"
                                       class="px-gutter-lg py-3 flex items-center justify-between gap-gutter-sm transition-colors duration-state-change {{ $isCurrent ? 'bg-surface-variant/40' : 'hover:bg-surface-container-low' }}">
                                        <div class="flex items-center gap-gutter-sm min-w-0">
                                            @if ($itemDone)
                                                <span class="material-symbols-outlined text-success text-title-md shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                                            @elseif ($isCurrent)
                                                <span class="material-symbols-outlined text-primary text-title-md shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_circle</span>
                                            @else
                                                <span class="material-symbols-outlined text-on-surface-variant text-title-md shrink-0" aria-hidden="true">radio_button_unchecked</span>
                                            @endif
                                            <span class="{{ $isCurrent ? 'font-label text-label-lg' : 'font-body text-body-md' }} text-on-surface truncate">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}. {{ $item->title }}
                                            </span>
                                        </div>

                                        @if ($item->is_free_preview)
                                            <span class="inline-flex items-center px-gutter-xs py-0.5 bg-success-container text-on-success-container border border-success font-mono text-label-sm shrink-0">
                                                GRÁTIS
                                            </span>
                                        @else
                                            <span class="font-mono text-label-sm {{ $isCurrent ? 'text-primary' : 'text-on-surface-variant' }} tabular-nums shrink-0">
                                                {{ $item->duration_minutes }}m
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
</div>
