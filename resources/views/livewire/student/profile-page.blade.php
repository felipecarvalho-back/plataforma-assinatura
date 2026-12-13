<div class="max-w-5xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    <header class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-lg">
        <span class="font-mono text-label-sm text-primary uppercase">/perfil · Conta &amp; Segurança</span>
        <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Meu Perfil</h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Dados Pessoais --}}
        <section class="lg:col-span-6 bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b border-border-subtle pb-gutter-sm">
                <h2 class="font-headline text-headline-md text-on-surface">Dados cadastrais</h2>
                @if ($user->hasVerifiedEmail())
                    <span class="inline-flex items-center px-gutter-sm py-0.5 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                        E-mail verificado
                    </span>
                @else
                    <a href="{{ route('verification.notice') }}"
                       class="inline-flex items-center px-gutter-sm py-0.5 bg-warning-container text-on-warning-container border border-warning font-mono text-label-sm uppercase hover:underline">
                        Verificar e-mail
                    </a>
                @endif
            </div>

            <form wire:submit="updateProfile" class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nome completo</span>
                    <input type="text"
                           wire:model="name"
                           required
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('name')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">E-mail</span>
                    <input type="email"
                           wire:model="email"
                           required
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('email')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer self-start">
                    <span>Salvar dados</span>
                </button>
            </form>
        </section>

        {{-- Alteração de Senha --}}
        <section class="lg:col-span-6 bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md text-on-surface border-b border-border-subtle pb-gutter-sm">
                Alterar senha
            </h2>

            <form wire:submit="updatePassword" class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Senha atual</span>
                    <input type="password"
                           wire:model="current_password"
                           required
                           autocomplete="current-password"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('current_password')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nova senha</span>
                    <input type="password"
                           wire:model="new_password"
                           required
                           autocomplete="new-password"
                           placeholder="Mínimo de 8 caracteres"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    @error('new_password')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Confirmar nova senha</span>
                    <input type="password"
                           wire:model="new_password_confirmation"
                           required
                           autocomplete="new-password"
                           class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                </label>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer self-start">
                    <span>Atualizar senha</span>
                </button>
            </form>
        </section>
    </div>
</div>
