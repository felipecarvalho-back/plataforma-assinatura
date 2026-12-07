<div class="mx-auto flex max-w-7xl flex-col gap-14 px-4 py-12 sm:px-6 lg:px-8">
    {{-- Header & Subscription Banner --}}
    <div class="flex flex-col gap-8 border-b border-ink pb-10 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-2">
            <p class="eyebrow">Área do Aluno</p>
            <h1 class="page-title sm:text-5xl">Olá, {{ $user->name }}</h1>
            <p class="max-w-xl text-muted">Acompanhe seu ritmo de estudos e acesse suas formações.</p>
        </div>

        @if ($activeSubscription)
            <div class="card flex items-center justify-between gap-6 px-5 py-4">
                <div class="flex flex-col gap-0.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-forest">Assinatura {{ $activeSubscription->status->label() }}</p>
                    <p class="font-serif text-lg font-semibold">{{ $activeSubscription->plan?->name }}</p>
                    <p class="text-xs text-muted">Acesso válido até {{ $activeSubscription->ends_at->format('d/m/Y') }}</p>
                </div>
                <a href="{{ route('student.subscription') }}" class="btn-outline btn-sm shrink-0">Gerenciar</a>
            </div>
        @else
            <div class="card flex items-center justify-between gap-6 px-5 py-4">
                <div class="flex flex-col gap-0.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-coral">Plano gratuito</p>
                    <p class="font-serif text-lg font-semibold">Você ainda não tem uma assinatura ativa</p>
                    <p class="text-xs text-muted">Desbloqueie todos os módulos e aulas agora mesmo.</p>
                </div>
                <a href="{{ route('plans.index') }}" class="btn-primary btn-sm shrink-0">Ver planos</a>
            </div>
        @endif
    </div>

    {{-- Stats --}}
    <dl class="grid divide-y divide-line border-y border-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        <div class="flex flex-col gap-2 py-6 sm:pr-6">
            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Aulas concluídas</dt>
            <dd class="font-serif text-5xl font-semibold">{{ $completedLessonsCount }}</dd>
        </div>
        <div class="flex flex-col gap-2 py-6 sm:px-6">
            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Cursos disponíveis</dt>
            <dd class="font-serif text-5xl font-semibold">{{ $courses->count() }}</dd>
        </div>
        <div class="flex flex-col gap-2 py-6 sm:pl-6">
            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Status da assinatura</dt>
            <dd class="font-serif text-3xl font-semibold {{ $activeSubscription ? 'text-forest' : 'text-coral-dark' }}">
                {{ $activeSubscription ? $activeSubscription->status->label() : 'Sem plano ativo' }}
            </dd>
        </div>
    </dl>

    {{-- Recent Activity --}}
    @if ($recentProgress->isNotEmpty())
        <section class="flex flex-col gap-5">
            <h2 class="font-serif text-2xl font-semibold">Continuar de onde você parou</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recentProgress as $progress)
                    @if ($progress->lesson?->module?->course)
                        <a wire:key="recent-progress-{{ $progress->id }}"
                           href="{{ route('lessons.show', [$progress->lesson->module->course, $progress->lesson]) }}"
                           class="card-link flex flex-col justify-between gap-4 p-4">
                            <div class="flex flex-col gap-1">
                                <span class="eyebrow">{{ $progress->lesson->module->course->title }}</span>
                                <h3 class="line-clamp-2 font-serif text-lg font-semibold leading-snug">{{ $progress->lesson->title }}</h3>
                            </div>
                            <div class="flex items-center justify-between text-xs text-muted">
                                <span>{{ $progress->completed_at ? 'Concluída' : 'Em andamento' }}</span>
                                <span class="font-semibold text-coral-dark">Retomar &rarr;</span>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- Courses with Progress --}}
    <section class="flex flex-col gap-5">
        <div class="flex items-end justify-between border-b border-line pb-3">
            <h2 class="font-serif text-2xl font-semibold">Cursos para sua evolução</h2>
            <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-coral-dark hover:text-ink">
                Catálogo completo &rarr;
            </a>
        </div>

        <div class="divide-y divide-line">
            @foreach ($courses as $course)
                @php
                    $percent = $courseProgress[$course->id] ?? 0;
                @endphp
                <div wire:key="dash-course-{{ $course->id }}"
                     class="grid items-center gap-4 py-6 md:grid-cols-12 md:gap-8">
                    <div class="flex flex-col gap-2 md:col-span-6">
                        <div class="flex items-center gap-3 text-xs">
                            <span class="badge">{{ $course->category?->name }}</span>
                            <span class="text-muted">{{ $course->lessons_count }} aulas</span>
                        </div>
                        <h3 class="font-serif text-2xl font-semibold leading-snug">
                            <a href="{{ route('courses.show', $course) }}" class="hover:text-coral-dark">
                                {{ $course->title }}
                            </a>
                        </h3>
                        <p class="line-clamp-2 text-sm text-muted">{{ $course->summary }}</p>
                    </div>

                    <div class="flex flex-col gap-2 md:col-span-4">
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>Progresso</span>
                            <span class="font-semibold text-ink">{{ $percent }}%</span>
                        </div>
                        <div class="progress">
                            <div style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    <div class="md:col-span-2 md:text-right">
                        <a href="{{ route('courses.show', $course) }}" class="btn-outline btn-sm">
                            {{ $percent > 0 ? 'Continuar curso' : 'Abrir curso' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
