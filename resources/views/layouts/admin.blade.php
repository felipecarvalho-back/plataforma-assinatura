<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — Admin DevStream' : 'Painel Admin — DevStream' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="w-full lg:w-64 shrink-0 border-b lg:border-b-0 lg:border-r border-zinc-800 bg-zinc-900/60">
            <div class="flex h-16 items-center justify-between px-5 border-b border-zinc-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white">
                        &lt;/&gt;
                    </span>
                    <div>
                        <span class="block text-sm font-semibold text-white">DevStream</span>
                        <span class="block text-[10px] uppercase tracking-wider text-indigo-400">Admin Studio</span>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="lg:hidden text-xs text-zinc-400 hover:text-white">Ver Site</a>
            </div>

            <nav class="flex lg:flex-col gap-1 p-3 overflow-x-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-zinc-400 hover:bg-zinc-800/70 hover:text-white' }} transition">
                    Visão Geral
                </a>
                <a href="{{ route('admin.plans') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('admin.plans') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-zinc-400 hover:bg-zinc-800/70 hover:text-white' }} transition">
                    Planos
                </a>
                <a href="{{ route('admin.categories') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('admin.categories') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-zinc-400 hover:bg-zinc-800/70 hover:text-white' }} transition">
                    Trilhas / Categorias
                </a>
                <a href="{{ route('admin.courses') }}"
                   class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('admin.courses*') ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30' : 'text-zinc-400 hover:bg-zinc-800/70 hover:text-white' }} transition">
                    Cursos &amp; Aulas
                </a>

                <div class="hidden lg:block my-3 border-t border-zinc-800"></div>

                <a href="{{ route('home') }}"
                   class="hidden lg:flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-zinc-400 hover:bg-zinc-800/70 hover:text-white transition">
                    &larr; Ver Plataforma
                </a>
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="flex h-16 items-center justify-between border-b border-zinc-800 px-6 bg-zinc-950/60">
                <h1 class="text-sm font-medium text-zinc-400">
                    Painel Administrativo
                </h1>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-zinc-400">{{ auth()->user()?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                            Sair
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
