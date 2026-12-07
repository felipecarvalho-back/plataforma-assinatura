<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Top Breadcrumb --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs text-zinc-400">
            <a href="{{ route('courses.show', $course) }}" class="hover:text-white transition">
                &larr; {{ $course->title }}
            </a>
            <span>/</span>
            <span class="text-zinc-200">{{ $lesson->title }}</span>
        </div>

        @auth
            <div class="flex items-center gap-3 text-xs text-zinc-400">
                <span>Progresso do curso:</span>
                <div class="w-28 h-2 rounded-full bg-zinc-800 overflow-hidden">
                    <div class="h-full bg-emerald-500 transition-all" style="width: {{ $progressPercent }}%"></div>
                </div>
                <span class="font-semibold text-emerald-400">{{ $progressPercent }}%</span>
            </div>
        @endauth
    </div>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Main Player Area --}}
        <div class="lg:col-span-8 space-y-6">
            @if ($canWatch)
                {{-- Video Stage --}}
                <div class="aspect-video w-full rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-950 to-indigo-950/50 flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600/20 border border-indigo-500/40 text-indigo-300 text-lg font-bold">
                        &#9654;
                    </div>
                    <h2 class="text-lg font-semibold text-white">{{ $lesson->title }}</h2>
                    <p class="mt-1 text-xs text-zinc-400">Duração estimada: {{ $lesson->duration_minutes }} minutos</p>

                    @if ($lesson->video_url)
                        <p class="mt-4 rounded-lg border border-zinc-800 bg-zinc-900/90 px-3 py-1.5 font-mono text-[11px] text-zinc-400 max-w-full truncate">
                            Stream: {{ $lesson->video_url }}
                        </p>
                    @endif
                </div>

                {{-- Lesson Header & Completion Action --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-800 pb-6">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if ($lesson->is_free_preview)
                                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-medium text-emerald-300">
                                    Prévia gratuita
                                </span>
                            @endif
                            <span class="text-xs text-zinc-500">{{ $lesson->module?->title }}</span>
                        </div>
                        <h1 class="text-2xl font-bold text-white">{{ $lesson->title }}</h1>
                    </div>

                    @auth
                        <button type="button"
                                wire:click="toggleComplete"
                                class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition cursor-pointer shrink-0 {{ $isCompleted ? 'border border-emerald-500/40 bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25' : 'bg-indigo-600 text-white hover:bg-indigo-500' }}">
                            <span>{{ $isCompleted ? '✓ Aula concluída' : 'Marcar como concluída' }}</span>
                        </button>
                    @endauth
                </div>

                {{-- Lesson Text Content --}}
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-6 space-y-4">
                    @if ($lesson->summary)
                        <p class="text-sm font-medium text-zinc-200">{{ $lesson->summary }}</p>
                    @endif

                    @if ($lesson->content)
                        <div class="text-sm text-zinc-300 leading-relaxed whitespace-pre-line">
                            {{ $lesson->content }}
                        </div>
                    @endif
                </div>
            @else
                {{-- Locked Paywall --}}
                <div class="rounded-2xl border border-indigo-500/30 bg-gradient-to-b from-zinc-900 to-zinc-950 p-8 sm:p-12 text-center space-y-5">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-indigo-500/30 bg-indigo-500/10 text-indigo-300 text-xl font-bold">
                        &#128274;
                    </div>

                    <div class="space-y-2 max-w-lg mx-auto">
                        <h1 class="text-2xl font-bold text-white">Aula exclusiva para assinantes DevStream</h1>
                        <p class="text-sm text-zinc-400">
                            Assine um dos nossos planos para desbloquear <strong>{{ $lesson->title }}</strong> e todas as demais aulas e trilhas da plataforma.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                        <a href="{{ route('plans.index') }}"
                           class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition">
                            Conhecer planos
                        </a>
                        @guest
                            <a href="{{ route('login') }}"
                               class="rounded-xl border border-zinc-700 bg-zinc-900 px-6 py-3 text-sm font-semibold text-zinc-200 hover:bg-zinc-800 transition">
                                Já sou assinante (Entrar)
                            </a>
                        @endguest
                    </div>
                </div>
            @endif

            {{-- Prev / Next Navigation --}}
            <div class="flex items-center justify-between gap-4 pt-2">
                @if ($previousLesson)
                    <a href="{{ route('lessons.show', [$course, $previousLesson]) }}"
                       class="rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-xs font-semibold text-zinc-300 hover:border-zinc-700 hover:text-white transition">
                        &larr; Aula anterior
                    </a>
                @else
                    <span></span>
                @endif

                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                       class="rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-xs font-semibold text-zinc-300 hover:border-zinc-700 hover:text-white transition">
                        Próxima aula &rarr;
                    </a>
                @endif
            </div>
        </div>

        {{-- Curriculum Sidebar --}}
        <aside class="lg:col-span-4">
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 overflow-hidden sticky top-24">
                <div class="border-b border-zinc-800 bg-zinc-900 px-5 py-4">
                    <h2 class="text-sm font-bold text-white">Aulas do curso</h2>
                    <p class="text-xs text-zinc-400 mt-0.5">{{ $course->title }}</p>
                </div>

                <div class="max-h-[34rem] overflow-y-auto divide-y divide-zinc-800/80">
                    @foreach ($course->modules as $module)
                        <div wire:key="player-mod-{{ $module->id }}" class="p-4 space-y-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-400">
                                {{ $loop->iteration }}. {{ $module->title }}
                            </p>

                            <div class="space-y-1">
                                @foreach ($module->lessons as $item)
                                    @php
                                        $isCurrent = $item->id === $lesson->id;
                                        $itemDone = in_array($item->id, $completedLessonIds, true);
                                    @endphp
                                    <a wire:key="player-lesson-{{ $item->id }}"
                                       href="{{ route('lessons.show', [$course, $item]) }}"
                                       class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs transition {{ $isCurrent ? 'bg-indigo-600/20 text-white border border-indigo-500/40' : 'text-zinc-400 hover:bg-zinc-800/70 hover:text-zinc-200' }}">
                                        <span class="truncate">
                                            {{ $itemDone ? '✓ ' : '' }}{{ $item->title }}
                                        </span>
                                        <span class="shrink-0 text-[11px] text-zinc-500">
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
