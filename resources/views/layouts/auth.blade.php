<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'Entrar e Cadastro — DevStream' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-primary selection:text-on-primary">
    <div class="min-h-screen flex flex-col justify-between p-page-margin">
        <header class="max-w-md w-full mx-auto pt-gutter-lg flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm text-on-surface">
                <span class="w-3 h-3 bg-primary inline-block" aria-hidden="true"></span>
                <span class="font-headline text-headline-md text-on-surface">DevStream</span>
            </a>
            <a href="{{ route('courses.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary transition-colors duration-state-change">
                ← Voltar ao catálogo
            </a>
        </header>

        <main class="max-w-md w-full mx-auto my-gutter-xl flex flex-col gap-gutter-lg">
            {{ $slot }}
        </main>

        <footer class="max-w-md w-full mx-auto pb-gutter-lg text-center">
            <span class="font-body text-body-sm text-on-surface-variant">DevStream · Plataforma de Assinatura de Cursos de TI</span>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
