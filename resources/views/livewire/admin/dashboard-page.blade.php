<div class="flex flex-col gap-gutter-xl">
    {{-- Page Header --}}
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin · EnsureUserIsAdmin</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Visão Geral</h1>
        </div>
        <div class="flex items-center gap-gutter-md">
            <a href="{{ route('admin.courses') }}"
               class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Novo curso</span>
            </a>
        </div>
    </header>

    {{-- 5 KPI Cards --}}
    <section aria-label="Indicadores principais" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-stretch">
        <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
            <span class="font-mono text-label-sm text-on-surface-variant uppercase">MRR Estimado</span>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $formattedMrr }}</p>
            <span class="font-body text-body-sm text-success">Receita mensal recorrente</span>
        </article>

        <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
            <span class="font-mono text-label-sm text-on-surface-variant uppercase">Assinaturas Válidas</span>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $activeSubscriptionsCount }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Ativas ou no prazo</span>
        </article>

        <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
            <span class="font-mono text-label-sm text-on-surface-variant uppercase">Alunos</span>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $totalStudents }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Contas cadastradas</span>
        </article>

        <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
            <span class="font-mono text-label-sm text-on-surface-variant uppercase">Cursos Publicados</span>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $publishedCoursesCount }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Disponíveis no catálogo</span>
        </article>

        <article class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-md flex flex-col justify-between gap-gutter-sm h-full">
            <span class="font-mono text-label-sm text-on-surface-variant uppercase">Total de Aulas</span>
            <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $totalLessonsCount }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Em todos os módulos</span>
        </article>
    </section>

    {{-- Latest Subscriptions Table --}}
    <section class="flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface">Últimas Assinaturas</h2>
            <span class="font-mono text-label-sm text-on-surface-variant">SimulatedSubscriptionGateway</span>
        </div>

        <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-border-subtle">
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant uppercase">Aluno</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant uppercase">Plano</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant uppercase">Valor</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant uppercase">Expira em</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface-variant uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($latestSubscriptions as $sub)
                        <tr wire:key="admin-sub-{{ $sub->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-lg py-4 font-body text-body-md text-on-surface">
                                <div class="flex flex-col">
                                    <span>{{ $sub->user?->name }}</span>
                                    <span class="font-mono text-label-sm text-on-surface-variant">{{ $sub->user?->email }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-4 font-body text-body-md text-on-surface-variant">
                                {{ $sub->plan?->name }}
                            </td>
                            <td class="px-gutter-lg py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                {{ $sub->plan ? $sub->plan->formattedPrice().$sub->plan->billing_cycle->shortSuffix() : '-' }}
                            </td>
                            <td class="px-gutter-lg py-4 font-mono text-mono-md text-on-surface-variant tabular-nums">
                                {{ $sub->ends_at->format('d/m/Y') }}
                            </td>
                            <td class="px-gutter-lg py-4">
                                @php
                                    $statusClasses = match ($sub->status) {
                                        \App\Enums\SubscriptionStatus::Active => 'bg-success-container text-on-success-container border-success',
                                        \App\Enums\SubscriptionStatus::Canceled => 'bg-warning-container text-on-warning-container border-warning',
                                        \App\Enums\SubscriptionStatus::Expired => 'bg-error-container text-on-error-container border-error',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-gutter-sm py-1 {{ $statusClasses }} border rounded-none font-mono text-label-sm uppercase">
                                    {{ $sub->status->label() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-6 text-center font-body text-body-md text-on-surface-variant">
                                Nenhuma assinatura encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
