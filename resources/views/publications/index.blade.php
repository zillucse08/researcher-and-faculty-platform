<x-layouts.public title="Publications">
    <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">Publications</h1>

    <form method="GET" action="{{ route('publications.index') }}" class="mt-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="type" class="block text-sm text-neutral-600">Type</label>
            <div class="relative mt-1">
                <select
                    id="type"
                    name="type"
                    class="w-full appearance-none rounded-md border border-neutral-300 bg-white py-1.5 pl-3 pr-9 text-sm text-neutral-900 focus:border-accent"
                >
                    <option value="">All types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>
                            {{ $type->getLabel() }}
                        </option>
                    @endforeach
                </select>
                <x-chevron-down class="pointer-events-none absolute right-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-500" />
            </div>
        </div>

        <div>
            <label for="year" class="block text-sm text-neutral-600">Year</label>
            <div class="relative mt-1">
                <select
                    id="year"
                    name="year"
                    class="w-full appearance-none rounded-md border border-neutral-300 bg-white py-1.5 pl-3 pr-9 text-sm text-neutral-900 focus:border-accent"
                >
                    <option value="">All years</option>
                    @foreach ($availableYears as $year)
                        <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
                <x-chevron-down class="pointer-events-none absolute right-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-500" />
            </div>
        </div>

        <div>
            <label for="search" class="block text-sm text-neutral-600">Search title</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                class="mt-1 rounded-md border border-neutral-300 px-3 py-1.5 text-sm text-neutral-900 focus:border-accent"
            >
        </div>

        <button type="submit" class="rounded-md border border-accent bg-accent px-4 py-1.5 text-sm font-medium text-white hover:bg-accent-hover">
            Apply filters
        </button>

        @if (array_filter($filters))
            <a href="{{ route('publications.index') }}" class="text-sm text-neutral-500 underline">
                Clear
            </a>
        @endif
    </form>

    <div class="mt-8">
        @forelse ($publications as $publication)
            <x-publication-item :publication="$publication" />
        @empty
            <p class="text-neutral-500">No publications match these filters.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $publications->links() }}
    </div>
</x-layouts.public>
