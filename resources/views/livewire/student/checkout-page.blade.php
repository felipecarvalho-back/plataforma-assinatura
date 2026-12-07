<div class="mx-auto flex max-w-5xl flex-col gap-8 px-4 py-12 sm:px-6 lg:px-8">
    <a href="{{ route('plans.index') }}" class="text-sm font-medium text-muted hover:text-ink">
        &larr; Voltar para planos
    </a>

    <div class="grid gap-12 lg:grid-cols-12">
        {{-- Payment Form --}}
        <div class="flex flex-col gap-6 lg:col-span-7">
            <div class="flex flex-col gap-2">
                <p class="eyebrow">Checkout</p>
                <h1 class="page-title">Finalizar assinatura</h1>
            </div>

            <div class="rounded-md border border-coral/30 bg-coral-soft p-4 text-sm text-coral-dark">
                <strong class="block font-semibold">Ambiente de Pagamento Simulado</strong>
                Esta base está pronta para conectar Asaas, Mercado Pago ou Stripe via contrato <code>SubscriptionGateway</code>. Nenhuma cobrança real será feita.
            </div>

            <form wire:submit="subscribe" class="flex flex-col gap-5">
                <div>
                    <p class="label mb-3">Forma de pagamento (simulada)</p>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border p-3 text-sm transition {{ $paymentMethod === 'pix' ? 'border-ink bg-cream font-semibold text-ink' : 'border-line text-muted hover:border-ink' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="pix" class="accent-coral">
                            <span>PIX</span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border p-3 text-sm transition {{ $paymentMethod === 'credit_card' ? 'border-ink bg-cream font-semibold text-ink' : 'border-line text-muted hover:border-ink' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="credit_card" class="accent-coral">
                            <span>Cartão</span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border p-3 text-sm transition {{ $paymentMethod === 'boleto' ? 'border-ink bg-cream font-semibold text-ink' : 'border-line text-muted hover:border-ink' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="boleto" class="accent-coral">
                            <span>Boleto</span>
                        </label>
                    </div>
                    @error('paymentMethod')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                @if ($paymentMethod === 'credit_card')
                    <div>
                        <label for="cardHolder" class="label">Nome impresso no cartão</label>
                        <input id="cardHolder"
                               type="text"
                               wire:model="cardHolder"
                               placeholder="NOME DO TITULAR"
                               class="field">
                        @error('cardHolder')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <button type="submit" class="btn-primary w-full py-3">
                    <span wire:loading.remove wire:target="subscribe">Confirmar assinatura ({{ $plan->formattedPrice() }})</span>
                    <span wire:loading wire:target="subscribe">Processando ativação...</span>
                </button>
            </form>
        </div>

        {{-- Order Summary --}}
        <aside class="card flex h-fit flex-col gap-5 p-6 lg:col-span-5">
            <div class="flex flex-col gap-1">
                <span class="eyebrow">Resumo do plano</span>
                <h2 class="font-serif text-2xl font-semibold">{{ $plan->name }}</h2>
                @if ($plan->description)
                    <p class="text-sm text-muted">{{ $plan->description }}</p>
                @endif
            </div>

            <div class="flex items-baseline justify-between border-y border-line py-4">
                <span class="text-sm text-muted">Cobrança {{ $plan->billing_cycle->label() }}</span>
                <span class="font-serif text-3xl font-semibold">{{ $plan->formattedPrice() }}</span>
            </div>

            <ul class="flex flex-col divide-y divide-line text-sm">
                @foreach ($plan->features ?? [] as $index => $feature)
                    <li wire:key="checkout-feat-{{ $index }}" class="py-2.5 first:pt-0 last:pb-0">
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</div>
