<div class="flex flex-col gap-8">
    <div>
        <p class="eyebrow">Catálogo</p>
        <h2 class="page-title mt-2">Planos de Assinatura</h2>
        <p class="mt-2 text-sm text-muted">Crie e edite os planos exibidos na landing page e na página de preços.</p>
    </div>

    @if (session()->has('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Form --}}
        <div class="card h-fit p-6 lg:col-span-5">
            <h3 class="mb-4 text-xl font-semibold text-ink">
                {{ $editingId ? 'Editar plano' : 'Novo plano' }}
            </h3>

            <form wire:submit="save" class="flex flex-col gap-4">
                <div>
                    <label class="label">Nome</label>
                    <input type="text" wire:model.live="name" class="field">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Slug</label>
                    <input type="text" wire:model="slug" class="field">
                    @error('slug') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Preço (R$)</label>
                        <input type="text" wire:model="priceReais" placeholder="59,90" class="field">
                        @error('priceReais') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Ciclo</label>
                        <select wire:model="billing_cycle" class="field">
                            @foreach ($billingCycles as $cycle)
                                <option wire:key="plan-cycle-{{ $cycle->value }}" value="{{ $cycle->value }}">{{ $cycle->label() }}</option>
                            @endforeach
                        </select>
                        @error('billing_cycle') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="label">Descrição</label>
                    <input type="text" wire:model="description" class="field">
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Benefícios (um por linha)</label>
                    <textarea rows="4" wire:model="featuresText" class="field"></textarea>
                    @error('featuresText') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-3 items-end gap-3">
                    <div>
                        <label class="label">Ordem</label>
                        <input type="number" wire:model="sort_order" min="0" class="field">
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 pb-2.5 text-xs text-ink">
                        <input type="checkbox" wire:model="is_featured" class="rounded-sm border-line accent-coral">
                        Destaque
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 pb-2.5 text-xs text-ink">
                        <input type="checkbox" wire:model="is_active" class="rounded-sm border-line accent-coral">
                        Ativo
                    </label>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="btn-dark">
                        {{ $editingId ? 'Salvar alterações' : 'Criar plano' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="btn-outline">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-wrap h-fit lg:col-span-7">
            <table class="w-full text-left text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3.5">Plano</th>
                        <th class="px-4 py-3.5">Valor</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="table-body text-ink">
                    @foreach ($plans as $plan)
                        <tr wire:key="admin-plan-{{ $plan->id }}">
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-ink">{{ $plan->name }}</p>
                                <p class="text-xs text-muted">{{ $plan->billing_cycle->label() }} &middot; {{ $plan->subscriptions_count }} assinaturas</p>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-ink">{{ $plan->formattedPrice() }}</td>
                            <td class="px-4 py-3.5">
                                <button type="button" wire:click="toggleActive({{ $plan->id }})"
                                        class="cursor-pointer {{ $plan->is_active ? 'badge-free' : 'badge' }}">
                                    {{ $plan->is_active ? 'Ativo' : 'Inativo' }}
                                </button>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <button type="button" wire:click="edit({{ $plan->id }})" class="cursor-pointer text-xs font-semibold text-coral hover:text-coral-dark hover:underline">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
