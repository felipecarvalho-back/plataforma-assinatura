<div class="flex flex-col gap-gutter-lg">
    <section class="bg-surface-container-lowest border border-on-surface rounded-sm p-gutter-xl flex flex-col gap-gutter-lg">
        {{-- Tab Switcher (/entrar vs /cadastro) --}}
        <div class="grid grid-cols-2 border-b border-border-subtle">
            <span class="pb-gutter-md font-label text-label-lg text-primary border-b-2 border-primary text-center">
                Entrar (/entrar)
            </span>
            <a href="{{ route('register') }}"
               class="pb-gutter-md font-label text-label-lg text-on-surface-variant hover:text-on-surface text-center transition-colors duration-state-change">
                Cadastro (/cadastro)
            </a>
        </div>

        <form wire:submit="authenticate" class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg text-on-surface">Acesse sua conta</h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Entre para retomar suas aulas ou gerenciar sua assinatura.
                </p>
            </div>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">E-mail</span>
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

            <label class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface">Senha</span>
                    <a href="{{ route('password.request') }}" class="font-label text-label-md text-primary hover:underline">
                        Esqueceu a senha?
                    </a>
                </div>
                <input id="password"
                       type="password"
                       wire:model="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                @error('password')
                    <span class="font-body text-body-sm text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant cursor-pointer">
                <input type="checkbox"
                       wire:model="remember"
                       class="border-border-subtle text-primary focus:ring-primary">
                <span>Manter conectado</span>
            </label>

            <button type="submit"
                    class="w-full mt-gutter-xs inline-flex items-center justify-center px-gutter-lg py-3 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span wire:loading.remove wire:target="authenticate">Entrar na plataforma</span>
                <span wire:loading wire:target="authenticate">Validando...</span>
            </button>

            @if (app()->isLocal())
                <div class="bg-surface-container-low border border-border-subtle p-gutter-md flex flex-col gap-gutter-xs font-mono text-label-sm text-on-surface-variant">
                    <span class="text-on-surface uppercase">Contas demo (senha: password)</span>
                    <span>Admin: admin@devstream.test</span>
                    <span>Assinante: aluno@devstream.test</span>
                    <span>Sem plano: visitante@devstream.test</span>
                </div>
            @endif
        </form>
    </section>
</div>
