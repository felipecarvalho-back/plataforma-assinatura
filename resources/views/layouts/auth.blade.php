<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — DevStream' : 'Acesso — DevStream' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased flex flex-col justify-center relative overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(99,102,241,0.18),_transparent_55%)]"></div>

    <div class="relative mx-auto w-full max-w-md px-4 py-12">
        <div class="mb-8 flex justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white font-bold shadow-lg shadow-indigo-500/25">
                    &lt;/&gt;
                </span>
                <span class="text-xl font-semibold tracking-tight text-white">
                    Dev<span class="text-indigo-400">Stream</span>
                </span>
            </a>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/80 p-6 sm:p-8 shadow-2xl shadow-black/50 backdrop-blur">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-300 transition">&larr; Voltar para a página inicial</a>
        </p>
    </div>

    @livewireScripts
</body>
</html>
