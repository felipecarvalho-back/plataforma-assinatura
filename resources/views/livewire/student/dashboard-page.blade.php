<div class="max-w-7xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    {{-- Greeting & Summary --}}
    <section class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-lg">
            <span class="font-mono text-label-sm text-primary uppercase">/painel · Área do Aluno</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">
                Olá, {{ $user->name }}. Bom retorno aos estudos.
            </h1>
        </div>

        @if (! $user->hasVerifiedEmail())
            <div class="bg-warning-container text-on-warning-container border border-warning p-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="font-body text-body-sm">Seu endereço de e-mail ainda não foi confirmado.</span>
                <a href="{{ route('verification.notice') }}" class="font-label text-label-md underline">
                    Verificar e-mail agora →
                </a>
            </div>
        @endif

        {{-- 3 KPI Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-sm h-full">
                <span class="font-mono text-label-sm text-on-surface-variant uppercase">Aulas Concluídas</span>
                <p class="font-headline text-display-md text-on-surface tabular-nums">{{ $completedLessonsCount }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Progresso registrado na plataforma</span>
            </article>

            <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-sm h-full">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Assinatura</span>
                    @if ($activeSubscription)
                        <span class="inline-flex items-center px-gutter-sm py-0.5 {{ $activeSubscription->status === \App\Enums\SubscriptionStatus::Active ? 'bg-success-container text-on-success-container border-success' : 'bg-warning-container text-on-warning-container border-warning' }} border rounded-none font-mono text-label-sm uppercase">
                            {{ $activeSubscription->status->label() }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-gutter-sm py-0.5 bg-surface-container text-on-surface-variant border border-border-subtle rounded-none font-mono text-label-sm uppercase">
                            Sem plano
                        </span>
                    @endif
                </div>

                @if ($activeSubscription)
                    <p class="font-headline text-headline-lg text-on-surface">{{ $activeSubscription->plan?->name }}</p>
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                            Válida até {{ $activeSubscription->ends_at->format('d/m/Y') }}
                        </span>
                        <a href="{{ route('student.subscription') }}" class="font-label text-label-md text-primary hover:underline">
                            Gerenciar →
                        </a>
                    </div>
                @else
                    <p class="font-headline text-headline-md text-on-surface">Acesso apenas a prévias</p>
                    <a href="{{ route('plans.index') }}" class="font-label text-label-md text-primary hover:underline">
                        Conhecer planos →
                    </a>
                @endif
            </article>

            <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-sm h-full">
                <span class="font-mono text-label-sm text-on-surface-variant uppercase">Cursos Publicados</span>
                <p class="font-headline text-display-md text-on-surface tabular-nums">{{ $courses->count() }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Disponíveis no catálogo técnico</span>
            </article>
        </div>
    </section>

    {{-- Progress by Course & Recent Lessons --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Course Progress --}}
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="flex items-baseline justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-md text-on-surface">Progresso por curso</h2>
                <a href="{{ route('courses.index') }}" class="font-label text-label-md text-primary hover:underline">
                    Ver catálogo →
                </a>
            </div>

            @foreach ($courses as $course)
                @php $percent = $courseProgress[$course->id] ?? 0; @endphp
                <article wire:key="dash-course-{{ $course->id }}"
                         class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-start justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-mono text-label-sm text-primary uppercase">
                                {{ $course->category?->name }}
                            </span>
                            <h3 class="font-headline text-headline-md text-on-surface">
                                <a href="{{ route('courses.show', $course) }}" class="hover:text-primary transition-colors duration-state-change">
                                    {{ $course->title }}
                                </a>
                            </h3>
                        </div>
                        <span class="font-mono text-label-sm text-on-surface tabular-nums shrink-0">{{ $percent }}%</span>
                    </div>

                    <div class="w-full h-2 bg-surface-container-highest overflow-hidden">
                        <div class="h-full bg-primary transition-all" style="width: {{ $percent }}%"></div>
                    </div>

                    <div class="flex items-center justify-between pt-gutter-xs">
                        <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                            {{ $course->lessons_count }} aulas · {{ $course->estimated_hours }}h
                        </span>

                        @if ($percent > 0)
                            <a href="{{ route('courses.show', $course) }}"
                               class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                                <span>Continuar curso</span>
                            </a>
                        @else
                            <a href="{{ route('courses.show', $course) }}"
                               class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                                <span>Abrir curso</span>
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Recently Accessed Lessons --}}
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface">Últimas aulas acessadas</h2>

            @if ($recentProgress->isEmpty())
                <div class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-sm">
                    <p class="font-body text-body-md text-on-surface-variant">
                        Você ainda não iniciou nenhuma aula. Escolha um curso ao lado ou comece por uma prévia gratuita.
                    </p>
                    <a href="{{ route('courses.index') }}" class="font-label text-label-md text-primary hover:underline">
                        Explorar catálogo →
                    </a>
                </div>
            @else
                <div class="bg-surface-container-lowest border border-border-subtle rounded-sm divide-y divide-border-subtle">
                    @foreach ($recentProgress as $progress)
                        @if ($progress->lesson?->module?->course)
                            <a wire:key="recent-progress-{{ $progress->id }}"
                               href="{{ route('lessons.show', [$progress->lesson->module->course, $progress->lesson]) }}"
                               class="p-gutter-md flex items-center justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change">
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-label text-label-lg text-on-surface truncate">
                                        {{ $progress->lesson->title }}
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-variant truncate">
                                        {{ $progress->lesson->module->course->title }} · {{ $progress->completed_at ? 'Concluída' : 'Em andamento' }}
                                    </span>
                                </div>

                                @if ($progress->completed_at)
                                    <span class="material-symbols-outlined text-success text-title-lg shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                                @else
                                    <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">play_circle</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($certificates->isNotEmpty())
                <div class="pt-gutter-md flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-md text-on-surface">Meus certificados</h2>
                    <div class="bg-surface-container-lowest border border-border-subtle rounded-sm divide-y divide-border-subtle">
                        @foreach ($certificates as $cert)
                            <a wire:key="dash-cert-{{ $cert->id }}"
                               href="{{ route('certificates.verify', $cert->code) }}"
                               class="p-gutter-md flex items-center justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change">
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-label text-label-lg text-on-surface truncate">
                                        {{ $cert->course?->title }}
                                    </span>
                                    <span class="font-mono text-label-sm text-primary">
                                        {{ $cert->code }} · {{ $cert->issued_at->format('d/m/Y') }}
                                    </span>
                                </div>
                                <span class="material-symbols-outlined text-success text-title-lg shrink-0" aria-hidden="true">workspace_premium</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
