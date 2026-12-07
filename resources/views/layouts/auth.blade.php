<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'Acesso — DevStream' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-paper text-ink antialiased selection:bg-coral selection:text-white">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="hidden flex-col justify-between bg-ink p-12 text-paper lg:flex">
            <a href="{{ route('home') }}" class="font-serif text-2xl font-bold">DevStream<span class="text-coral">.</span></a>

            <div>
                <p class="font-serif text-4xl font-semibold leading-tight">
                    Aprenda o que o mercado realmente usa.
                </p>
                <p class="mt-4 max-w-md text-sm text-paper/60">
                    Trilhas de back-end, front-end, DevOps e dados. Comece pelas aulas gratuitas e assine quando fizer sentido.
                </p>
            </div>

            <p class="text-xs text-paper/40">© {{ date('Y') }} DevStream</p>
        </aside>

        <div class="flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 block font-serif text-2xl font-bold lg:hidden">DevStream<span class="text-coral">.</span></a>

                {{ $slot }}

                <p class="mt-8 text-xs text-muted">
                    <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">← Voltar para o início</a>
                </p>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
