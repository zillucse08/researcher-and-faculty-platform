<x-layouts.public title="Research">
    <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">Research</h1>

    @if ($researchInterests->isNotEmpty())
        <section class="mt-8">
            <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Research Interests</h2>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                @foreach ($researchInterests as $interest)
                    <x-research-interest :interest="$interest" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProjects->isNotEmpty())
        <section class="mt-12">
            <div class="flex items-baseline justify-between">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Featured Research Projects</h2>
                <a href="{{ route('research.projects.index') }}" class="text-sm text-neutral-600 underline">
                    View all projects
                </a>
            </div>
            <div class="mt-4">
                @foreach ($featuredProjects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
