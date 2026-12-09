<div class="max-w-5xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-lg">
        <span class="font-mono text-label-sm text-primary uppercase">/minha-assinatura · SubscriptionService</span>
        <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Minha Assinatura</h1>
    </div>

    {{-- Current Subscription Card --}}
    @if ($activeSubscription)
        <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-start justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <div class="flex items-center gap-gutter-sm">
                        <h2 class="font-headline text-headline-lg text-on-surface">{{ $activeSubscription->plan?->name }}</h2>
                        <span class="inline-flex items-center px-gutter-sm py-1 {{ $activeSubscription->status === \App\Enums\SubscriptionStatus::Active ? 'bg-success-container text-on-success-container border-success' : 'bg-warning-container text-on-warning-container border-warning' }} border rounded-none font-mono text-label-sm uppercase">
                            {{ $activeSubscription->status->label() }}
                        </span>
                    </div>
                    @if ($activeSubscription->plan?->description)
                        <p class="font-body text-body-md text-on-surface-variant">{{ $activeSubscription->plan->description }}</p>
                    @endif
                </div>

                @if ($activeSubscription->plan)
                    <div class="text-left sm:text-right">
                        <p class="font-headline text-display-md text-on-surface tabular-nums">
                            {{ $activeSubscription->plan->formattedPrice() }}<span class="font-body text-body-md text-on-surface-variant">{{ $activeSubscription->plan->billing_cycle->shortSuffix() }}</span>
                        </p>
                        <span class="font-mono text-label-sm text-on-surface-variant uppercase">
                            Ciclo {{ $activeSubscription->plan->billing_cycle->label() }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Válida até (ends_at)</span>
                    <span class="font-mono text-mono-md text-on-surface tabular-nums">{{ $activeSubscription->ends_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Gateway &amp; Referência</span>
                    <span class="font-mono text-mono-md text-on-surface">{{ $activeSubscription->gateway_reference ?? $activeSubscription->gateway }}</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Renovação automática</span>
                    <span class="font-body text-body-md text-on-surface">
                        @if ($activeSubscription->canceled_at)
                            Cancelada em {{ $activeSubscription->canceled_at->format('d/m/Y') }}
                        @else
                            Ativada
                        @endif
                    </span>
                </div>
            </div>

            <div class="pt-gutter-md border-t border-border-subtle flex flex-wrap items-center justify-between gap-gutter-md">
                <p class="font-body text-body-sm text-on-surface-variant max-w-lg">
                    Ao cancelar a renovação, seu acesso às aulas exclusivas permanece ativo até {{ $activeSubscription->ends_at->format('d/m/Y') }}.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <a href="{{ route('plans.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                        Trocar de plano
                    </a>

                    @if ($activeSubscription->status === \App\Enums\SubscriptionStatus::Active)
                        <button type="button"
                                wire:click="cancelSubscription"
                                wire:confirm="Tem certeza que deseja cancelar a renovação? Você manterá acesso até o fim do período atual."
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-error rounded-none border border-error font-label text-label-lg hover:bg-error-container transition-colors duration-state-change cursor-pointer">
                            Cancelar renovação
                        </button>
                    @endif
                </div>
            </div>
        </section>
    @else
        <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-lg text-on-surface">Você ainda não possui assinatura ativa</h2>
            <p class="font-body text-body-md text-on-surface-variant max-w-xl">
                Escolha um plano abaixo para liberar imediatamente todas as trilhas, módulos e aulas exclusivas da plataforma.
            </p>
            <div class="flex flex-wrap gap-gutter-md pt-gutter-xs">
                @foreach ($availablePlans as $plan)
                    <a wire:key="sub-plan-{{ $plan->id }}"
                       href="{{ route('subscriptions.checkout', $plan) }}"
                       class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-none font-label text-label-lg transition-colors duration-state-change {{ $plan->is_featured ? 'bg-primary text-on-primary border border-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-on-surface hover:bg-surface-container-low' }}">
                        Assinar {{ $plan->name }} ({{ $plan->formattedPrice() }})
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Billing History --}}
    <section class="flex flex-col gap-gutter-md">
        <h2 class="font-headline text-headline-md text-on-surface">Histórico de assinaturas</h2>

        @if ($subscriptions->isEmpty())
            <p class="font-body text-body-md text-on-surface-variant">Nenhuma assinatura registrada até o momento.</p>
        @else
            <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-subtle">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Período</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Plano</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Referência</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($subscriptions as $sub)
                            <tr wire:key="sub-history-{{ $sub->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $sub->starts_at->format('d/m/Y') }} — {{ $sub->ends_at->format('d/m/Y') }}
                                </td>
                                <td class="px-gutter-md py-4 font-body text-body-md text-on-surface">
                                    {{ $sub->plan?->name ?? 'Plano removido' }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface-variant">
                                    {{ $sub->gateway_reference ?? '-' }}
                                </td>
                                <td class="px-gutter-md py-4">
                                    @php
                                        $badgeClasses = match ($sub->status) {
                                            \App\Enums\SubscriptionStatus::Active => 'bg-success-container text-on-success-container border-success',
                                            \App\Enums\SubscriptionStatus::Canceled => 'bg-warning-container text-on-warning-container border-warning',
                                            \App\Enums\SubscriptionStatus::Expired => 'bg-error-container text-on-error-container border-error',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-gutter-sm py-1 {{ $badgeClasses }} border rounded-none font-mono text-label-sm uppercase">
                                        {{ $sub->status->label() }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
