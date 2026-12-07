<div>
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-zinc-800/80">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(99,102,241,0.20),_transparent_50%),radial-gradient(ellipse_at_bottom_left,_rgba(16,185,129,0.10),_transparent_50%)]"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1 text-xs font-medium text-indigo-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Plataforma contínua de formação em TI
                    </div>

                    <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl leading-tight">
                        Evolua sua carreira em tecnologia com
                        <span class="bg-gradient-to-r from-indigo-400 via-violet-400 to-cyan-400 bg-clip-text text-transparent">
                            trilhas práticas
                        </span>
                    </h1>

                    <p class="max-w-2xl text-base text-zinc-400 sm:text-lg leading-relaxed">
                        Uma assinatura única para dominar Back-end, Front-end, DevOps, Cloud e Dados.
                        Estude no seu ritmo com aulas direto ao ponto, projetos reais e acompanhamento de progresso.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('plans.index') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:bg-indigo-500 transition">
                            Assinar agora
                        </a>
                        <a href="{{ route('courses.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-900/80 px-6 py-3 text-sm font-semibold text-zinc-200 hover:border-zinc-500 hover:bg-zinc-800 transition">
                            Explorar catálogo
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-6 border-t border-zinc-800/80 pt-8 max-w-lg">
                        <div>
                            <p class="text-2xl font-bold text-white">{{ $stats['courses'] }}+</p>
                            <p class="text-xs text-zinc-400">Cursos publicados</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ $stats['lessons'] }}+</p>
                            <p class="text-xs text-zinc-400">Aulas em vídeo e texto</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ $stats['categories'] }}</p>
                            <p class="text-xs text-zinc-400">Trilhas de carreira</p>
                        </div>
                    </div>
                </div>

                {{-- Terminal / Code visual --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/90 shadow-2xl shadow-indigo-950/40 overflow-hidden">
                        <div class="flex items-center justify-between border-b border-zinc-800 bg-zinc-950/70 px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-rose-500/80"></span>
                                <span class="h-3 w-3 rounded-full bg-amber-500/80"></span>
                                <span class="h-3 w-3 rounded-full bg-emerald-500/80"></span>
                            </div>
                            <span class="text-xs font-mono text-zinc-500">stack-roadmap.ts</span>
                        </div>
                        <div class="p-5 font-mono text-xs sm:text-sm leading-relaxed space-y-2 text-zinc-300">
                            <p><span class="text-violet-400">const</span> <span class="text-cyan-300">trilha</span> = {</p>
                            <p class="pl-4"><span class="text-zinc-400">foco:</span> <span class="text-emerald-400">'Arquitetura &amp; Cloud'</span>,</p>
                            <p class="pl-4"><span class="text-zinc-400">modulos:</span> [<span class="text-emerald-400">'APIs'</span>, <span class="text-emerald-400">'Docker'</span>, <span class="text-emerald-400">'Kubernetes'</span>],</p>
                            <p class="pl-4"><span class="text-zinc-400">acesso:</span> <span class="text-indigo-400">'Ilimitado para assinantes'</span>,</p>
                            <p class="pl-4"><span class="text-zinc-400">previewGratuito:</span> <span class="text-amber-300">true</span></p>
                            <p>};</p>
                            <p class="pt-3 text-zinc-500">// Aulas liberadas gratuitamente para você testar</p>
                            <p class="text-emerald-400">&gt; devstream start --track=fullstack</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trilhas / Categorias --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-10">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Trilhas de Especialização</p>
                <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Escolha por onde acelerar</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-indigo-400 hover:text-indigo-300 transition">
                Ver todos os cursos &rarr;
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a wire:key="home-cat-{{ $category->id }}"
                   href="{{ route('courses.index', ['category' => $category->slug]) }}"
                   class="group rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5 hover:border-indigo-500/50 hover:bg-zinc-900 transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 font-mono text-sm font-bold">
                            #{{ $loop->iteration }}
                        </span>
                        <span class="rounded-full bg-zinc-800 px-2.5 py-0.5 text-xs text-zinc-300">
                            {{ $category->courses_count }} {{ $category->courses_count === 1 ? 'curso' : 'cursos' }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-white group-hover:text-indigo-300 transition">{{ $category->name }}</h3>
                    @if ($category->description)
                        <p class="mt-1.5 text-xs text-zinc-400 line-clamp-2">{{ $category->description }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </section>

    {{-- Cursos em Destaque --}}
    <section class="border-y border-zinc-800/80 bg-zinc-900/25">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400">Catálogo em Destaque</p>
                    <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Cursos práticos de ponta a ponta</h2>
                </div>
                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-indigo-400 hover:text-indigo-300 transition">
                    Explorar catálogo completo &rarr;
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredCourses as $course)
                    <article wire:key="home-course-{{ $course->id }}"
                             class="flex flex-col rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 hover:border-zinc-700 transition">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="rounded-full border border-indigo-500/30 bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-300">
                                {{ $course->category?->name }}
                            </span>
                            <span class="text-xs text-zinc-400">
                                {{ $course->level->label() }}
                            </span>
                        </div>

                        <h3 class="text-lg font-semibold text-white leading-snug">
                            <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-300 transition">
                                {{ $course->title }}
                            </a>
                        </h3>

                        <p class="mt-2 text-sm text-zinc-400 line-clamp-2 grow">
                            {{ $course->summary }}
                        </p>

                        <div class="mt-6 flex items-center justify-between border-t border-zinc-800 pt-4 text-xs text-zinc-400">
                            <span>{{ $course->lessons_count }} aulas &middot; {{ $course->estimated_hours }}h</span>
                            <a href="{{ route('courses.show', $course) }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition">
                                Ver ementa &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Planos de Assinatura --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Planos Transparentes</p>
            <h2 class="mt-2 text-3xl font-bold text-white sm:text-4xl">Invista na sua evolução técnica</h2>
            <p class="mt-3 text-sm text-zinc-400 sm:text-base">
                Cancele quando quiser. Acesso imediato a todas as formações, atualizações e trilhas de carreira.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <div wire:key="home-plan-{{ $plan->id }}"
                     class="relative flex flex-col rounded-2xl border p-6 sm:p-8 {{ $plan->is_featured ? 'border-indigo-500 bg-gradient-to-b from-indigo-950/40 to-zinc-900 shadow-xl shadow-indigo-500/10' : 'border-zinc-800 bg-zinc-900/60' }}">
                    @if ($plan->is_featured)
                        <span class="absolute -top-3 right-6 rounded-full bg-indigo-600 px-3 py-0.5 text-xs font-semibold text-white">
                            Mais popular
                        </span>
                    @endif

                    <div class="mb-5">
                        <h3 class="text-xl font-bold text-white">{{ $plan->name }}</h3>
                        @if ($plan->description)
                            <p class="mt-1.5 text-sm text-zinc-400">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <div class="mb-6 flex items-baseline gap-1">
                        <span class="text-3xl font-bold text-white">{{ $plan->formattedPrice() }}</span>
                        <span class="text-sm text-zinc-400">{{ $plan->billing_cycle->shortSuffix() }}</span>
                    </div>

                    <ul class="mb-8 space-y-3 text-sm text-zinc-300 grow">
                        @foreach ($plan->features ?? [] as $index => $feature)
                            <li wire:key="home-plan-{{ $plan->id }}-feat-{{ $index }}" class="flex items-start gap-2.5">
                                <span class="mt-0.5 text-emerald-400 font-bold">&#10003;</span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @auth
                        <a href="{{ route('subscriptions.checkout', $plan) }}"
                           class="inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/25' : 'border border-zinc-700 bg-zinc-800 text-white hover:bg-zinc-700' }}">
                            Assinar {{ $plan->name }}
                        </a>
                    @else
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                           class="inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold transition {{ $plan->is_featured ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/25' : 'border border-zinc-700 bg-zinc-800 text-white hover:bg-zinc-700' }}">
                            Começar com {{ $plan->name }}
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>
    </section>
</div>
