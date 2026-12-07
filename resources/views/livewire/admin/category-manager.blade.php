<div class="space-y-8">
    <div>
        <h2 class="text-2xl font-bold text-white">Trilhas &amp; Categorias</h2>
        <p class="mt-1 text-sm text-zinc-400">Organize os cursos em trilhas de especialização.</p>
    </div>

    @if (session()->has('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 h-fit">
            <h3 class="text-base font-semibold text-white mb-4">
                {{ $editingId ? 'Editar trilha' : 'Nova trilha' }}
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

                <div>
                    <label class="block text-xs font-medium text-zinc-300 mb-1">Descrição</label>
                    <textarea rows="3" wire:model="description" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none"></textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Cor destaque</label>
                        <select wire:model="color" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            <option value="indigo">Indigo</option>
                            <option value="violet">Violeta</option>
                            <option value="emerald">Esmeralda</option>
                            <option value="cyan">Ciano</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-300 mb-1">Ordem</label>
                        <input type="number" wire:model="sort_order" min="0" class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                        {{ $editingId ? 'Salvar alterações' : 'Criar trilha' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="lg:col-span-7 overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/60 h-fit">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-900 text-xs uppercase text-zinc-400">
                    <tr>
                        <th class="px-4 py-3.5">Trilha</th>
                        <th class="px-4 py-3.5">Cursos</th>
                        <th class="px-4 py-3.5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80 text-zinc-300">
                    @foreach ($categories as $category)
                        <tr wire:key="admin-cat-{{ $category->id }}">
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-white">{{ $category->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $category->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-zinc-400">{{ $category->courses_count }}</td>
                            <td class="px-4 py-3.5 text-right space-x-3">
                                <button type="button" wire:click="edit({{ $category->id }})" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 cursor-pointer">
                                    Editar
                                </button>
                                <button type="button"
                                        wire:click="delete({{ $category->id }})"
                                        wire:confirm="Excluir esta trilha?"
                                        class="text-xs font-semibold text-rose-400 hover:text-rose-300 cursor-pointer">
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
