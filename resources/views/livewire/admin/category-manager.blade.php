<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin/categorias · CategoryManager</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Trilhas e Categorias</h1>
        </div>
        @if ($editingId)
            <button type="button"
                    wire:click="cancelEdit"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                <span>+ Nova trilha</span>
            </button>
        @endif
    </header>

    {{-- Protection Notice --}}
    <div class="bg-surface-container-low border border-border-subtle p-gutter-md flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-primary text-title-lg shrink-0" aria-hidden="true">shield</span>
        <p class="font-body text-body-sm text-on-surface-variant">
            Trilhas com cursos vinculados ficam protegidas contra exclusão até que seus cursos sejam movidos.
        </p>
    </div>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div role="alert" class="px-gutter-md py-3 bg-error-container text-on-error-container border border-error rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Category Form --}}
        <section class="lg:col-span-5 bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                {{ $editingId ? 'Editar trilha' : 'Nova trilha' }}
            </h2>

            <form wire:submit="save" class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nome</span>
                    <input type="text"
                           wire:model.live="name"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Slug</span>
                    <input type="text"
                           wire:model="slug"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('slug') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Descrição</span>
                    <textarea rows="3"
                              wire:model="description"
                              class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"></textarea>
                    @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Identificador de cor</span>
                        <select wire:model="color"
                                class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            <option value="indigo">Primária</option>
                            <option value="violet">Secundária</option>
                            <option value="emerald">Verde</option>
                            <option value="cyan">Azul</option>
                        </select>
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-on-surface">Ordem</span>
                        <input type="number"
                               min="0"
                               wire:model="sort_order"
                               class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    </label>
                </div>

                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $editingId ? 'save' : 'add' }}</span>
                        <span>{{ $editingId ? 'Salvar alterações' : 'Nova trilha' }}</span>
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

        {{-- Categories Table --}}
        <section class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-border-subtle">
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Trilha</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Slug</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Cursos</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Exclusão</th>
                            <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($categories as $category)
                            <tr wire:key="admin-cat-{{ $category->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-md py-4 font-body text-body-md text-on-surface">
                                    {{ $category->name }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface-variant">
                                    {{ $category->slug }}
                                </td>
                                <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $category->courses_count }}
                                </td>
                                <td class="px-gutter-md py-4">
                                    @if ($category->courses_count > 0)
                                        <span class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-on-surface-variant border border-border-subtle font-mono text-label-sm uppercase">
                                            Protegida
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                                            Livre
                                        </span>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-4">
                                    <div class="flex items-center gap-gutter-md">
                                        <button type="button"
                                                wire:click="edit({{ $category->id }})"
                                                class="font-label text-label-md text-primary hover:underline cursor-pointer">
                                            Editar
                                        </button>
                                        <button type="button"
                                                wire:click="delete({{ $category->id }})"
                                                wire:confirm="Excluir esta trilha?"
                                                class="font-label text-label-md text-error hover:underline cursor-pointer">
                                            Excluir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
