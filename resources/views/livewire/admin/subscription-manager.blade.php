<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin/assinaturas · SubscriptionManager</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Gestão de Assinaturas</h1>
        </div>
        <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
            {{ $subscriptions->total() }} registros
        </span>
    </header>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filters --}}
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md bg-surface-container-low border border-border-subtle p-gutter-md">
        <label class="sm:col-span-8 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Buscar por aluno ou referência</span>
            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Nome, e-mail ou código sim_..."
                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </label>

        <label class="sm:col-span-4 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Status</span>
            <select wire:model.live="status"
                    class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                <option value="">Todos os status</option>
                @foreach ($statuses as $itemStatus)
                    <option wire:key="sub-status-{{ $itemStatus->value }}" value="{{ $itemStatus->value }}">
                        {{ $itemStatus->label() }}
                    </option>
                @endforeach
            </select>
        </label>
    </div>

    {{-- Subscriptions Table --}}
    <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-border-subtle">
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Aluno</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Plano</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Vigência</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Status</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle">
                @forelse ($subscriptions as $sub)
                    <tr wire:key="admin-sub-row-{{ $sub->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                        <td class="px-gutter-md py-4">
                            <div class="flex flex-col">
                                <span class="font-body text-body-md text-on-surface">{{ $sub->user?->name }}</span>
                                <span class="font-mono text-label-sm text-on-surface-variant">{{ $sub->gateway_reference ?? $sub->gateway }}</span>
                            </div>
                        </td>
                        <td class="px-gutter-md py-4 font-body text-body-md text-on-surface">
                            {{ $sub->plan?->name }}
                        </td>
                        <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface-variant tabular-nums">
                            {{ $sub->starts_at->format('d/m/Y') }} — {{ $sub->ends_at->format('d/m/Y') }}
                        </td>
                        <td class="px-gutter-md py-4">
                            @php
                                $statusBadge = match ($sub->status) {
                                    \App\Enums\SubscriptionStatus::Active => 'bg-success-container text-on-success-container border-success',
                                    \App\Enums\SubscriptionStatus::Canceled => 'bg-warning-container text-on-warning-container border-warning',
                                    \App\Enums\SubscriptionStatus::Expired => 'bg-error-container text-on-error-container border-error',
                                };
                            @endphp
                            <span class="inline-flex items-center px-gutter-sm py-1 {{ $statusBadge }} border rounded-none font-mono text-label-sm uppercase">
                                {{ $sub->status->label() }}
                            </span>
                        </td>
                        <td class="px-gutter-md py-4 whitespace-nowrap">
                            <div class="flex items-center gap-gutter-md">
                                @if ($sub->status === \App\Enums\SubscriptionStatus::Active)
                                    <button type="button"
                                            wire:click="cancelRenewal({{ $sub->id }})"
                                            class="font-label text-label-md text-on-surface-variant hover:text-primary cursor-pointer">
                                        Cancelar renovação
                                    </button>
                                @endif
                                @if ($sub->status !== \App\Enums\SubscriptionStatus::Expired)
                                    <button type="button"
                                            wire:click="revokeNow({{ $sub->id }})"
                                            wire:confirm="Encerrar e revogar o acesso desta assinatura imediatamente?"
                                            class="font-label text-label-md text-error hover:underline cursor-pointer">
                                        Revogar agora
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-gutter-md py-6 text-center font-body text-body-md text-on-surface-variant">
                            Nenhuma assinatura encontrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $subscriptions->links() }}
    </div>
</div>
