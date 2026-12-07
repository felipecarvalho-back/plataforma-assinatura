<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-400">Catálogo de Tecnologia</p>
            <h1 class="mt-1 text-3xl font-bold text-white">Cursos &amp; Trilhas</h1>
            <p class="mt-2 text-sm text-zinc-400">
                Filtre por trilha, nível ou palavra-chave. A primeira aula de cada curso tem prévia gratuita.
            </p>
        </div>

        @if ($search !== '' || $category !== '' || $level !== '')
            <button type="button"
                    wire:click="clearFilters"
                    class="self-start rounded-lg border border-zinc-700 bg-zinc-900 px-3.5 py-2 text-xs font-medium text-zinc-300 hover:bg-zinc-800 transition cursor-pointer">
                Limpar filtros
            </button>
        @endif
    </div>

    {{-- Search & Level Filter --}}
    <div class="mb-6 grid gap-4 md:grid-cols-12">
        <div class="md:col-span-8">
            <input type="search"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Buscar por curso, tecnologia ou instrutor..."
                   class="w-full rounded-xl border border-zinc-800 bg-zinc-900/90 px-4 py-3 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:outline-none">
        </div>
        <div class="md:col-span-4">
            <select wire:model.live="level"
                    class="w-full rounded-xl border border-zinc-800 bg-zinc-900/90 px-4 py-3 text-sm text-white focus:border-indigo-500 focus:outline-none">
                <option value="">Todos os níveis</option>
                @foreach ($levels as $courseLevel)
                    <option wire:key="level-{{ $courseLevel->value }}" value="{{ $courseLevel->value }}">
                        {{ $courseLevel->label() }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Category Pills --}}
    <div class="mb-10 flex flex-wrap gap-2">
        <button type="button"
                wire:click="selectCategory('')"
                class="rounded-full px-3.5 py-1.5 text-xs font-medium transition cursor-pointer {{ $category === '' ? 'bg-indigo-600 text-white' : 'border border-zinc-800 bg-zinc-900 text-zinc-400 hover:text-white' }}">
            Todas as trilhas
        </button>
        @foreach ($categories as $cat)
            <button type="button"
                    wire:key="cat-pill-{{ $cat->id }}"
                    wire:click="selectCategory('{{ $cat->slug }}')"
                    class="rounded-full px-3.5 py-1.5 text-xs font-medium transition cursor-pointer {{ $category === $cat->slug ? 'bg-indigo-600 text-white' : 'border border-zinc-800 bg-zinc-900 text-zinc-400 hover:text-white' }}">
                {{ $cat->name }} ({{ $cat->courses_count }})
            </button>
        @endforeach
    </div>

    {{-- Course Grid --}}
    @if ($courses->isEmpty())
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/50 p-12 text-center">
            <p class="text-base font-medium text-white">Nenhum curso encontrado com esses filtros.</p>
            <p class="mt-1 text-sm text-zinc-400">Tente ajustar sua busca ou limpar os filtros selecionados.</p>
            <button type="button"
                    wire:click="clearFilters"
                    class="mt-5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">
                Mostrar todos os cursos
            </button>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
                <article wire:key="catalog-course-{{ $course->id }}"
                         class="flex flex-col rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 hover:border-indigo-500/40 transition">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="rounded-full border border-indigo-500/30 bg-indigo-500/10 px-2.5 py-0.5 text-xs font-medium text-indigo-300">
                            {{ $course->category?->name }}
                        </span>
                        <span class="rounded-md bg-zinc-800 px-2 py-0.5 text-xs text-zinc-300">
                            {{ $course->level->label() }}
                        </span>
                    </div>

                    <h2 class="text-lg font-semibold text-white leading-snug">
                        <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-300 transition">
                            {{ $course->title }}
                        </a>
                    </h2>

                    <p class="mt-2 text-sm text-zinc-400 line-clamp-3 grow">
                        {{ $course->summary }}
                    </p>

                    <div class="mt-5 text-xs text-zinc-500">
                        Instrutor: <span class="text-zinc-300">{{ $course->instructor_name }}</span>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-zinc-800 pt-4 text-xs text-zinc-400">
                        <span>{{ $course->lessons_count }} aulas &middot; {{ $course->estimated_hours }}h</span>
                        <a href="{{ route('courses.show', $course) }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition">
                            Acessar curso &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    @endif
</div>
