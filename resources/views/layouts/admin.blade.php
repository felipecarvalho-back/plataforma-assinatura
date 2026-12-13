<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'Painel Administrativo — DevStream' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-primary selection:text-on-primary">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="lg:w-72 bg-surface-container-low border-b lg:border-b-0 lg:border-r border-border-subtle flex flex-col justify-between p-gutter-lg shrink-0">
            <div class="flex flex-col gap-gutter-xl">
                <div class="flex items-center justify-between gap-gutter-sm border-b border-border-subtle pb-gutter-md">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                        <span class="w-3 h-3 bg-primary inline-block" aria-hidden="true"></span>
                        <span class="font-headline text-headline-md text-on-surface">DevStream</span>
                    </a>
                    <span class="font-mono text-label-sm text-primary uppercase">ADMIN</span>
                </div>

                <nav aria-label="Navegação administrativa" class="flex flex-col gap-gutter-xs">
                    @php
                        $adminNav = [
                            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'analytics', 'label' => 'Visão Geral'],
                            ['route' => 'admin.plans', 'match' => 'admin.plans', 'icon' => 'receipt_long', 'label' => 'Planos'],
                            ['route' => 'admin.categories', 'match' => 'admin.categories', 'icon' => 'category', 'label' => 'Trilhas / Categorias'],
                            ['route' => 'admin.courses', 'match' => 'admin.courses*', 'icon' => 'menu_book', 'label' => 'Cursos e Conteúdo'],
                            ['route' => 'admin.students', 'match' => 'admin.students', 'icon' => 'group', 'label' => 'Alunos'],
                            ['route' => 'admin.subscriptions', 'match' => 'admin.subscriptions', 'icon' => 'credit_card', 'label' => 'Assinaturas'],
                        ];
                    @endphp

                    @foreach ($adminNav as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-gutter-sm px-gutter-md py-2.5 font-label text-label-lg transition-colors duration-state-change {{ $isActive ? 'bg-surface-container-lowest border border-on-surface text-on-surface' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-title-lg {{ $isActive ? 'text-primary' : '' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="pt-gutter-lg mt-gutter-lg border-t border-border-subtle flex flex-col gap-gutter-sm">
                <div class="flex flex-col">
                    <span class="font-label text-label-md text-on-surface">{{ auth()->user()?->name ?? 'Admin DevStream' }}</span>
                    <span class="font-mono text-label-sm text-on-surface-variant">{{ auth()->user()?->email }}</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span>Ver plataforma pública</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-label text-label-md text-on-surface-variant hover:text-primary cursor-pointer">
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0 w-full p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
