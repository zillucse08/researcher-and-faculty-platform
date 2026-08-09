@props(['interest'])

<div>
    <h3 class="font-medium text-neutral-900">{{ $interest->name }}</h3>
    @if ($interest->summary)
        <p class="mt-1 text-sm text-neutral-600">{{ $interest->summary }}</p>
    @endif
</div>
