<div>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Acesse sua conta</h1>
        <p class="mt-1 text-sm text-zinc-400">Continue seus estudos de tecnologia na DevStream.</p>
    </div>

    <form wire:submit="authenticate" class="space-y-4">
        <div>
            <label for="email" class="block text-xs font-medium text-zinc-300 mb-1.5">E-mail</label>
            <input id="email"
                   type="email"
                   wire:model="email"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="voce@exemplo.com"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-medium text-zinc-300 mb-1.5">Senha</label>
            <input id="password"
                   type="password"
                   wire:model="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-950 px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-xs text-zinc-400 cursor-pointer">
            <input type="checkbox" wire:model="remember" class="rounded border-zinc-700 bg-zinc-950 text-indigo-600 focus:ring-indigo-500">
            Manter conectado
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition cursor-pointer">
            <span wire:loading.remove wire:target="authenticate">Entrar na plataforma</span>
            <span wire:loading wire:target="authenticate">Validando...</span>
        </button>
    </form>

    @if (app()->isLocal())
        <div class="mt-6 rounded-xl border border-zinc-800 bg-zinc-950/70 p-3.5 text-xs text-zinc-400 space-y-1">
            <p class="font-semibold text-zinc-300">Contas demo (ambiente local):</p>
            <p>Admin: <code class="text-indigo-300">admin@devstream.test</code> / <code class="text-zinc-300">password</code></p>
            <p>Assinante: <code class="text-emerald-300">aluno@devstream.test</code> / <code class="text-zinc-300">password</code></p>
            <p>Sem plano: <code class="text-amber-300">visitante@devstream.test</code> / <code class="text-zinc-300">password</code></p>
        </div>
    @endif

    <p class="mt-6 text-center text-xs text-zinc-400">
        Ainda não tem conta?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition">
            Criar conta grátis
        </a>
    </p>
</div>
