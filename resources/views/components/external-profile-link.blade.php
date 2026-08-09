@props(['profile'])

<a
    href="{{ $profile->url }}"
    target="_blank"
    rel="noopener"
    class="text-sm text-neutral-600 underline hover:text-neutral-900"
>
    {{ $profile->label ?: $profile->platform->getLabel() }}
</a>
