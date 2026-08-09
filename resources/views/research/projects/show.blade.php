<x-layouts.public :title="$project->meta_title ?: $project->title" :description="$project->meta_description ?: $project->summary">
    <a href="{{ route('research.projects.index') }}" class="text-sm text-neutral-500 underline">
        &larr; All projects
    </a>

    <article class="mt-6">
        <span class="rounded-full border border-neutral-300 px-2 py-0.5 text-xs text-neutral-600">
            {{ $project->status->getLabel() }}
        </span>

        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900">
            {{ $project->title }}
        </h1>

        <p class="mt-2 text-sm text-neutral-600">
            @if ($project->role)
                {{ $project->role }}
            @endif
            @if ($project->institution)
                &middot; {{ $project->institution }}
            @endif
            @if ($project->funding_organization)
                &middot; Funded by {{ $project->funding_organization }}
            @endif
            @if ($project->start_date)
                &middot; {{ $project->start_date->format('Y') }}@if ($project->end_date)–{{ $project->end_date->format('Y') }}@endif
            @endif
        </p>

        @if ($project->description)
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Overview</h2>
                <p class="mt-2 leading-relaxed text-neutral-800">{{ $project->description }}</p>
            </section>
        @endif

        @if ($project->outcomes)
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Outcomes</h2>
                <p class="mt-2 leading-relaxed text-neutral-800">{{ $project->outcomes }}</p>
            </section>
        @endif

        @if ($project->publications->isNotEmpty())
            <section class="mt-8">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Related Publications</h2>
                <ul class="mt-2 space-y-1 text-sm">
                    @foreach ($project->publications as $publication)
                        <li>
                            <a href="{{ route('publications.show', $publication) }}" class="text-neutral-700 underline">
                                {{ $publication->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($project->external_url)
            <div class="mt-8">
                <a href="{{ $project->external_url }}" class="text-sm text-neutral-700 underline" target="_blank" rel="noopener">
                    External link
                </a>
            </div>
        @endif
    </article>
</x-layouts.public>
