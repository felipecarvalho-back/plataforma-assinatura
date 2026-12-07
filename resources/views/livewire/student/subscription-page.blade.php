<div class="mx-auto flex max-w-5xl flex-col gap-12 px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-2 border-b border-ink pb-8">
        <p class="eyebrow">Faturamento &amp; Acesso</p>
        <h1 class="page-title sm:text-5xl">Minha Assinatura</h1>
    </div>

    {{-- Current Subscription --}}
    @if ($activeSubscription)
        <div class="card flex flex-col gap-6 p-6 sm:p-8 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <span class="{{ $activeSubscription->status === \App\Enums\SubscriptionStatus::Active ? 'badge-free' : 'badge-accent' }}">
                        {{ $activeSubscription->status->label() }}
                    </span>
                    <span class="font-mono text-xs text-muted">Ref: {{ $activeSubscription->gateway_reference }}</span>
                </div>

                <h2 class="font-serif text-3xl font-semibold">
                    Plano {{ $activeSubscription->plan?->name }}
                </h2>

                <p class="text-sm text-muted">
                    Início em {{ $activeSubscription->starts_at->format('d/m/Y') }} &middot;
                    Acesso garantido até <strong class="text-ink">{{ $activeSubscription->ends_at->format('d/m/Y') }}</strong>
                </p>

                @if ($activeSubscription->canceled_at)
                    <p class="text-sm text-coral-dark">
                        Renovação cancelada em {{ $activeSubscription->canceled_at->format('d/m/Y') }}. Seu acesso continua liberado até o fim do período vigente.
                    </p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('plans.index') }}" class="btn-outline btn-sm">Trocar de plano</a>

                @if ($activeSubscription->status === \App\Enums\SubscriptionStatus::Active)
                    <button type="button"
                            wire:click="cancelSubscription"
                            wire:confirm="Tem certeza que deseja cancelar a renovação? Você manterá acesso até o fim do período atual."
                            class="btn-danger btn-sm">
                        Cancelar renovação
                    </button>
                @endif
            </div>
        </div>
    @else
        <div class="card flex flex-col gap-4 p-8">
            <h2 class="font-serif text-2xl font-semibold">Você ainda não possui assinatura ativa</h2>
            <p class="max-w-lg text-muted">
                Escolha um plano abaixo para liberar instantaneamente todo o catálogo de cursos de TI.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                @foreach ($availablePlans as $plan)
                    <a wire:key="sub-plan-{{ $plan->id }}"
                       href="{{ route('subscriptions.checkout', $plan) }}"
                       class="btn-primary">
                        Assinar {{ $plan->name }} ({{ $plan->formattedPrice() }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- History --}}
    <section class="flex flex-col gap-4">
        <h2 class="font-serif text-2xl font-semibold">Histórico de Assinaturas</h2>

        @if ($subscriptions->isEmpty())
            <p class="text-sm text-muted">Nenhuma assinatura registrada até o momento.</p>
        @else
            <div class="table-wrap">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="table-head">
                            <tr>
                                <th class="px-5 py-3.5">Plano</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Período</th>
                                <th class="px-5 py-3.5">Referência</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            @foreach ($subscriptions as $sub)
                                <tr wire:key="sub-history-{{ $sub->id }}">
                                    <td class="px-5 py-4 font-medium text-ink">
                                        {{ $sub->plan?->name ?? 'Plano removido' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="badge">{{ $sub->status->label() }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-muted">
                                        {{ $sub->starts_at->format('d/m/Y') }} &mdash; {{ $sub->ends_at->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-4 font-mono text-xs text-muted">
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
