<div class="flex flex-col gap-gutter-lg">
    <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-md">
            <span class="font-mono text-label-sm text-primary uppercase">Nova Credencial</span>
            <h1 class="font-headline text-headline-lg text-on-surface">Redefinir senha</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Escolha uma nova senha com no mínimo 8 caracteres para acessar sua conta.
            </p>
        </div>

        <form wire:submit="resetPassword" class="flex flex-col gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">E-mail</span>
                <input id="email"
                       type="email"
                       wire:model="email"
                       required
                       autocomplete="email"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('email')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Nova senha</span>
                <input id="password"
                       type="password"
                       wire:model="password"
                       required
                       autofocus
                       autocomplete="new-password"
                       placeholder="Mínimo de 8 caracteres"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('password')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Confirmar nova senha</span>
                <input id="password_confirmation"
                       type="password"
                       wire:model="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Repita a nova senha"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            </label>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span wire:loading.remove wire:target="resetPassword">Salvar nova senha</span>
                <span wire:loading wire:target="resetPassword">Atualizando...</span>
            </button>
        </form>
    </section>
</div>
