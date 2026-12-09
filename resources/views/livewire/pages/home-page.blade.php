<div>
    {{-- Editorial Split Hero --}}
    <section class="border-b border-border-subtle bg-surface">
        <div class="max-w-7xl mx-auto px-page-margin py-section lg:py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <span class="font-mono text-label-sm text-primary uppercase">
                    Edição Técnica Contínua · Laravel, Livewire &amp; Arquitetura
                </span>

                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface text-balance">
                    Engenharia de software sem atalhos, em aulas objetivas para quem coloca código em produção.
                </h1>

                <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                    Acesse trilhas completas de backend, frontend reativo, bancos de dados e infraestrutura. Assista às prévias gratuitas ou desbloqueie o catálogo inteiro com uma assinatura única.
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">play_arrow</span>
                        <span>Explorar catálogo</span>
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-surface-container-low">
                        <span>Ver planos</span>
                    </a>
                </div>

                {{-- Metrics Strip --}}
                <div class="grid grid-cols-3 gap-gutter-lg pt-gutter-lg mt-gutter-sm border-t border-border-subtle">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['categories'] }} trilhas</span>
                        <span class="font-body text-body-sm text-on-surface-variant">Especialização prática</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['lessons'] }} aulas</span>
                        <span class="font-body text-body-sm text-on-surface-variant">Com código-fonte real</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['courses'] }} cursos</span>
                        <span class="font-body text-body-sm text-on-surface-variant">Publicados na íntegra</span>
                    </div>
                </div>
            </div>

            {{-- Featured Course Card in Hero --}}
            <div class="lg:col-span-5">
                @php $heroCourse = $featuredCourses->first(); @endphp
                @if ($heroCourse)
                    <a href="{{ route('courses.show', $heroCourse) }}"
                       class="group bg-surface-container-lowest border border-on-surface rounded-sm flex flex-col overflow-hidden transition-colors duration-state-change ease-state-change hover:border-primary">
                        <div class="aspect-video w-full bg-surface-container-high border-b border-border-subtle overflow-hidden">
                            <img src="{{ $heroCourse->coverImageUrl() }}"
                                 alt="{{ $heroCourse->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success rounded-none font-mono text-label-sm uppercase">
                                    Prévia Gratuita
                                </span>
                                <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                                    {{ $heroCourse->estimated_hours }}h · {{ $heroCourse->level->label() }}
                                </span>
                            </div>
                            <h2 class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state-change">
                                {{ $heroCourse->title }}
                            </h2>
                            <p class="font-body text-body-md text-on-surface-variant">
                                {{ $heroCourse->summary }}
                            </p>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Specialization Tracks --}}
    <section id="trilhas" class="bg-surface-container-low border-b border-border-subtle py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-primary uppercase">Trilhas de Especialização</span>
                    <h2 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Frentes essenciais de tecnologia</h2>
                </div>
                <p class="font-body text-body-md text-on-surface-variant max-w-md">
                    Conteúdo organizado em sequência progressiva para construir profundidade técnica.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($categories as $category)
                    <a wire:key="home-cat-{{ $category->id }}"
                       href="{{ route('courses.index', ['category' => $category->slug]) }}"
                       class="group bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-md h-full transition-colors duration-state-change hover:border-on-surface">
                        <div class="flex flex-col gap-gutter-sm">
                            <span class="material-symbols-outlined text-primary text-headline-lg" aria-hidden="true">{{ $category->materialIcon() }}</span>
                            <h3 class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state-change">
                                {{ $category->name }}
                            </h3>
                            @if ($category->description)
                                <p class="font-body text-body-md text-on-surface-variant">
                                    {{ $category->description }}
                                </p>
                            @endif
                        </div>
                        <span class="font-mono text-label-sm text-on-surface-variant tabular-nums">
                            {{ $category->courses_count }} {{ $category->courses_count === 1 ? 'curso' : 'cursos' }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Courses 2x2 --}}
    <section id="cursos" class="bg-surface border-b border-border-subtle py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-primary uppercase">Catálogo em Destaque</span>
                    <h2 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Cursos publicados</h2>
                </div>
                <a href="{{ route('courses.index') }}" class="font-label text-label-lg text-primary hover:underline">
                    Ver catálogo completo →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($featuredCourses as $course)
                    <a wire:key="home-course-{{ $course->id }}"
                       href="{{ route('courses.show', $course) }}"
                       class="group bg-surface-container-lowest border border-border-subtle rounded-sm flex flex-col overflow-hidden h-full transition-colors duration-state-change hover:border-on-surface">
                        <div class="aspect-video w-full bg-surface-container-high border-b border-border-subtle overflow-hidden">
                            <img src="{{ $course->coverImageUrl() }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="font-mono text-label-sm text-primary uppercase">
                                        {{ $course->category?->name }}
                                    </span>
                                    <span class="inline-flex items-center px-gutter-sm py-1 bg-surface-container text-on-surface border border-border-subtle rounded-none font-mono text-label-sm uppercase">
                                        {{ $course->level->label() }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state-change">
                                    {{ $course->title }}
                                </h3>
                                <p class="font-body text-body-md text-on-surface-variant">
                                    {{ $course->summary }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-gutter-sm border-t border-border-subtle font-mono text-label-sm text-on-surface-variant tabular-nums">
                                <span>{{ $course->lessons_count }} aulas · {{ $course->estimated_hours }}h</span>
                                <span class="text-success">Prévia gratuita</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Active Plans --}}
    <section id="planos" class="bg-surface-container-low py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
                <span class="font-mono text-label-sm text-primary uppercase">Planos de Assinatura</span>
                <h2 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Acesso simples, sem taxas ocultas</h2>
                <p class="font-body text-body-md text-on-surface-variant">
                    Cancele a renovação a qualquer momento mantendo o acesso até o fim do período vigente.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($plans as $plan)
                    <article wire:key="home-plan-{{ $plan->id }}"
                             class="bg-surface-container-lowest {{ $plan->is_featured ? 'border-2 border-primary' : 'border border-border-subtle' }} rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-lg h-full">
                        <div class="flex flex-col gap-gutter-md">
                            <header class="border-b border-border-subtle pb-gutter-md flex items-baseline justify-between gap-gutter-sm">
                                <h3 class="font-headline text-headline-md text-on-surface">{{ $plan->name }}</h3>
                                @if ($plan->is_featured)
                                    <span class="font-mono text-label-sm text-primary uppercase">RECOMENDADO</span>
                                @else
                                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">{{ $plan->billing_cycle->label() }}</span>
                                @endif
                            </header>

                            <div>
                                <p class="font-headline text-display-md text-on-surface tabular-nums">
                                    {{ $plan->formattedPrice() }}<span class="font-body text-body-md text-on-surface-variant">{{ $plan->billing_cycle->shortSuffix() }}</span>
                                </p>
                                @if ($plan->description)
                                    <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">{{ $plan->description }}</p>
                                @endif
                            </div>

                            <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-on-surface-variant">
                                @foreach ($plan->features ?? [] as $index => $feature)
                                    <li wire:key="home-plan-{{ $plan->id }}-feat-{{ $index }}" class="flex items-start gap-gutter-sm">
                                        <span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <footer>
                            @auth
                                <a href="{{ route('subscriptions.checkout', $plan) }}"
                                   class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-none font-label text-label-lg transition-colors duration-state-change {{ $plan->is_featured ? 'bg-primary text-on-primary border border-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-on-surface hover:bg-surface-container-low' }}">
                                    Assinar {{ $plan->name }}
                                </a>
                            @else
                                <a href="{{ route('register', ['plan' => $plan->slug]) }}"
                                   class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-none font-label text-label-lg transition-colors duration-state-change {{ $plan->is_featured ? 'bg-primary text-on-primary border border-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-on-surface hover:bg-surface-container-low' }}">
                                    Assinar {{ $plan->name }}
                                </a>
                            @endauth
                        </footer>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
