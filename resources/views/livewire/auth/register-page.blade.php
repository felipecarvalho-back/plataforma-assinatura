<div class="flex flex-col gap-gutter-lg">
    @if ($plan !== '')
        <div class="bg-surface-container-low border border-border-subtle p-gutter-md flex items-center justify-between gap-gutter-sm">
            <div class="flex flex-col">
                <span class="font-mono text-label-sm text-primary uppercase">?plan={{ $plan }} selecionado</span>
                <span class="font-body text-body-sm text-on-surface-variant">Após criar sua conta, você seguirá para o checkout.</span>
            </div>
            <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">arrow_forward</span>
        </div>
    @endif

    <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
        {{-- Tab Switcher (/entrar vs /cadastro) --}}
        <div class="grid grid-cols-2 border-b border-border-subtle">
            <a href="{{ route('login') }}"
               class="pb-gutter-md font-label text-label-lg text-on-surface-variant hover:text-on-surface text-center transition-colors duration-state-change">
                Entrar (/entrar)
            </a>
            <span class="pb-gutter-md font-label text-label-lg text-primary border-b-2 border-primary text-center">
                Cadastro (/cadastro)
            </span>
        </div>

        <form wire:submit="register" class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-on-surface">Crie sua conta</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Comece pelas prévias gratuitas ou assine um plano.
                </p>
            </div>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Nome completo</span>
                <input id="name"
                       type="text"
                       wire:model="name"
                       required
                       autofocus
                       autocomplete="name"
                       placeholder="Seu nome"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('name')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">E-mail</span>
                <input id="email"
                       type="email"
                       wire:model="email"
                       required
                       autocomplete="email"
                       placeholder="voce@exemplo.com"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('email')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Senha</span>
                <input id="password"
                       type="password"
                       wire:model="password"
                       required
                       autocomplete="new-password"
                       placeholder="Mínimo de 8 caracteres"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('password')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Confirmar senha</span>
                <input id="password_confirmation"
                       type="password"
                       wire:model="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Repita sua senha"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
            </label>

            <button type="submit"
                    class="w-full mt-gutter-xs inline-flex items-center justify-center px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span wire:loading.remove wire:target="register">Criar conta e continuar</span>
                <span wire:loading wire:target="register">Criando conta...</span>
            </button>
        </form>
    </section>
</div>
