<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8 space-y-10">
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Faturamento &amp; Acesso</p>
        <h1 class="mt-1 text-3xl font-bold text-white">Minha Assinatura</h1>
    </div>

    {{-- Current Subscription --}}
    @if ($activeSubscription)
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $activeSubscription->status === \App\Enums\SubscriptionStatus::Active ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' }}">
                        {{ $activeSubscription->status->label() }}
                    </span>
                    <span class="text-xs font-mono text-zinc-500">Ref: {{ $activeSubscription->gateway_reference }}</span>
                </div>

                <h2 class="text-2xl font-bold text-white">
                    Plano {{ $activeSubscription->plan?->name }}
                </h2>

                <p class="text-sm text-zinc-400">
                    Início em {{ $activeSubscription->starts_at->format('d/m/Y') }} &middot;
                    Acesso garantido até <strong class="text-white">{{ $activeSubscription->ends_at->format('d/m/Y') }}</strong>
                </p>

                @if ($activeSubscription->canceled_at)
                    <p class="text-xs text-amber-300">
                        Renovação cancelada em {{ $activeSubscription->canceled_at->format('d/m/Y') }}. Seu acesso continua liberado até o fim do período vigente.
                    </p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('plans.index') }}"
                   class="rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-xs font-semibold text-white hover:bg-zinc-700 transition">
                    Trocar de plano
                </a>

                @if ($activeSubscription->status === \App\Enums\SubscriptionStatus::Active)
                    <button type="button"
                            wire:click="cancelSubscription"
                            wire:confirm="Tem certeza que deseja cancelar a renovação? Você manterá acesso até o fim do período atual."
                            class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-2.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition cursor-pointer">
                        Cancelar renovação
                    </button>
                @endif
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-8 text-center space-y-4">
            <h2 class="text-xl font-bold text-white">Você ainda não possui assinatura ativa</h2>
            <p class="text-sm text-zinc-400 max-w-lg mx-auto">
                Escolha um plano abaixo para liberar instantaneamente todo o catálogo de cursos de TI.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                @foreach ($availablePlans as $plan)
                    <a wire:key="sub-plan-{{ $plan->id }}"
                       href="{{ route('subscriptions.checkout', $plan) }}"
                       class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                        Assinar {{ $plan->name }} ({{ $plan->formattedPrice() }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- History --}}
    <section class="space-y-4">
        <h2 class="text-lg font-bold text-white">Histórico de Assinaturas</h2>

        @if ($subscriptions->isEmpty())
            <p class="text-sm text-zinc-500">Nenhuma assinatura registrada até o momento.</p>
        @else
            <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-800 bg-zinc-900 text-xs uppercase text-zinc-400">
                            <tr>
                                <th class="px-5 py-3.5">Plano</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Período</th>
                                <th class="px-5 py-3.5">Referência</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/80 text-zinc-300">
                            @foreach ($subscriptions as $sub)
                                <tr wire:key="sub-history-{{ $sub->id }}">
                                    <td class="px-5 py-4 font-medium text-white">
                                        {{ $sub->plan?->name ?? 'Plano removido' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full bg-zinc-800 px-2.5 py-0.5 text-xs">
                                            {{ $sub->status->label() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-zinc-400">
                                        {{ $sub->starts_at->format('d/m/Y') }} &mdash; {{ $sub->ends_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-4 font-mono text-xs text-zinc-500">
                                        {{ $sub->gateway_reference ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
</div>
