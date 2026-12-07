<div>
    <div class="mb-8">
        <p class="eyebrow">Entrar</p>
        <h1 class="mt-2 font-serif text-3xl font-semibold text-ink">Acesse sua conta</h1>
        <p class="mt-2 text-sm text-muted">Continue seus estudos de tecnologia na DevStream.</p>
    </div>

    <form wire:submit="authenticate" class="flex flex-col gap-4">
        <div>
            <label for="email" class="label">E-mail</label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="voce@exemplo.com"
                   class="field">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">Senha</label>
            <input id="password"
                   type="password"
                   wire:model="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="field">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2 text-xs text-muted">
            <input type="checkbox" wire:model="remember" class="rounded-sm border-line accent-coral">
            Manter conectado
        </label>

        <button type="submit" class="btn-dark w-full">
            <span wire:loading.remove wire:target="authenticate">Entrar na plataforma</span>
            <span wire:loading wire:target="authenticate">Validando...</span>
        </button>
    </form>

    @if (app()->isLocal())
        <div class="mt-8 flex flex-col gap-1 rounded-md border border-dashed border-line bg-sand p-4 text-xs text-muted">
            <p class="font-semibold text-ink">Contas demo (ambiente local):</p>
            <p>Admin: <code class="text-ink">admin@devstream.test</code> / <code class="text-ink">password</code></p>
            <p>Assinante: <code class="text-ink">aluno@devstream.test</code> / <code class="text-ink">password</code></p>
            <p>Sem plano: <code class="text-ink">visitante@devstream.test</code> / <code class="text-ink">password</code></p>
        </div>
    @endif

    <p class="mt-8 text-center text-xs text-muted">
        Ainda não tem conta?
        <a href="{{ route('register') }}" class="font-semibold text-coral underline-offset-4 transition hover:text-coral-dark hover:underline">
            Criar conta grátis
        </a>
    </p>
</div>
