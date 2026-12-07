<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-bold text-white">Visão Geral</h2>
        <p class="mt-1 text-sm text-zinc-400">Indicadores principais da sua plataforma de assinatura.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5">
            <p class="text-xs text-zinc-400">Alunos cadastrados</p>
            <p class="mt-2 text-2xl font-bold text-white">{{ $totalStudents }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5">
            <p class="text-xs text-zinc-400">Assinaturas válidas</p>
            <p class="mt-2 text-2xl font-bold text-emerald-400">{{ $activeSubscriptionsCount }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5">
            <p class="text-xs text-zinc-400">MRR estimado</p>
            <p class="mt-2 text-2xl font-bold text-indigo-400">{{ $formattedMrr }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5">
            <p class="text-xs text-zinc-400">Cursos publicados</p>
            <p class="mt-2 text-2xl font-bold text-white">{{ $publishedCoursesCount }}</p>
        </div>
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-5">
            <p class="text-xs text-zinc-400">Total de aulas</p>
            <p class="mt-2 text-2xl font-bold text-white">{{ $totalLessonsCount }}</p>
        </div>
    </div>

    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-white">Últimas assinaturas</h3>
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-800 bg-zinc-900 text-xs uppercase text-zinc-400">
                        <tr>
                            <th class="px-5 py-3.5">Aluno</th>
                            <th class="px-5 py-3.5">Plano</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Validade</th>
                            <th class="px-5 py-3.5">Referência</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/80 text-zinc-300">
                        @forelse ($latestSubscriptions as $sub)
                            <tr wire:key="admin-sub-{{ $sub->id }}">
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-white">{{ $sub->user?->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $sub->user?->email }}</p>
                                </td>
                                <td class="px-5 py-3.5">{{ $sub->plan?->name }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full bg-zinc-800 px-2.5 py-0.5 text-xs">
                                        {{ $sub->status->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-zinc-400">
                                    {{ $sub->ends_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-zinc-500">
                                    {{ $sub->gateway_reference }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-sm text-zinc-500">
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
