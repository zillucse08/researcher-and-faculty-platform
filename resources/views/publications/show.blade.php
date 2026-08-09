<x-layouts.public
    :title="$publication->meta_title ?: $publication->title"
    :description="$publication->meta_description ?: $publication->abstract"
    type="article"
>
    <x-structured-data :schema="$publicationSchema" />

    <a href="{{ route('publications.index') }}" class="text-sm text-neutral-500 underline">
        &larr; All publications
    </a>

    <article class="mt-6">
        <p class="text-sm text-neutral-500">{{ $publication->publication_type->getLabel() }}</p>

        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900">
            {{ $publication->title }}
        </h1>

        @if ($publication->authorNamesList())
            <p class="mt-2 text-neutral-700">{{ $publication->authorNamesList() }}</p>
        @endif

        <p class="mt-2 text-sm text-neutral-600">
            @if ($publication->journal_name)
                {{ $publication->journal_name }}
            @endif
            @if ($publication->conference_name)
                {{ $publication->conference_name }}
            @endif
            @if ($publication->volume)
                &middot; Vol. {{ $publication->volume }}
            @endif
            @if ($publication->issue)
                &middot; No. {{ $publication->issue }}
            @endif
            @if ($publication->pages)
                &middot; pp. {{ $publication->pages }}
            @endif
            @if ($publication->publication_year)
                &middot; {{ $publication->publication_year }}
            @endif
        </p>

        <div class="mt-4 flex flex-wrap gap-4 text-sm">
            @if ($publication->doi)
                <a href="https://doi.org/{{ $publication->doi }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                    DOI: {{ $publication->doi }}
                </a>
            @endif
            @if ($publication->pdf)
                <a href="{{ $publication->pdf->url }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                    Download PDF
                </a>
            @endif
            @if ($publication->external_url)
                <a href="{{ $publication->external_url }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                    External link
                </a>
            @endif
        </div>

        @if ($publication->abstract)
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Abstract</h2>
                <p class="mt-2 leading-relaxed text-neutral-800">{{ $publication->abstract }}</p>
            </section>
        @endif

        @if ($publication->citation_text)
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Citation</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-700">{{ $publication->citation_text }}</p>
            </section>
        @endif

        @if ($publication->researchProjects->isNotEmpty())
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Related research projects</h2>
                <ul class="mt-2 list-inside list-disc text-sm text-neutral-700">
                    @foreach ($publication->researchProjects as $project)
                        <li>{{ $project->title }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</x-layouts.public>
