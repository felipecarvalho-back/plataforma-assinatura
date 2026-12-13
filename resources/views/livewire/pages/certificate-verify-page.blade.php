<div class="max-w-5xl w-full mx-auto px-page-margin py-section flex flex-col gap-gutter-xl">
    {{-- Top Bar (Hidden on Print) --}}
    <div class="no-print flex flex-wrap items-center justify-between gap-gutter-md border-b border-border-subtle pb-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="inline-flex items-center px-gutter-sm py-1 bg-success-container text-on-success-container border border-success font-mono text-label-sm uppercase">
                Certificado Autêntico Verificado
            </span>
            <span class="font-mono text-mono-md text-on-surface-variant">{{ $certificate->code }}</span>
        </div>

        <div class="flex items-center gap-gutter-sm">
            @if ($certificate->course)
                <a href="{{ route('courses.show', $certificate->course) }}"
                   class="inline-flex items-center justify-center px-gutter-md py-2 bg-surface-container-lowest text-on-surface rounded-none border border-on-surface font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                    Ver curso
                </a>
            @endif
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2 bg-primary text-on-primary rounded-none border border-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">print</span>
                <span>Imprimir / Salvar PDF</span>
            </button>
        </div>
    </div>

    {{-- Printable Editorial Certificate Frame --}}
    <article class="bg-surface-container-lowest border-2 border-on-surface p-gutter-lg sm:p-gutter-xl">
        <div class="border border-border-subtle p-gutter-lg sm:p-section flex flex-col justify-between gap-section">
            <header class="flex items-center justify-between gap-gutter-md border-b border-border-subtle pb-gutter-lg">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-3.5 h-3.5 bg-primary inline-block" aria-hidden="true"></span>
                    <span class="font-headline text-headline-md text-on-surface">DevStream</span>
                </div>
                <span class="font-mono text-label-sm text-primary uppercase">Certificado de Conclusão Técnica</span>
            </header>

            <div class="flex flex-col gap-gutter-md py-gutter-md">
                <span class="font-mono text-label-sm text-on-surface-variant uppercase">Certificamos que</span>
                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface">
                    {{ $certificate->user?->name }}
                </h1>
                <p class="font-body text-body-lg text-on-surface-variant max-w-2xl">
                    concluiu integralmente, com aproveitamento de 100% das aulas práticas e teóricas, a formação técnica:
                </p>
                <h2 class="font-headline text-headline-lg text-primary">
                    {{ $certificate->course?->title }}
                </h2>
                @if ($certificate->course?->category)
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">
                        Trilha: {{ $certificate->course->category->name }} · Instrutor: {{ $certificate->course->instructor_name }}
                    </span>
                @endif
            </div>

            <footer class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg border-t border-border-subtle pt-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Carga horária</span>
                    <span class="font-mono text-mono-md text-on-surface tabular-nums">{{ $certificate->workload_hours }} horas</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Data de emissão</span>
                    <span class="font-mono text-mono-md text-on-surface tabular-nums">{{ $certificate->issued_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-on-surface-variant uppercase">Código de validação</span>
                    <span class="font-mono text-mono-md text-primary">{{ $certificate->code }}</span>
                </div>
            </footer>
        </div>
    </article>
</div>
