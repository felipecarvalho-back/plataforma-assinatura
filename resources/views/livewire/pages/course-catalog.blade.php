<div class="max-w-7xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    {{-- Page Title & URL Synced Filter Bar --}}
    <section class="border-b border-border-subtle pb-gutter-lg flex flex-col gap-gutter-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-mono text-label-sm text-primary uppercase">/cursos · Busca Reativa</span>
                <h1 class="font-display text-display-md-mobile sm:text-display-md text-on-surface">Catálogo de Cursos</h1>
            </div>

            <div class="flex items-center gap-gutter-md">
                <p class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                    {{ $courses->total() }} {{ $courses->total() === 1 ? 'curso encontrado' : 'cursos encontrados' }}
                </p>
                @if ($search !== '' || $category !== '' || $level !== '')
                    <button type="button"
                            wire:click="clearFilters"
                            class="inline-flex items-center justify-center px-gutter-md py-1.5 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-md hover:bg-surface-container-low transition-colors duration-state-change cursor-pointer">
                        Limpar filtros
                    </button>
                @endif
            </div>
        </div>

        {{-- Reactive Search + Track + Level Filters --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end bg-surface-container-low border border-border-subtle p-gutter-md">
            <div class="md:col-span-5">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Buscar curso ou tecnologia</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined text-on-surface-variant text-title-lg absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                        <input type="search"
                               wire:model.live.debounce.300ms="search"
                               placeholder="Ex.: Laravel, Livewire, SQL, Docker..."
                               class="w-full pl-10 pr-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                    </div>
                </label>
            </div>

            <div class="md:col-span-4">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Trilha / Categoria</span>
                    <select wire:model.live="category"
                            class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">Todas as trilhas</option>
                        @foreach ($categories as $cat)
                            <option wire:key="cat-opt-{{ $cat->id }}" value="{{ $cat->slug }}">
                                {{ $cat->name }} ({{ $cat->courses_count }})
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="md:col-span-3">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface">Nível</span>
                    <select wire:model.live="level"
                            class="w-full px-gutter-md py-2.5 bg-surface-container-lowest text-on-surface border border-border-subtle rounded-none font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">Todos os níveis</option>
                        @foreach ($levels as $courseLevel)
                            <option wire:key="level-opt-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">
                                {{ $courseLevel->label() }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>
    </section>

    {{-- Course Grid --}}
    @if ($courses->isEmpty())
        <div class="bg-surface-container-lowest border border-border-subtle rounded-sm p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
            <p class="font-headline text-headline-md text-on-surface">Nenhum curso encontrado com esses filtros.</p>
            <p class="font-body text-body-md text-on-surface-variant max-w-md">
                Ajuste os termos de busca ou limpe os filtros ativos para explorar todas as trilhas disponíveis.
            </p>
            <button type="button"
                    wire:click="clearFilters"
                    class="inline-flex items-center justify-center px-gutter-lg py-2.5 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                Mostrar todos os cursos
            </button>
        </div>
    @else
        <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            @foreach ($courses as $course)
                <a wire:key="catalog-course-{{ $course->id }}"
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

                            <h2 class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state-change">
                                {{ $course->title }}
                            </h2>

                            <p class="font-body text-body-md text-on-surface-variant">
                                {{ $course->summary }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-gutter-sm border-t border-border-subtle font-mono text-label-sm text-on-surface-variant tabular-nums">
                            <span>{{ $course->lessons_count }} aulas · {{ $course->estimated_hours }}h · {{ $course->instructor_name }}</span>
                            <span class="text-success">Prévia grátis</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </section>

        <div>
            {{ $courses->links() }}
        </div>
    @endif
</div>
