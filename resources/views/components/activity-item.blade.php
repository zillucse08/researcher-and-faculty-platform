@props(['activity'])

<div class="py-4 first:pt-0">
    <p class="text-sm text-neutral-500">
        {{ $activity->activity_type->getLabel() }}
        @if ($activity->event_date)
            &middot; {{ $activity->event_date->format('F Y') }}
        @elseif ($activity->start_date)
            &middot; {{ $activity->start_date->format('Y') }}@if ($activity->end_date)–{{ $activity->end_date->format('Y') }}@endif
        @endif
    </p>

    <h3 class="mt-1 font-medium text-neutral-900">{{ $activity->title }}</h3>

    @if ($activity->organization || $activity->role)
        <p class="mt-1 text-sm text-neutral-600">
            {{ trim(($activity->role ?? '').(($activity->role && $activity->organization) ? ', ' : '').($activity->organization ?? '')) }}
        </p>
    @endif

    @if ($activity->description)
        <p class="mt-2 text-sm text-neutral-700">{{ $activity->description }}</p>
    @endif

    @if ($activity->external_url)
        <a href="{{ $activity->external_url }}" class="mt-2 inline-block text-sm text-accent underline" target="_blank" rel="noopener">
            Learn more
        </a>
    @endif
</div>
