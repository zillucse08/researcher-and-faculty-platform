@props(['award'])

<div>
    <h3 class="font-medium text-neutral-900">{{ $award->title }}</h3>
    <p class="mt-1 text-sm text-neutral-500">
        @if ($award->awarding_organization)
            {{ $award->awarding_organization }}
        @endif
        @if ($award->year)
            &middot; {{ $award->year }}
        @endif
    </p>
</div>
