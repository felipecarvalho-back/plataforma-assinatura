<div>
    <div class="mb-8">
        <p class="eyebrow">Cadastro</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-ink">Crie sua conta</h1>
        <p class="mt-2 text-sm text-muted">
            @if ($plan !== '')
                Cadastre-se para finalizar sua assinatura do plano selecionado.
            @else
                Comece assistindo às aulas gratuitas ou assine quando quiser.
            @endif
        </p>
    </div>

    <form wire:submit="register" class="flex flex-col gap-4">
        <div>
            <label for="name" class="label">Nome completo</label>
            <input id="name"
                   type="text"
                   wire:model="name"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Seu nome"
                   class="field">
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autocomplete="email"
                   placeholder="voce@exemplo.com"
                   class="field">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">Senha (mínimo 8 caracteres)</label>
            <input id="password"
                   type="password"
                   wire:model="password"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••"
                   class="field">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirmar senha</label>
            <input id="password_confirmation"
                   type="password"
                   wire:model="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••"
                   class="field">
        </div>

        <button type="submit" class="btn-dark w-full">
            <span wire:loading.remove wire:target="register">Criar conta</span>
            <span wire:loading wire:target="register">Criando conta...</span>
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-muted">
        Já tem conta?
        <a href="{{ route('login') }}" class="font-semibold text-coral underline-offset-4 transition hover:text-coral-dark hover:underline">
            Entrar
        </a>
    </p>
</div>
