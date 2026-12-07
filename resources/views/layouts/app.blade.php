<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'DevStream — Cursos de TI por assinatura' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col bg-paper text-ink antialiased selection:bg-coral selection:text-white">
    <header class="border-b border-ink bg-paper">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="font-serif text-2xl font-bold tracking-tight text-ink">
                    DevStream<span class="text-coral">.</span>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
                    <a href="{{ route('courses.index') }}"
                       class="border-b-2 py-1 {{ request()->routeIs('courses.*') || request()->routeIs('lessons.*') ? 'border-coral text-ink' : 'border-transparent text-muted hover:text-ink' }}">
                        Cursos
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="border-b-2 py-1 {{ request()->routeIs('plans.*') ? 'border-coral text-ink' : 'border-transparent text-muted hover:text-ink' }}">
                        Planos
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-4">
                @auth
                    <a href="{{ route('student.dashboard') }}"
                       class="hidden text-sm font-medium sm:inline {{ request()->routeIs('student.dashboard') ? 'text-ink underline decoration-coral decoration-2 underline-offset-8' : 'text-muted hover:text-ink' }}">
                        Meu painel
                    </a>
                    <a href="{{ route('student.subscription') }}"
                       class="hidden text-sm font-medium sm:inline {{ request()->routeIs('student.subscription') ? 'text-ink underline decoration-coral decoration-2 underline-offset-8' : 'text-muted hover:text-ink' }}">
                        Assinatura
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="badge-accent">Admin</a>
                    @endif
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ink text-xs font-semibold text-paper" title="{{ auth()->user()->name }}">
                        {{ auth()->user()->initials() }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer text-sm font-medium text-muted hover:text-ink">Sair</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-muted hover:text-ink">Entrar</a>
                    <a href="{{ route('register') }}" class="btn-dark btn-sm">Criar conta</a>
                @endauth
            </div>
        </div>
    </header>

    @if (session()->has('success') || session()->has('error'))
        <div class="mx-auto w-full max-w-7xl space-y-2 px-4 pt-4 sm:px-6 lg:px-8">
            @if (session()->has('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main class="grow">
        {{ $slot }}
    </main>

    <footer class="mt-24 border-t border-ink bg-ink text-paper">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-12 sm:flex-row sm:items-end sm:justify-between sm:px-6 lg:px-8">
            <div>
                <p class="font-serif text-2xl font-bold">DevStream<span class="text-coral">.</span></p>
                <p class="mt-1 max-w-xs text-sm text-paper/60">Cursos de tecnologia por assinatura, feitos para quem trabalha com código.</p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-sm text-paper/70">
                <a href="{{ route('courses.index') }}" class="hover:text-paper">Cursos</a>
                <a href="{{ route('plans.index') }}" class="hover:text-paper">Planos</a>
                <span class="text-paper/40">© {{ date('Y') }} DevStream</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
