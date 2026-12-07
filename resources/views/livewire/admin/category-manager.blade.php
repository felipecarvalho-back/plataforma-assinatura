<div class="flex flex-col gap-8">
    <div>
        <p class="eyebrow">Catálogo</p>
        <h2 class="page-title mt-2">Trilhas &amp; Categorias</h2>
        <p class="mt-2 text-sm text-muted">Organize os cursos em trilhas de especialização.</p>
    </div>

    @if (session()->has('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="card h-fit p-6 lg:col-span-5">
            <h3 class="mb-4 text-xl font-semibold text-ink">
                {{ $editingId ? 'Editar trilha' : 'Nova trilha' }}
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

                <div>
                    <label class="label">Descrição</label>
                    <textarea rows="3" wire:model="description" class="field"></textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Cor destaque</label>
                        <select wire:model="color" class="field">
                            <option value="indigo">Indigo</option>
                            <option value="violet">Violeta</option>
                            <option value="emerald">Esmeralda</option>
                            <option value="cyan">Ciano</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Ordem</label>
                        <input type="number" wire:model="sort_order" min="0" class="field">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="btn-dark">
                        {{ $editingId ? 'Salvar alterações' : 'Criar trilha' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="btn-outline">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-wrap h-fit lg:col-span-7">
            <table class="w-full text-left text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3.5">Trilha</th>
                        <th class="px-4 py-3.5">Cursos</th>
                        <th class="px-4 py-3.5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="table-body text-ink">
                    @foreach ($categories as $category)
                        <tr wire:key="admin-cat-{{ $category->id }}">
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-ink">{{ $category->name }}</p>
                                <p class="text-xs text-muted">{{ $category->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-muted">{{ $category->courses_count }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" wire:click="edit({{ $category->id }})" class="cursor-pointer text-xs font-semibold text-coral hover:text-coral-dark hover:underline">
                                        Editar
                                    </button>
                                    <button type="button"
                                            wire:click="delete({{ $category->id }})"
                                            wire:confirm="Excluir esta trilha?"
                                            class="cursor-pointer text-xs font-semibold text-danger hover:underline">
                                        Excluir
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
