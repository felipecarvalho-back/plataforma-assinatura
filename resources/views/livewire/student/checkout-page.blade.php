<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('plans.index') }}" class="text-xs font-medium text-zinc-400 hover:text-white transition">
            &larr; Voltar para planos
        </a>
    </div>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Payment Form --}}
        <div class="lg:col-span-7 rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8">
            <div class="mb-6 rounded-xl border border-indigo-500/30 bg-indigo-500/10 p-3.5 text-xs text-indigo-200">
                <strong class="block font-semibold text-indigo-300">Ambiente de Pagamento Simulado</strong>
                Esta base está pronta para conectar Asaas, Mercado Pago ou Stripe via contrato <code>SubscriptionGateway</code>. Nenhuma cobrança real será feita.
            </div>

            <h1 class="text-2xl font-bold text-white mb-6">Finalizar assinatura</h1>

            <form wire:submit="subscribe" class="space-y-5">
                <div>
                    <p class="text-xs font-medium text-zinc-300 mb-3">Forma de pagamento (simulada)</p>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <label class="flex items-center gap-2 rounded-xl border p-3 text-sm cursor-pointer transition {{ $paymentMethod === 'pix' ? 'border-indigo-500 bg-indigo-500/10 text-white' : 'border-zinc-800 bg-zinc-950 text-zinc-400' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="pix" class="text-indigo-600 focus:ring-indigo-500">
                            <span>PIX</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border p-3 text-sm cursor-pointer transition {{ $paymentMethod === 'credit_card' ? 'border-indigo-500 bg-indigo-500/10 text-white' : 'border-zinc-800 bg-zinc-950 text-zinc-400' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="credit_card" class="text-indigo-600 focus:ring-indigo-500">
                            <span>Cartão</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border p-3 text-sm cursor-pointer transition {{ $paymentMethod === 'boleto' ? 'border-indigo-500 bg-indigo-500/10 text-white' : 'border-zinc-800 bg-zinc-950 text-zinc-400' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="boleto" class="text-indigo-600 focus:ring-indigo-500">
                            <span>Boleto</span>
                        </label>
                    </div>
                    @error('paymentMethod')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                @if ($paymentMethod === 'credit_card')
                    <div>
                        <label for="cardHolder" class="block text-xs font-medium text-zinc-300 mb-1.5">Nome impresso no cartão</label>
                        <input id="cardHolder"
                               type="text"
                               wire:model="cardHolder"
                               placeholder="NOME DO TITULAR"
                               class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
                        @error('cardHolder')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition cursor-pointer">
                    <span wire:loading.remove wire:target="subscribe">Confirmar assinatura ({{ $plan->formattedPrice() }})</span>
                    <span wire:loading wire:target="subscribe">Processando ativação...</span>
                </button>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-5 rounded-2xl border border-zinc-800 bg-zinc-900/50 p-6 space-y-5 h-fit">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Resumo do plano</span>
                <h2 class="mt-1 text-xl font-bold text-white">{{ $plan->name }}</h2>
                @if ($plan->description)
                    <p class="mt-1 text-xs text-zinc-400">{{ $plan->description }}</p>
                @endif
            </div>

            <div class="border-y border-zinc-800 py-4 flex items-baseline justify-between">
                <span class="text-sm text-zinc-400">Cobrança {{ $plan->billing_cycle->label() }}</span>
                <span class="text-2xl font-bold text-white">{{ $plan->formattedPrice() }}</span>
            </div>

            <ul class="space-y-2.5 text-xs text-zinc-300">
                @foreach ($plan->features ?? [] as $index => $feature)
                    <li wire:key="checkout-feat-{{ $index }}" class="flex items-start gap-2">
                        <span class="text-emerald-400 font-bold">&#10003;</span>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
