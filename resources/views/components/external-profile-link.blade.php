@props(['profile'])

<a
    href="{{ $profile->url }}"
    target="_blank"
    rel="noopener"
    class="text-sm text-accent underline hover:text-accent-hover"
>
    {{ $profile->label ?: $profile->platform->getLabel() }}
</a>
