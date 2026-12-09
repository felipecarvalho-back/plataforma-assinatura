<div class="max-w-5xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-lg">
    <div class="flex items-center justify-between gap-gutter-md border-b border-border-subtle pb-gutter-md">
        <a href="{{ route('plans.index') }}"
           class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
            <span>Voltar aos planos</span>
        </a>
        <span class="font-mono text-label-sm text-on-surface-variant uppercase">Checkout Seguro</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Left Column: Payment & Subscriber Form --}}
        <section class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-md">
                <span class="font-mono text-label-sm text-primary uppercase">/assinatura/checkout/{{ $plan->slug }}</span>
                <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Finalizar assinatura</h1>
            </div>

            {{-- Gateway Notice --}}
            <div class="bg-surface-container-low border border-border-subtle p-gutter-md flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-primary text-title-lg mt-0.5 shrink-0" aria-hidden="true">verified_user</span>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Ambiente de Pagamento Simulado · SimulatedSubscriptionGateway</span>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Ambiente desacoplado via contrato SubscriptionGateway, pronto para Asaas, Mercado Pago ou Stripe. Nenhuma cobrança real será efetuada.
                    </p>
                </div>
            </div>

            {{-- Form --}}
            <form wire:submit="subscribe"
                  class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Método de pagamento</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
                        <label class="flex items-center gap-gutter-sm px-gutter-md py-3 border cursor-pointer transition-colors duration-state-change {{ $paymentMethod === 'pix' ? 'border-primary bg-surface-container-low text-on-surface' : 'border-border-subtle bg-surface-container-lowest text-on-surface-variant' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="pix" class="text-primary focus:ring-primary">
                            <span class="font-label text-label-lg">PIX</span>
                        </label>
                        <label class="flex items-center gap-gutter-sm px-gutter-md py-3 border cursor-pointer transition-colors duration-state-change {{ $paymentMethod === 'credit_card' ? 'border-primary bg-surface-container-low text-on-surface' : 'border-border-subtle bg-surface-container-lowest text-on-surface-variant' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="credit_card" class="text-primary focus:ring-primary">
                            <span class="font-label text-label-lg">Cartão</span>
                        </label>
                        <label class="flex items-center gap-gutter-sm px-gutter-md py-3 border cursor-pointer transition-colors duration-state-change {{ $paymentMethod === 'boleto' ? 'border-primary bg-surface-container-low text-on-surface' : 'border-border-subtle bg-surface-container-lowest text-on-surface-variant' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="boleto" class="text-primary focus:ring-primary">
                            <span class="font-label text-label-lg">Boleto</span>
                        </label>
                    </div>
                    @error('paymentMethod')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </div>

                @if ($paymentMethod === 'credit_card')
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Nome completo no cartão</span>
                        <input id="cardHolder"
                               type="text"
                               wire:model="cardHolder"
                               placeholder="NOME DO TITULAR"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @error('cardHolder')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                @endif

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                    <span wire:loading.remove wire:target="subscribe">
                        Confirmar assinatura · {{ $plan->formattedPrice() }}{{ $plan->billing_cycle->shortSuffix() }}
                    </span>
                    <span wire:loading wire:target="subscribe">Processando ativação...</span>
                </button>
            </form>
        </section>

        {{-- Right Column: Order Summary --}}
        <aside class="lg:col-span-5 bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-lg flex flex-col gap-gutter-lg">
            <header class="border-b border-border-subtle pb-gutter-md flex items-baseline justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-md text-on-surface">Resumo do plano</h2>
                <span class="font-mono text-label-sm text-primary uppercase">{{ $plan->name }}</span>
            </header>

            <div class="flex flex-col gap-gutter-sm font-body text-body-md">
                <div class="flex items-center justify-between">
                    <span class="text-on-surface-variant">Ciclo de cobrança</span>
                    <span class="font-mono text-mono-md text-on-surface">{{ $plan->billing_cycle->label() }}</span>
                </div>
                <div class="flex items-center justify-between pt-gutter-md border-t border-border-subtle">
                    <span class="font-label text-label-lg text-on-surface">Total hoje</span>
                    <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $plan->formattedPrice() }}</span>
                </div>
            </div>

            <ul class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-border-subtle font-body text-body-sm text-on-surface-variant">
                @foreach ($plan->features ?? [] as $index => $feature)
                    <li wire:key="checkout-feat-{{ $index }}" class="flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check</span>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</div>
