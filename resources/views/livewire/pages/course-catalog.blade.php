<div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="flex max-w-3xl flex-col gap-4">
            <p class="eyebrow">Catálogo de Tecnologia</p>
            <h1 class="font-serif text-5xl font-semibold leading-[1.05] tracking-tight text-ink sm:text-6xl">Cursos &amp; Trilhas</h1>
            <p class="text-base text-muted">
                Filtre por trilha, nível ou palavra-chave. A primeira aula de cada curso tem prévia gratuita.
            </p>
        </div>

        @if ($search !== '' || $category !== '' || $level !== '')
            <button type="button" wire:click="clearFilters" class="btn-outline btn-sm self-start">
                Limpar filtros
            </button>
        @endif
    </div>

    {{-- Search & Level Filter --}}
    <div class="mb-6 grid gap-4 border-t border-ink pt-6 md:grid-cols-12">
        <div class="md:col-span-8">
            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Buscar por curso, tecnologia ou instrutor..."
                   class="field">
        </div>
        <div class="md:col-span-4">
            <select wire:model.live="level" class="field">
                <option value="">Todos os níveis</option>
                @foreach ($levels as $courseLevel)
                    <option wire:key="level-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">
                        {{ $courseLevel->label() }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Category filter --}}
    <div class="mb-10 flex flex-wrap gap-x-6 gap-y-2 border-b border-line pb-3">
        <button type="button"
                wire:click="selectCategory('')"
                class="cursor-pointer border-b-2 pb-1 text-sm font-medium {{ $category === '' ? 'border-coral text-ink' : 'border-transparent text-muted hover:text-ink' }}">
            Todas as trilhas
        </button>
        @foreach ($categories as $cat)
            <button type="button"
                    wire:key="cat-pill-{{ $cat->id }}"
                    wire:click="selectCategory('{{ $cat->slug }}')"
                    class="cursor-pointer border-b-2 pb-1 text-sm font-medium {{ $category === $cat->slug ? 'border-coral text-ink' : 'border-transparent text-muted hover:text-ink' }}">
                {{ $cat->name }} ({{ $cat->courses_count }})
            </button>
        @endforeach
    </div>

    {{-- Course list --}}
    @if ($courses->isEmpty())
        <div class="flex flex-col items-start gap-2 border-y border-line py-16">
            <p class="font-serif text-2xl font-semibold text-ink">Nenhum curso encontrado com esses filtros.</p>
            <p class="text-sm text-muted">Tente ajustar sua busca ou limpar os filtros selecionados.</p>
            <button type="button" wire:click="clearFilters" class="btn-primary mt-3">
                Mostrar todos os cursos
            </button>
        </div>
    @else
        <div class="grid gap-x-12 md:grid-cols-2">
            @foreach ($courses as $course)
                <article wire:key="catalog-course-{{ $course->id }}"
                         class="flex flex-col gap-3 border-t border-line py-6">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-semibold uppercase tracking-[0.14em] text-coral">{{ $course->category?->name }}</span>
                        <span class="badge">{{ $course->level->label() }}</span>
                    </div>

                    <h2 class="font-serif text-2xl font-semibold leading-snug text-ink">
                        <a href="{{ route('courses.show', $course) }}" class="hover:text-coral">
                            {{ $course->title }}
                        </a>
                    </h2>

                    <p class="line-clamp-3 grow text-sm text-muted">{{ $course->summary }}</p>

                    <p class="text-xs text-muted">
                        Instrutor: <span class="font-medium text-ink">{{ $course->instructor_name }}</span>
                    </p>

                    <div class="flex items-center justify-between text-xs text-muted">
                        <span>{{ $course->lessons_count }} aulas &middot; {{ $course->estimated_hours }}h</span>
                        <a href="{{ route('courses.show', $course) }}" class="font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4 hover:text-coral">
                            Acessar curso &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $courses->links() }}
        </div>
    @endif
</div>
