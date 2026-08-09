<x-layouts.public title="Publications">
    <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Publications</h1>

    <form method="GET" action="{{ route('publications.index') }}" class="mt-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="type" class="block text-sm text-neutral-600">Type</label>
            <select id="type" name="type" class="mt-1 rounded border border-neutral-300 py-1.5 pl-2 pr-8 text-sm">
                <option value="">All types</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>
                        {{ $type->getLabel() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="year" class="block text-sm text-neutral-600">Year</label>
            <select id="year" name="year" class="mt-1 rounded border border-neutral-300 py-1.5 pl-2 pr-8 text-sm">
                <option value="">All years</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="search" class="block text-sm text-neutral-600">Search title</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                class="mt-1 rounded border border-neutral-300 px-2 py-1.5 text-sm"
            >
        </div>

        <button type="submit" class="rounded border border-neutral-900 bg-neutral-900 px-4 py-1.5 text-sm text-white">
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
