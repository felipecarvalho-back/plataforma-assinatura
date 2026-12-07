<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-12 flex max-w-3xl flex-col gap-4">
        <p class="eyebrow">Assinatura DevStream</p>
        <h1 class="font-serif text-5xl font-semibold leading-[1.05] tracking-tight text-ink sm:text-6xl">Planos para cada momento da sua jornada</h1>
        <p class="text-lg text-muted">
            Desbloqueie todos os cursos, trilhas de especialização e acompanhamento de progresso.
        </p>
    </div>

    @if ($activeSubscription)
        <div class="mb-10 flex max-w-3xl flex-col gap-4 rounded-md border border-forest/30 bg-forest-soft p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <p class="text-sm font-semibold text-forest">
                    Você já possui uma assinatura {{ $activeSubscription->status->label() }} ({{ $activeSubscription->plan?->name }})
                </p>
                <p class="text-xs text-forest/80">
                    Válida até {{ $activeSubscription->ends_at->format('d/m/Y') }}. Ao assinar outro plano, o plano atual será substituído.
                </p>
            </div>
            <a href="{{ route('student.subscription') }}" class="btn-outline btn-sm shrink-0">
                Gerenciar assinatura
            </a>
        </div>
    @endif

    <div class="grid items-stretch gap-6 lg:grid-cols-3">
        @foreach ($plans as $plan)
            <div wire:key="pricing-plan-{{ $plan->id }}"
                 class="flex flex-col rounded-md border p-6 sm:p-8 {{ $plan->is_featured ? 'border-ink bg-ink text-paper' : 'border-line bg-cream text-ink' }}">
                @if ($plan->is_featured)
                    <span class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-coral">Melhor custo-benefício</span>
                @endif

                <div class="mb-5 flex flex-col gap-2">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] {{ $plan->is_featured ? 'text-paper/60' : 'text-muted' }}">
                        {{ $plan->billing_cycle->label() }}
                    </span>
                    <h2 class="font-serif text-3xl font-semibold">{{ $plan->name }}</h2>
                    @if ($plan->description)
                        <p class="text-sm {{ $plan->is_featured ? 'text-paper/70' : 'text-muted' }}">{{ $plan->description }}</p>
                    @endif
                </div>

                <div class="mb-6 flex items-baseline gap-1 border-b pb-6 {{ $plan->is_featured ? 'border-paper/20' : 'border-line' }}">
                    <span class="font-serif text-5xl font-semibold">{{ $plan->formattedPrice() }}</span>
                    <span class="text-sm {{ $plan->is_featured ? 'text-paper/70' : 'text-muted' }}">{{ $plan->billing_cycle->shortSuffix() }}</span>
                </div>

                <ul class="mb-8 grow divide-y text-sm {{ $plan->is_featured ? 'divide-paper/15' : 'divide-line' }}">
                    @foreach ($plan->features ?? [] as $index => $feature)
                        <li wire:key="pricing-plan-{{ $plan->id }}-feat-{{ $index }}" class="py-2.5">{{ $feature }}</li>
                    @endforeach
                </ul>

                @auth
                    <a href="{{ route('subscriptions.checkout', $plan) }}"
                       class="{{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} w-full py-3">
                        Assinar {{ $plan->name }}
                    </a>
                @else
                    <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                       class="{{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} w-full py-3">
                        Criar conta e assinar
                    </a>
                @endauth
            </div>
        @endforeach
    </div>
</div>
