<div class="max-w-7xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col gap-gutter-xs max-w-2xl">
        <span class="font-mono text-label-sm text-primary uppercase">/planos · Assinatura DevStream</span>
        <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">
            Acesso simples, sem taxas ocultas
        </h1>
        <p class="font-body text-body-lg text-on-surface-variant">
            Desbloqueie todos os cursos, trilhas de especialização e acompanhamento de progresso. Cancele a renovação quando quiser mantendo acesso até o fim do período vigente.
        </p>
    </header>

    @if ($activeSubscription)
        <div class="bg-surface-container-low border border-border-subtle p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-gutter-sm py-0.5 bg-success-container text-on-success-container border border-success rounded-none font-mono text-label-sm uppercase">
                        {{ $activeSubscription->status->label() }}
                    </span>
                    <span class="font-label text-label-lg text-on-surface">
                        Assinatura atual: {{ $activeSubscription->plan?->name }}
                    </span>
                </div>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Válida até {{ $activeSubscription->ends_at->format('d/m/Y') }}. Ao assinar outro plano, o plano atual será substituído.
                </p>
            </div>
            <a href="{{ route('student.subscription') }}"
               class="inline-flex items-center justify-center px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change shrink-0">
                Gerenciar assinatura
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
        @foreach ($plans as $plan)
            <article wire:key="pricing-plan-{{ $plan->id }}"
                     class="bg-surface-container-lowest {{ $plan->is_featured ? 'border-2 border-primary' : 'border border-border-subtle' }} rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-lg h-full">
                <div class="flex flex-col gap-gutter-md">
                    <header class="border-b border-border-subtle pb-gutter-md flex items-baseline justify-between gap-gutter-sm">
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $plan->name }}</h2>
                        @if ($plan->is_featured)
                            <span class="font-mono text-label-sm text-primary uppercase">RECOMENDADO</span>
                        @else
                            <span class="font-mono text-label-sm text-on-surface-variant uppercase">{{ $plan->billing_cycle->label() }}</span>
                        @endif
                    </header>

                    <div>
                        <p class="font-headline text-display-md text-on-surface tabular-nums">
                            {{ $plan->formattedPrice() }}<span class="font-body text-body-md text-on-surface-variant">{{ $plan->billing_cycle->shortSuffix() }}</span>
                        </p>
                        @if ($plan->description)
                            <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-on-surface-variant">
                        @foreach ($plan->features ?? [] as $index => $feature)
                            <li wire:key="pricing-plan-{{ $plan->id }}-feat-{{ $index }}" class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check</span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <footer>
                    @auth
                        <a href="{{ route('subscriptions.checkout', $plan) }}"
                           class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-none font-label text-label-lg transition-colors duration-state-change {{ $plan->is_featured ? 'bg-primary text-on-primary border border-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-on-surface hover:bg-surface-container-low' }}">
                            Assinar {{ $plan->name }}
                        </a>
                    @else
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                           class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-none font-label text-label-lg transition-colors duration-state-change {{ $plan->is_featured ? 'bg-primary text-on-primary border border-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-on-surface hover:bg-surface-container-low' }}">
                            Criar conta e assinar
                        </a>
                    @endauth
                </footer>
            </article>
        @endforeach
    </div>
</div>
