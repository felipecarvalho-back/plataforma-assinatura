<div>
    {{-- Hero --}}
    <section class="border-b border-line">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="grid gap-16 lg:grid-cols-12">
                <div class="flex flex-col gap-8 lg:col-span-8">
                    <p class="eyebrow">Plataforma contínua de formação em TI</p>

                    <h1 class="font-serif text-5xl font-semibold leading-[1.02] tracking-tight text-ink sm:text-6xl lg:text-8xl">
                        Evolua sua carreira em tecnologia com <em class="font-normal text-coral">trilhas práticas</em>.
                    </h1>

                    <p class="max-w-2xl text-lg leading-relaxed text-muted">
                        Uma assinatura única para dominar Back-end, Front-end, DevOps, Cloud e Dados.
                        Estude no seu ritmo com aulas direto ao ponto, projetos reais e acompanhamento de progresso.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('plans.index') }}" class="btn-primary px-6 py-3">Assinar agora</a>
                        <a href="{{ route('courses.index') }}" class="btn-outline px-6 py-3">Explorar catálogo</a>
                    </div>

                    <dl class="grid max-w-xl grid-cols-3 gap-6 border-t border-ink pt-6">
                        <div class="flex flex-col gap-1">
                            <dt class="order-2 text-xs text-muted">Cursos publicados</dt>
                            <dd class="font-serif text-4xl font-semibold text-ink">{{ $stats['courses'] }}+</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="order-2 text-xs text-muted">Aulas em vídeo e texto</dt>
                            <dd class="font-serif text-4xl font-semibold text-ink">{{ $stats['lessons'] }}+</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="order-2 text-xs text-muted">Trilhas de carreira</dt>
                            <dd class="font-serif text-4xl font-semibold text-ink">{{ $stats['categories'] }}</dd>
                        </div>
                    </dl>
                </div>

                <aside class="lg:col-span-4 lg:border-l lg:border-line lg:pl-10">
                    <p class="eyebrow">Nesta edição</p>
                    <ol class="mt-4 divide-y divide-line border-y border-ink">
                        @foreach ($categories as $category)
                            <li wire:key="home-hero-cat-{{ $category->id }}">
                                <a href="{{ route('courses.index', ['category' => $category->slug]) }}"
                                   class="flex items-baseline gap-4 py-3 hover:text-coral">
                                    <span class="font-serif text-sm text-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="font-serif text-xl font-medium">{{ $category->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </aside>
            </div>
        </div>
    </section>

    {{-- Trilhas / Categorias --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="flex flex-col gap-4 lg:col-span-4">
                <p class="eyebrow">Trilhas de Especialização</p>
                <h2 class="font-serif text-4xl font-semibold leading-tight text-ink">Escolha por onde acelerar</h2>
                <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4 hover:text-coral">
                    Ver todos os cursos &rarr;
                </a>
            </div>

            <div class="lg:col-span-8">
                <ol class="divide-y divide-line border-y border-ink">
                    @foreach ($categories as $category)
                        <li wire:key="home-cat-{{ $category->id }}">
                            <a href="{{ route('courses.index', ['category' => $category->slug]) }}"
                               class="group grid grid-cols-[3rem_1fr_auto] items-baseline gap-4 py-5">
                                <span class="font-serif text-2xl text-coral">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-serif text-2xl font-medium text-ink group-hover:text-coral">{{ $category->name }}</h3>
                                    @if ($category->description)
                                        <p class="line-clamp-2 text-sm text-muted">{{ $category->description }}</p>
                                    @endif
                                </div>
                                <span class="text-xs text-muted">{{ $category->courses_count }} {{ $category->courses_count === 1 ? 'curso' : 'cursos' }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Cursos em Destaque --}}
    <section class="border-y border-line bg-sand">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex flex-col gap-3">
                    <p class="eyebrow">Catálogo em Destaque</p>
                    <h2 class="max-w-xl font-serif text-4xl font-semibold leading-tight text-ink">Cursos práticos de ponta a ponta</h2>
                </div>
                <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4 hover:text-coral">
                    Explorar catálogo completo &rarr;
                </a>
            </div>

            <div class="grid gap-x-10 md:grid-cols-2">
                @foreach ($featuredCourses as $course)
                    <article wire:key="home-course-{{ $course->id }}"
                             class="flex flex-col gap-3 border-t border-ink py-6">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold uppercase tracking-[0.14em] text-coral">{{ $course->category?->name }}</span>
                            <span class="text-muted">{{ $course->level->label() }}</span>
                        </div>

                        <h3 class="font-serif text-2xl font-semibold leading-snug text-ink">
                            <a href="{{ route('courses.show', $course) }}" class="hover:text-coral">{{ $course->title }}</a>
                        </h3>

                        <p class="line-clamp-2 grow text-sm text-muted">{{ $course->summary }}</p>

                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $course->lessons_count }} aulas &middot; {{ $course->estimated_hours }}h</span>
                            <a href="{{ route('courses.show', $course) }}" class="font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4 hover:text-coral">
                                Ver ementa &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Planos de Assinatura --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mb-12 flex max-w-2xl flex-col gap-4">
            <p class="eyebrow">Planos Transparentes</p>
            <h2 class="font-serif text-4xl font-semibold leading-tight text-ink sm:text-5xl">Invista na sua evolução técnica</h2>
            <p class="text-base text-muted">
                Cancele quando quiser. Acesso imediato a todas as formações, atualizações e trilhas de carreira.
            </p>
        </div>

        <div class="grid items-stretch gap-6 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <div wire:key="home-plan-{{ $plan->id }}"
                     class="flex flex-col rounded-md border p-6 sm:p-8 {{ $plan->is_featured ? 'border-ink bg-ink text-paper' : 'border-line bg-cream text-ink' }}">
                    @if ($plan->is_featured)
                        <span class="mb-4 text-xs font-semibold uppercase tracking-[0.14em] text-coral">Mais popular</span>
                    @endif

                    <div class="mb-5 flex flex-col gap-2">
                        <h3 class="font-serif text-2xl font-semibold">{{ $plan->name }}</h3>
                        @if ($plan->description)
                            <p class="text-sm {{ $plan->is_featured ? 'text-paper/70' : 'text-muted' }}">{{ $plan->description }}</p>
                        @endif
                    </div>

                    <div class="mb-6 flex items-baseline gap-1 border-b pb-6 {{ $plan->is_featured ? 'border-paper/20' : 'border-line' }}">
                        <span class="font-serif text-4xl font-semibold">{{ $plan->formattedPrice() }}</span>
                        <span class="text-sm {{ $plan->is_featured ? 'text-paper/70' : 'text-muted' }}">{{ $plan->billing_cycle->shortSuffix() }}</span>
                    </div>

                    <ul class="mb-8 grow divide-y text-sm {{ $plan->is_featured ? 'divide-paper/15' : 'divide-line' }}">
                        @foreach ($plan->features ?? [] as $index => $feature)
                            <li wire:key="home-plan-{{ $plan->id }}-feat-{{ $index }}" class="py-2.5">{{ $feature }}</li>
                        @endforeach
                    </ul>

                    @auth
                        <a href="{{ route('subscriptions.checkout', $plan) }}"
                           class="{{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} w-full py-3">
                            Assinar {{ $plan->name }}
                        </a>
                    @else
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                           class="{{ $plan->is_featured ? 'btn-primary' : 'btn-outline' }} w-full py-3">
                            Começar com {{ $plan->name }}
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>
    </section>
</div>
