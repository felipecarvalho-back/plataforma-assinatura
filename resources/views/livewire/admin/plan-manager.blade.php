<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-bold text-white">Planos de Assinatura</h2>
        <p class="mt-1 text-sm text-zinc-400">Crie e edite os planos exibidos na landing page e na página de preços.</p>
    </div>

    @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Form --}}
        <div class="lg:col-span-5 rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 h-fit">
            <h3 class="text-base font-semibold text-white mb-4">
                {{ $editingId ? 'Editar plano' : 'Novo plano' }}
            </h3>

            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Nome</label>
                    <input type="text" wire:model.live="name" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Slug</label>
                    <input type="text" wire:model="slug" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('slug') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Preço (R$)</label>
                        <input type="text" wire:model="priceReais" placeholder="59,90" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                        @error('priceReais') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Ciclo</label>
                        <select wire:model="billing_cycle" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            @foreach ($billingCycles as $cycle)
                                <option wire:key="plan-cycle-{{ $cycle->value }}" value="{{ $cycle->value }}">{{ $cycle->label() }}</option>
                            @endforeach
                        </select>
                        @error('billing_cycle') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Descrição</label>
                    <input type="text" wire:model="description" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @error('description') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Benefícios (um por linha)</label>
                    <textarea rows="4" wire:model="featuresText" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none"></textarea>
                    @error('featuresText') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-3 gap-3 items-center pt-1">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Ordem</label>
                        <input type="number" wire:model="sort_order" min="0" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3 py-1.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-zinc-300 pt-4 cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600">
                        Destaque
                    </label>
                    <label class="flex items-center gap-2 text-xs text-zinc-300 pt-4 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600">
                        Ativo
                    </label>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                        {{ $editingId ? 'Salvar alterações' : 'Criar plano' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 h-fit">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-900 text-xs uppercase text-zinc-400">
                    <tr>
                        <th class="px-4 py-3.5">Plano</th>
                        <th class="px-4 py-3.5">Valor</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80 text-zinc-300">
                    @foreach ($plans as $plan)
                        <tr wire:key="admin-plan-{{ $plan->id }}">
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-white">{{ $plan->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $plan->billing_cycle->label() }} &middot; {{ $plan->subscriptions_count }} assinaturas</p>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-white">{{ $plan->formattedPrice() }}</td>
                            <td class="px-4 py-3.5">
                                <button type="button" wire:click="toggleActive({{ $plan->id }})"
                                        class="rounded-full px-2.5 py-0.5 text-xs font-medium cursor-pointer {{ $plan->is_active ? 'bg-emerald-500/15 text-emerald-300' : 'bg-zinc-800 text-zinc-400' }}">
                                    {{ $plan->is_active ? 'Ativo' : 'Inativo' }}
                                </button>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <button type="button" wire:click="edit({{ $plan->id }})" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 cursor-pointer">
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
