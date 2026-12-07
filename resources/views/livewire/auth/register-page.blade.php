<div>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Crie sua conta</h1>
        <p class="mt-1 text-sm text-zinc-400">
            @if ($plan !== '')
                Cadastre-se para finalizar sua assinatura do plano selecionado.
            @else
                Comece assistindo às aulas gratuitas ou assine quando quiser.
            @endif
        </p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label for="name" class="block text-xs font-medium text-zinc-300 mb-1.5">Nome completo</label>
            <input id="name"
                   type="text"
                   wire:model="name"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Seu nome"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
            @error('name')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-medium text-zinc-300 mb-1.5">E-mail</label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autocomplete="email"
                   placeholder="voce@exemplo.com"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-medium text-zinc-300 mb-1.5">Senha (mínimo 8 caracteres)</label>
            <input id="password"
                   type="password"
                   wire:model="password"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-medium text-zinc-300 mb-1.5">Confirmar senha</label>
            <input id="password_confirmation"
                   type="password"
                   wire:model="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition cursor-pointer">
            <span wire:loading.remove wire:target="register">Criar conta</span>
            <span wire:loading wire:target="register">Criando conta...</span>
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-zinc-400">
        Já tem conta?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition">
            Entrar
        </a>
    </p>
</div>
