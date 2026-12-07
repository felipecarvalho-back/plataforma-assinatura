<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — Admin DevStream' : 'Admin — DevStream' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-paper text-ink antialiased selection:bg-coral selection:text-white">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="w-full shrink-0 bg-ink text-paper lg:w-60">
            <div class="flex h-16 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="font-serif text-xl font-bold">
                    DevStream<span class="text-coral">.</span>
                    <span class="ml-1 text-[10px] font-sans font-semibold uppercase tracking-widest text-paper/50">admin</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs text-paper/60 hover:text-paper lg:hidden">Ver site</a>
            </div>

            <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-col lg:pb-0">
                @php
                    $adminLinks = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Visão geral'],
                        ['route' => 'admin.plans', 'match' => 'admin.plans', 'label' => 'Planos'],
                        ['route' => 'admin.categories', 'match' => 'admin.categories', 'label' => 'Trilhas'],
                        ['route' => 'admin.courses', 'match' => 'admin.courses*', 'label' => 'Cursos e aulas'],
                    ];
                @endphp
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs($link['match']) ? 'bg-paper text-ink' : 'text-paper/70 hover:bg-paper/10 hover:text-paper' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('home') }}" class="hidden rounded-md px-3 py-2 text-sm font-medium text-paper/50 hover:text-paper lg:mt-6 lg:block">
                    ← Ver plataforma
                </a>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-line px-6">
                <span class="text-sm text-muted">Painel administrativo</span>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-muted">{{ auth()->user()?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline btn-sm">Sair</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 p-6 lg:p-10">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
