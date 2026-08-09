@props(['project'])

<article class="-mx-3 border-b border-neutral-200 px-3 py-6 transition-colors first:pt-0 last:border-b-0 hover:bg-neutral-50">
    <div class="flex items-start justify-between gap-4">
        <h3 class="text-lg font-medium text-neutral-900">
            <a href="{{ route('research.projects.show', $project) }}" class="hover:text-accent hover:underline">
                {{ $project->title }}
            </a>
        </h3>

        <span class="shrink-0 rounded-full border border-neutral-300 px-2 py-0.5 text-xs text-neutral-600">
            {{ $project->status->getLabel() }}
        </span>
    </div>

    <p class="mt-1 text-sm text-neutral-500">
        @if ($project->role)
            {{ $project->role }}
        @endif
        @if ($project->institution)
            &middot; {{ $project->institution }}
        @endif
        @if ($project->start_date)
            &middot; {{ $project->start_date->format('Y') }}@if ($project->end_date)–{{ $project->end_date->format('Y') }}@endif
        @endif
    </p>

    @if ($project->summary)
        <p class="mt-2 text-neutral-700">{{ $project->summary }}</p>
    @endif
</article>
