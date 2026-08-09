<x-layouts.public title="Research Projects">
    <a href="{{ route('research.index') }}" class="text-sm text-neutral-500 underline">
        &larr; Research
    </a>

    <h1 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-900">Research Projects</h1>

    <div class="mt-8">
        @forelse ($projects as $project)
            <x-project-card :project="$project" />
        @empty
            <p class="text-neutral-500">No research projects have been published yet.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $projects->links() }}
    </div>
</x-layouts.public>
