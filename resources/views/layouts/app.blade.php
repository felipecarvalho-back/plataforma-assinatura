<!DOCTYPE html>
<html lang="pt-BR" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'DevStream — Assinatura de Cursos de TI' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased selection:bg-indigo-500/30 selection:text-indigo-200 flex flex-col">
    <header class="sticky top-0 z-40 border-b border-zinc-800/80 bg-zinc-950/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-white font-bold shadow-lg shadow-indigo-500/25">
                        &lt;/&gt;
                    </span>
                    <span class="text-lg font-semibold tracking-tight text-white">
                        Dev<span class="text-indigo-400">Stream</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">
                        Início
                    </a>
                    <a href="{{ route('courses.index') }}"
                       class="{{ request()->routeIs('courses.*') || request()->routeIs('lessons.*') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">
                        Cursos &amp; Trilhas
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="{{ request()->routeIs('plans.*') ? 'text-white' : 'text-zinc-400 hover:text-white' }} transition">
                        Planos
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('student.dashboard') }}"
                       class="hidden sm:inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs('student.dashboard') ? 'bg-zinc-800 text-white' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }} transition">
                        Meu Painel
                    </a>
                    <a href="{{ route('student.subscription') }}"
                       class="hidden sm:inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs('student.subscription') ? 'bg-zinc-800 text-white' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }} transition">
                        Minha Assinatura
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center rounded-lg border border-indigo-500/40 bg-indigo-500/10 px-3 py-1.5 text-xs font-semibold text-indigo-300 hover:bg-indigo-500/20 transition">
                            Admin
                        </a>
                    @endif
                    <div class="flex items-center gap-2 pl-2 border-l border-zinc-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-zinc-800 text-xs font-semibold text-indigo-300 border border-zinc-700" title="{{ auth()->user()->name }}">
                            {{ auth()->user()->initials() }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-zinc-400 hover:bg-zinc-900 hover:text-white transition cursor-pointer">
                                Sair
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-300 hover:text-white transition">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition">
                        Começar Agora
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if (session()->has('success') || session()->has('error'))
        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif
            @if (session()->has('error'))
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    <main class="grow">
        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-zinc-800/80 bg-zinc-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-10 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600/20 text-indigo-400 text-xs font-bold border border-indigo-500/30">
                    &lt;/&gt;
                </span>
                <div>
                    <p class="text-sm font-semibold text-white">DevStream Academy</p>
                    <p class="text-xs text-zinc-500">Formação contínua em engenharia de software, cloud e dados.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-xs text-zinc-400">
                <a href="{{ route('courses.index') }}" class="hover:text-white transition">Catálogo</a>
                <a href="{{ route('plans.index') }}" class="hover:text-white transition">Planos</a>
                <span>&copy; {{ date('Y') }} DevStream. Base SaaS em Laravel + Livewire.</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
