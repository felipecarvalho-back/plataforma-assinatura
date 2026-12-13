<div class="flex flex-col gap-gutter-xl">
    <header class="border-b border-border-subtle pb-gutter-lg flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-label-sm text-primary uppercase">/admin/alunos · StudentManager</span>
            <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Alunos Cadastrados</h1>
        </div>
        <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
            {{ $students->total() }} {{ $students->total() === 1 ? 'aluno' : 'alunos' }}
        </span>
    </header>

    @if (session()->has('success'))
        <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Courtesy Grant Form --}}
    @if ($selectedStudentId)
        <section class="bg-surface-container-low border border-on-surface p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-headline-md text-on-surface">Conceder assinatura cortesia</h2>
                <button type="button" wire:click="cancelCourtesy" class="font-label text-label-md text-on-surface-variant hover:text-primary cursor-pointer">
                    Fechar
                </button>
            </div>

            <form wire:submit="grantCourtesy" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-end">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Plano de referência</span>
                    <select wire:model="courtesyPlanId"
                            class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md">
                        @foreach ($plans as $plan)
                            <option wire:key="crt-plan-{{ $plan->id }}" value="{{ $plan->id }}">{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Duração em dias</span>
                    <input type="number"
                           min="1"
                           max="3650"
                           wire:model="courtesyDays"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-mono text-mono-md">
                </label>

                <button type="submit"
                        class="inline-flex items-center justify-center px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container cursor-pointer">
                    Ativar cortesia
                </button>
            </form>
        </section>
    @endif

    {{-- Search Bar --}}
    <div class="bg-surface-container-low border border-border-subtle p-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Buscar aluno por nome ou e-mail</span>
            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Ex.: marina@devstream.test..."
                   class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
        </label>
    </div>

    {{-- Students Table --}}
    <div class="w-full overflow-x-auto bg-surface-container-lowest border border-border-subtle rounded-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-border-subtle">
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Aluno</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Assinatura</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Aulas</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Certificados</th>
                    <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-on-surface-variant uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle">
                @forelse ($students as $student)
                    @php $validSub = $student->subscriptions->first(); @endphp
                    <tr wire:key="admin-student-{{ $student->id }}" class="hover:bg-surface-container-low transition-colors duration-state-change">
                        <td class="px-gutter-md py-4">
                            <div class="flex flex-col">
                                <span class="font-body text-body-md text-on-surface">{{ $student->name }}</span>
                                <span class="font-mono text-label-sm text-on-surface-variant">{{ $student->email }}</span>
                            </div>
                        </td>
                        <td class="px-gutter-md py-4">
                            @if ($validSub)
                                <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                                    {{ $validSub->plan?->name }} (até {{ $validSub->ends_at->format('d/m/Y') }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-on-surface-variant border border-border-subtle font-mono text-label-sm uppercase">
                                    Sem plano ativo
                                </span>
                            @endif
                        </td>
                        <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                            {{ $student->completed_lessons_count }}
                        </td>
                        <td class="px-gutter-md py-4 font-mono text-mono-md text-on-surface tabular-nums">
                            {{ $student->certificates_count }}
                        </td>
                        <td class="px-gutter-md py-4">
                            <button type="button"
                                    wire:click="selectForCourtesy({{ $student->id }})"
                                    class="font-label text-label-md text-primary hover:underline cursor-pointer">
                                Conceder cortesia
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-gutter-md py-6 text-center font-body text-body-md text-on-surface-variant">
                            Nenhum aluno encontrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $students->links() }}
    </div>
</div>
