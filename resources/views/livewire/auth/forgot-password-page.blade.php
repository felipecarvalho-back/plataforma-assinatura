<div class="flex flex-col gap-gutter-lg">
    <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs border-b border-border-subtle pb-gutter-md">
            <span class="font-mono text-label-sm text-primary uppercase">Recuperação de Acesso</span>
            <h1 class="font-headline text-headline-lg text-on-surface">Esqueceu sua senha?</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Informe seu e-mail cadastrado e enviaremos um link seguro para você criar uma nova senha.
            </p>
        </div>

        @if ($statusMessage)
            <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-sm flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                <span>{{ $statusMessage }}</span>
            </div>
        @endif

        <form wire:submit="sendResetLink" class="flex flex-col gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">E-mail da conta</span>
                <input id="email"
                       type="email"
                       wire:model="email"
                       required
                       autofocus
                       autocomplete="email"
                       placeholder="voce@exemplo.com"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('email')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span wire:loading.remove wire:target="sendResetLink">Enviar link de redefinição</span>
                <span wire:loading wire:target="sendResetLink">Enviando...</span>
            </button>
        </form>

        <div class="pt-gutter-sm border-t border-border-subtle text-center">
            <a href="{{ route('login') }}" class="font-label text-label-md text-primary hover:underline">
                ← Voltar para o login
            </a>
        </div>
    </section>
</div>
