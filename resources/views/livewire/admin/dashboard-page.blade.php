<div class="flex flex-col gap-8">
    <div>
        <p class="eyebrow">Painel</p>
        <h2 class="page-title mt-2">Visão Geral</h2>
        <p class="mt-2 text-sm text-muted">Indicadores principais da sua plataforma de assinatura.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Alunos cadastrados</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ $totalStudents }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Assinaturas válidas</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-forest">{{ $activeSubscriptionsCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">MRR estimado</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-coral">{{ $formattedMrr }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Cursos publicados</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ $publishedCoursesCount }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total de aulas</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-ink">{{ $totalLessonsCount }}</p>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <h3 class="text-xl font-semibold text-ink">Últimas assinaturas</h3>
        <div class="table-wrap">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="table-head">
                        <tr>
                            <th class="px-5 py-3.5">Aluno</th>
                            <th class="px-5 py-3.5">Plano</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Validade</th>
                            <th class="px-5 py-3.5">Referência</th>
                        </tr>
                    </thead>
                    <tbody class="table-body text-ink">
                        @forelse ($latestSubscriptions as $sub)
                            <tr wire:key="admin-sub-{{ $sub->id }}">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-ink">{{ $sub->user?->name }}</p>
                                    <p class="text-xs text-muted">{{ $sub->user?->email }}</p>
                                </td>
                                <td class="px-5 py-3.5">{{ $sub->plan?->name }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="badge">
                                        {{ $sub->status->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-muted">
                                    {{ $sub->ends_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-muted">
                                    {{ $sub->gateway_reference }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-sm text-muted">
                                    Nenhuma assinatura encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
