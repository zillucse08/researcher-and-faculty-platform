<x-layouts.public title="CV">
    <div class="flex items-baseline justify-between">
        <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">Curriculum Vitae</h1>

        @if ($person?->cv)
            <a
                href="{{ $person->cv->url }}"
                download
                class="rounded-md border border-accent bg-accent px-4 py-1.5 text-sm font-medium text-white hover:bg-accent-hover"
            >
                Download CV
            </a>
        @endif
    </div>

    @if (! $person?->cv)
        <p class="mt-8 text-neutral-500">No CV has been published yet.</p>
    @else
        <div class="mt-8 overflow-hidden rounded border border-neutral-200">
            <iframe
                src="{{ $person->cv->url }}"
                title="Curriculum Vitae"
                class="h-[80vh] w-full"
            ></iframe>
        </div>
    @endif
</x-layouts.public>
