@props(['publication'])

<article class="border-b border-neutral-200 py-6 first:pt-0 last:border-b-0">
    <div class="flex items-start justify-between gap-4">
        <h3 class="text-lg font-medium text-neutral-900">
            <a href="{{ route('publications.show', $publication) }}" class="hover:underline">
                {{ $publication->title }}
            </a>
        </h3>

        @if ($publication->is_featured)
            <span class="shrink-0 rounded-full border border-neutral-300 px-2 py-0.5 text-xs text-neutral-600">
                Featured
            </span>
        @endif
    </div>

    @if ($publication->authorNamesList())
        <p class="mt-1 text-sm text-neutral-600">{{ $publication->authorNamesList() }}</p>
    @endif

    <p class="mt-1 text-sm text-neutral-500">
        {{ $publication->publication_type->getLabel() }}
        @if ($publication->journal_name)
            &middot; {{ $publication->journal_name }}
        @endif
        @if ($publication->conference_name)
            &middot; {{ $publication->conference_name }}
        @endif
        @if ($publication->publication_year)
            &middot; {{ $publication->publication_year }}
        @endif
    </p>

    <div class="mt-2 flex flex-wrap gap-3 text-sm">
        @if ($publication->doi)
            <a href="https://doi.org/{{ $publication->doi }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                DOI
            </a>
        @endif
        @if ($publication->pdf)
            <a href="{{ $publication->pdf->url }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                PDF
            </a>
        @endif
        @if ($publication->external_url)
            <a href="{{ $publication->external_url }}" class="text-neutral-700 underline" target="_blank" rel="noopener">
                External link
            </a>
        @endif
    </div>
</article>
