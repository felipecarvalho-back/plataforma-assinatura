<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Assinatura DevStream</p>
        <h1 class="mt-2 text-3xl font-bold text-white sm:text-4xl">Planos para cada momento da sua jornada</h1>
        <p class="mt-3 text-sm text-zinc-400 sm:text-base">
            Desbloqueie todos os cursos, trilhas de especialização e acompanhamento de progresso.
        </p>
    </div>

    @if ($activeSubscription)
        <div class="mx-auto mb-10 max-w-3xl rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-emerald-300">
                    Você já possui uma assinatura {{ $activeSubscription->status->label() }} ({{ $activeSubscription->plan?->name }})
                </p>
                <p class="text-xs text-emerald-200/80">
                    Válida até {{ $activeSubscription->ends_at->format('d/m/Y') }}. Ao assinar outro plano, o plano atual será substituído.
                </p>
            </div>
            <a href="{{ route('student.subscription') }}"
               class="rounded-xl border border-emerald-500/40 px-4 py-2 text-xs font-semibold text-emerald-200 hover:bg-emerald-500/20 transition shrink-0">
                Gerenciar assinatura
            </a>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        @foreach ($plans as $plan)
            <div wire:key="pricing-plan-{{ $plan->id }}"
                 class="relative flex flex-col rounded-2xl border p-6 sm:p-8 {{ $plan->is_featured ? 'border-indigo-500 bg-gradient-to-b from-indigo-950/40 to-zinc-900 shadow-xl shadow-indigo-500/10' : 'border-zinc-800 bg-zinc-900/60' }}">
                @if ($plan->is_featured)
                    <span class="absolute -top-3 right-6 rounded-full bg-indigo-600 px-3 py-0.5 text-xs font-semibold text-white">
                        Melhor custo-benefício
                    </span>
                @endif

                <div class="mb-5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">
                        {{ $plan->billing_cycle->label() }}
                    </span>
                    <h2 class="mt-1 text-2xl font-bold text-white">{{ $plan->name }}</h2>
                    @if ($plan->description)
                        <p class="mt-2 text-sm text-zinc-400">{{ $plan->description }}</p>
                    @endif
                </div>

                <div class="mb-6 flex items-baseline gap-1">
                    <span class="text-4xl font-bold text-white">{{ $plan->formattedPrice() }}</span>
                    <span class="text-sm text-zinc-400">{{ $plan->billing_cycle->shortSuffix() }}</span>
                </div>

                <ul class="mb-8 space-y-3 text-sm text-zinc-300 grow">
                    @foreach ($plan->features ?? [] as $index => $feature)
                        <li wire:key="pricing-plan-{{ $plan->id }}-feat-{{ $index }}" class="flex items-start gap-2.5">
                            <span class="mt-0.5 text-emerald-400 font-bold">&#10003;</span>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                @auth
                    <a href="{{ route('subscriptions.checkout', $plan) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/25' : 'border border-zinc-700 bg-zinc-800 text-white hover:bg-zinc-700' }}">
                        Assinar {{ $plan->name }}
                    </a>
                @else
                    <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/25' : 'border border-zinc-700 bg-zinc-800 text-white hover:bg-zinc-700' }}">
                        Criar conta e assinar
                    </a>
                @endauth
            </div>
        @endforeach
    </div>
</div>
