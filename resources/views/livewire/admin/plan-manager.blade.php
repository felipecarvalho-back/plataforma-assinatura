<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin/planos · PlanManager</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Planos de Assinatura</h1>
        </div>
        @if ($editingId)
            <button type="button"
                    wire:click="cancelEdit"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                <span>+ Novo plano</span>
            </button>
        @endif
    </header>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Plan Form --}}
        <section class="lg:col-span-5 bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                {{ $editingId ? 'Editar plano' : 'Novo plano' }}
            </h2>

            <form wire:submit="save" class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nome do plano</span>
                    <input type="text"
                           wire:model.live="name"
                           placeholder="Ex.: Pro Anual"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Slug</span>
                    <input type="text"
                           wire:model="slug"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('slug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Valor (R$)</span>
                        <input type="text"
                               wire:model="priceReais"
                               placeholder="59,90"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md tabular-nums focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        @error('priceReais') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Ciclo</span>
                        <select wire:model="billing_cycle"
                                class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            @foreach ($billingCycles as $cycle)
                                <option wire:key="plan-cycle-{{ $cycle->value }}" value="{{ $cycle->value }}">{{ $cycle->label() }}</option>
                            @endforeach
                        </select>
                        @error('billing_cycle') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Descrição curta</span>
                    <input type="text"
                           wire:model="description"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Benefícios (um por linha)</span>
                    <textarea rows="4"
                              wire:model="featuresText"
                              class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
                    @error('featuresText') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-3 gap-gutter-sm items-end">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Ordem</span>
                        <input type="number"
                               min="0"
                               wire:model="sort_order"
                               class="w-full px-gutter-md py-2 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    </label>

                    <label class="flex items-center gap-gutter-xs pb-2 font-body text-body-sm text-on-surface cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="border-border-subtle text-primary focus:ring-primary">
                        <span>Destaque</span>
                    </label>

                    <label class="flex items-center gap-gutter-xs pb-2 font-body text-body-sm text-on-surface cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="border-border-subtle text-primary focus:ring-primary">
                        <span>Ativo</span>
                    </label>
                </div>

                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $editingId ? 'save' : 'add' }}</span>
                        <span>{{ $editingId ? 'Salvar alterações' : 'Novo plano' }}</span>
                    </button>

                    @if ($editingId)
                        <button type="button"
                                wire:click="cancelEdit"
                                class="inline-flex items-center justify-center px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </section>

        {{-- Plans Table --}}
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-subtle">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Plano</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ciclo</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Valor</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Assinantes</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Status</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($plans as $plan)
                            <tr wire:key="admin-plan-{{ $plan->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-4 font-body text-body-md text-on-surface">
                                    {{ $plan->name }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-label-sm text-on-surface-variant uppercase">
                                    {{ $plan->billing_cycle->label() }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $plan->formattedPrice() }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $plan->subscriptions_count }}
                                </td>
                                <td class="px-gutter-md py-4">
                                    <button type="button"
                                            wire:click="toggleActive({{ $plan->id }})"
                                            class="inline-flex items-center px-gutter-sm py-1 border rounded-none font-mono text-label-sm uppercase cursor-pointer {{ $plan->is_active ? 'bg-success-container text-on-success-container border-success' : 'bg-surface-container text-on-surface-variant border-border-subtle' }}">
                                        {{ $plan->is_active ? 'Ativo' : 'Inativo' }}
                                    </button>
                                </td>
                                <td class="px-gutter-md py-4">
                                    <button type="button"
                                            wire:click="edit({{ $plan->id }})"
                                            class="font-label text-label-md text-primary hover:underline cursor-pointer">
                                        Editar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
