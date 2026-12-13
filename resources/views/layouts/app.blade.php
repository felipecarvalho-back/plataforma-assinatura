<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'DevStream — Plataforma de Assinatura de Cursos de TI' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-primary selection:text-on-primary">
    <div class="min-h-screen flex flex-col">
        <header class="bg-surface border-b border-border-subtle sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
                <div class="flex items-center gap-gutter-xl">
                    <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm text-on-surface">
                        <span class="w-3 h-3 bg-primary inline-block" aria-hidden="true"></span>
                        <span class="font-headline text-headline-md text-on-surface">DevStream</span>
                    </a>

                    <nav aria-label="Navegação principal" class="hidden md:flex items-center gap-gutter-lg">
                        @auth
                            <a href="{{ route('student.dashboard') }}"
                               class="font-label text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('student.dashboard') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                                Painel
                            </a>
                        @endauth
                        <a href="{{ route('courses.index') }}"
                           class="font-label text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('courses.*') || request()->routeIs('lessons.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                            Catálogo
                        </a>
                        <a href="{{ route('plans.index') }}"
                           class="font-label text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('plans.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                            Planos
                        </a>
                        @auth
                            <a href="{{ route('student.subscription') }}"
                               class="font-label text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('student.subscription') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                                Minha Assinatura
                            </a>
                            <a href="{{ route('student.profile') }}"
                               class="font-label text-label-lg py-1 transition-colors duration-state-change {{ request()->routeIs('student.profile') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}">
                                Perfil
                            </a>
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-gutter-md">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-primary border border-border-subtle rounded-none font-mono text-label-sm uppercase hover:border-primary transition-colors duration-state-change">
                                Admin
                            </a>
                        @endif
                        <span class="font-mono text-label-sm text-on-surface-variant hidden sm:inline">
                            {{ auth()->user()->email }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low cursor-pointer">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low">
                            Entrar
                        </a>
                        <a href="{{ route('plans.index') }}"
                           class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container">
                            Assinar agora
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        @if (session()->has('success') || session()->has('error'))
            <div class="max-w-7xl w-full mx-auto px-page-margin pt-gutter-md flex flex-col gap-gutter-sm">
                @if (session()->has('success'))
                    <div role="status" class="px-gutter-md py-3 bg-success-container text-on-success-container border border-success rounded-none font-body text-body-md flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session()->has('error'))
                    <div role="alert" class="px-gutter-md py-3 bg-error-container text-on-error-container border border-error rounded-none font-body text-body-md flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
            </div>
        @endif

        <main id="topo" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-surface border-t border-border-subtle py-gutter-xl">
            <div class="max-w-7xl mx-auto px-page-margin flex flex-col md:flex-row items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-2.5 h-2.5 bg-primary inline-block" aria-hidden="true"></span>
                    <span class="font-headline text-title-lg text-on-surface">DevStream</span>
                    <span class="font-body text-body-sm text-on-surface-variant">· Educação técnica em Laravel 13, Livewire 4 &amp; Arquitetura</span>
                </div>
                <div class="flex items-center gap-gutter-lg font-body text-body-sm text-on-surface-variant">
                    <a href="{{ route('courses.index') }}" class="hover:text-primary transition-colors duration-state-change">Catálogo</a>
                    <a href="{{ route('plans.index') }}" class="hover:text-primary transition-colors duration-state-change">Planos</a>
                    @auth
                        <a href="{{ route('student.dashboard') }}" class="hover:text-primary transition-colors duration-state-change">Painel do Aluno</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-primary transition-colors duration-state-change">Área do Aluno</a>
                    @endauth
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
