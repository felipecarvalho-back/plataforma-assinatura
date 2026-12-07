<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 space-y-10">
    {{-- Header & Subscription Banner --}}
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Área do Aluno</p>
            <h1 class="mt-1 text-3xl font-bold text-white">Olá, {{ $user->name }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Acompanhe seu ritmo de estudos e acesse suas formações.</p>
        </div>

        @if ($activeSubscription)
            <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-4 flex items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Assinatura {{ $activeSubscription->status->label() }}</p>
                    <p class="text-sm font-bold text-white">{{ $activeSubscription->plan?->name }}</p>
                    <p class="text-xs text-emerald-200/80">Acesso válido até {{ $activeSubscription->ends_at->format('d/m/Y') }}</p>
                </div>
                <a href="{{ route('student.subscription') }}"
                   class="rounded-xl border border-emerald-500/40 px-3.5 py-2 text-xs font-semibold text-emerald-200 hover:bg-emerald-500/20 transition">
                    Gerenciar
                </a>
            </div>
        @else
            <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 px-5 py-4 flex items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Plano gratuito</p>
                    <p class="text-sm font-bold text-white">Você ainda não tem uma assinatura ativa</p>
                    <p class="text-xs text-amber-200/80">Desbloqueie todos os módulos e aulas agora mesmo.</p>
                </div>
                <a href="{{ route('plans.index') }}"
                   class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                    Ver planos
                </a>
            </div>
        @endif
    </div>

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
            <p class="text-xs text-zinc-400">Aulas concluídas</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $completedLessonsCount }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
            <p class="text-xs text-zinc-400">Cursos disponíveis</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $courses->count() }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
            <p class="text-xs text-zinc-400">Status da assinatura</p>
            <p class="mt-2 text-xl font-bold {{ $activeSubscription ? 'text-emerald-400' : 'text-amber-300' }}">
                {{ $activeSubscription ? $activeSubscription->status->label() : 'Sem plano ativo' }}
            </p>
        </div>
    </div>

    {{-- Recent Activity --}}
    @if ($recentProgress->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-lg font-bold text-white">Continuar de onde você parou</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recentProgress as $progress)
                    @if ($progress->lesson?->module?->course)
                        <a wire:key="recent-progress-{{ $progress->id }}"
                           href="{{ route('lessons.show', [$progress->lesson->module->course, $progress->lesson]) }}"
                           class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-4 hover:border-indigo-500/50 transition flex flex-col justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-medium text-indigo-400">
                                    {{ $progress->lesson->module->course->title }}
                                </span>
                                <h3 class="mt-1 text-sm font-semibold text-white line-clamp-2">
                                    {{ $progress->lesson->title }}
                                </h3>
                            </div>
                            <div class="flex items-center justify-between text-xs text-zinc-400">
                                <span>{{ $progress->completed_at ? 'Concluída' : 'Em andamento' }}</span>
                                <span class="text-indigo-400 font-medium">Retomar &rarr;</span>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- Courses with Progress --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-white">Cursos para sua evolução</h2>
            <a href="{{ route('courses.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition">
                Catálogo completo &rarr;
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
                @php
                    $percent = $courseProgress[$course->id] ?? 0;
                @endphp
                <div wire:key="dash-course-{{ $course->id }}"
                     class="flex flex-col rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6">
                    <div class="flex items-center justify-between text-xs mb-3">
                        <span class="rounded-full border border-indigo-500/30 bg-indigo-500/10 px-2.5 py-0.5 text-indigo-300">
                            {{ $course->category?->name }}
                        </span>
                        <span class="text-zinc-400">{{ $course->lessons_count }} aulas</span>
                    </div>

                    <h3 class="text-base font-semibold text-white">
                        <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-300 transition">
                            {{ $course->title }}
                        </a>
                    </h3>

                    <p class="mt-2 text-xs text-zinc-400 line-clamp-2 grow">{{ $course->summary }}</p>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs text-zinc-400 mb-1.5">
                            <span>Progresso</span>
                            <span class="font-semibold text-white">{{ $percent }}%</span>
                        </div>
                        <div class="h-1.5 w-full rounded-full bg-zinc-800 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-500 transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    <a href="{{ route('courses.show', $course) }}"
                       class="mt-5 inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800/80 px-4 py-2 text-xs font-semibold text-white hover:bg-zinc-800 transition">
                        {{ $percent > 0 ? 'Continuar curso' : 'Abrir curso' }}
                    </a>
                </div>
            @endforeach
        </div>
    </section>
</div>
