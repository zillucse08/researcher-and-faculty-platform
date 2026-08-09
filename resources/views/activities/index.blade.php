<x-layouts.public title="Professional Activities">
    <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Professional Activities</h1>

    <div class="mt-8 divide-y divide-neutral-200">
        @forelse ($activities as $activity)
            <x-activity-item :activity="$activity" />
        @empty
            <p class="text-neutral-500">No professional activities have been published yet.</p>
        @endforelse
    </div>
</x-layouts.public>
