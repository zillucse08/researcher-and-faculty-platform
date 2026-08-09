@props(['affiliation'])

<p class="text-neutral-700">
    <span class="font-medium">{{ $affiliation->title }}</span>,
    {{ $affiliation->organization }}
    @if ($affiliation->department_or_unit)
        <span class="text-neutral-500">({{ $affiliation->department_or_unit }})</span>
    @endif
</p>
