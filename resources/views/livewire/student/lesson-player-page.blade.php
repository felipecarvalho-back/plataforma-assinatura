<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Top Breadcrumb --}}
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
        <div class="flex items-center gap-2 text-sm text-muted">
            <a href="{{ route('courses.show', $course) }}" class="hover:text-ink">
                &larr; {{ $course->title }}
            </a>
            <span>/</span>
            <span class="text-ink">{{ $lesson->title }}</span>
        </div>

        @auth
            <div class="flex items-center gap-3 text-xs text-muted">
                <span>Progresso do curso:</span>
                <div class="progress w-28">
                    <div style="width: {{ $progressPercent }}%"></div>
                </div>
                <span class="font-semibold text-ink">{{ $progressPercent }}%</span>
            </div>
        @endauth
    </div>

    <div class="grid gap-10 lg:grid-cols-12">
        {{-- Main Player Area --}}
        <div class="flex flex-col gap-8 lg:col-span-8">
            @if ($canWatch)
                {{-- Video Stage --}}
                <div class="flex aspect-video w-full flex-col items-center justify-center rounded-md bg-ink p-6 text-center text-paper">
                    <h2 class="font-serif text-2xl font-semibold">{{ $lesson->title }}</h2>
                    <p class="mt-2 text-sm text-paper/60">Duração estimada: {{ $lesson->duration_minutes }} minutos</p>

                    @if ($lesson->video_url)
                        <p class="mt-4 max-w-full truncate rounded-md border border-paper/20 px-3 py-1.5 font-mono text-[11px] text-paper/70">
                            Stream: {{ $lesson->video_url }}
                        </p>
                    @endif
                </div>

                {{-- Lesson Header & Completion Action --}}
                <div class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-3">
                            @if ($lesson->is_free_preview)
                                <span class="badge-free">Prévia gratuita</span>
                            @endif
                            <span class="eyebrow">{{ $lesson->module?->title }}</span>
                        </div>
                        <h1 class="page-title">{{ $lesson->title }}</h1>
                    </div>

                    @auth
                        <button type="button"
                                wire:click="toggleComplete"
                                class="shrink-0 {{ $isCompleted ? 'btn-outline' : 'btn-primary' }}">
                            <span>{{ $isCompleted ? '✓ Aula concluída' : 'Marcar como concluída' }}</span>
                        </button>
                    @endauth
                </div>

                {{-- Lesson Text Content --}}
                <div class="flex flex-col gap-4">
                    @if ($lesson->summary)
                        <p class="font-serif text-xl leading-relaxed text-ink">{{ $lesson->summary }}</p>
                    @endif

                    @if ($lesson->content)
                        <div class="whitespace-pre-line leading-relaxed text-ink/90">
                            {{ $lesson->content }}
                        </div>
                    @endif
                </div>
            @else
                {{-- Locked Paywall --}}
                <div class="card flex flex-col items-start gap-5 p-8 sm:p-12">
                    <p class="eyebrow">Conteúdo para assinantes</p>

                    <div class="flex max-w-xl flex-col gap-3">
                        <h1 class="page-title">Aula exclusiva para assinantes DevStream</h1>
                        <p class="text-muted">
                            Assine um dos nossos planos para desbloquear <strong class="text-ink">{{ $lesson->title }}</strong> e todas as demais aulas e trilhas da plataforma.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ route('plans.index') }}" class="btn-primary">Conhecer planos</a>
                        @guest
                            <a href="{{ route('login') }}" class="btn-outline">Já sou assinante (Entrar)</a>
                        @endguest
                    </div>
                </div>
            @endif

            {{-- Prev / Next Navigation --}}
            <div class="flex items-center justify-between gap-4 border-t border-line pt-6">
                @if ($previousLesson)
                    <a href="{{ route('lessons.show', [$course, $previousLesson]) }}" class="btn-outline btn-sm">
                        &larr; Aula anterior
                    </a>
                @else
                    <span></span>
                @endif

                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="btn-outline btn-sm">
                        Próxima aula &rarr;
                    </a>
                @endif
            </div>
        </div>

        {{-- Curriculum Sidebar --}}
        <aside class="lg:col-span-4">
            <div class="sticky top-6 flex flex-col gap-4">
                <div class="border-b border-ink pb-3">
                    <h2 class="font-serif text-xl font-semibold">Aulas do curso</h2>
                    <p class="mt-0.5 text-xs text-muted">{{ $course->title }}</p>
                </div>

                <div class="flex max-h-[34rem] flex-col gap-6 overflow-y-auto pr-1">
                    @foreach ($course->modules as $module)
                        <div wire:key="player-mod-{{ $module->id }}" class="flex flex-col gap-1">
                            <p class="eyebrow pb-1">
                                {{ $loop->iteration }}. {{ $module->title }}
                            </p>

                            <div class="flex flex-col divide-y divide-line border-y border-line">
                                @foreach ($module->lessons as $item)
                                    @php
                                        $isCurrent = $item->id === $lesson->id;
                                        $itemDone = in_array($item->id, $completedLessonIds, true);
                                    @endphp
                                    <a wire:key="player-lesson-{{ $item->id }}"
                                       href="{{ route('lessons.show', [$course, $item]) }}"
                                       class="flex items-center justify-between gap-3 border-l-2 px-3 py-2.5 text-sm transition {{ $isCurrent ? 'border-coral bg-coral-soft font-semibold text-ink' : 'border-transparent text-muted hover:bg-sand hover:text-ink' }}">
                                        <span class="truncate">
                                            {{ $itemDone ? '✓ ' : '' }}{{ $item->title }}
                                        </span>
                                        <span class="shrink-0 text-[11px] text-muted">
                                            {{ $item->is_free_preview ? 'Grátis' : $item->duration_minutes.'m' }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
