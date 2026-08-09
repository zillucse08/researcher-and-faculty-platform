@props(['course'])

<div class="py-4 first:pt-0">
    <h3 class="font-medium text-neutral-900">
        {{ $course->title }}
        @if ($course->course_code)
            <span class="text-neutral-500">({{ $course->course_code }})</span>
        @endif
    </h3>

    <p class="mt-1 text-sm text-neutral-500">
        @if ($course->institution)
            {{ $course->institution }}
        @endif
        @if ($course->academic_level)
            &middot; {{ $course->academic_level }}
        @endif
        @if ($course->semester || $course->year)
            &middot; {{ trim(($course->semester ?? '').' '.($course->year ?? '')) }}
        @endif
    </p>

    @if ($course->description)
        <p class="mt-2 text-sm text-neutral-700">{{ $course->description }}</p>
    @endif

    @if ($course->resource_url)
        <a href="{{ $course->resource_url }}" class="mt-2 inline-block text-sm text-neutral-700 underline" target="_blank" rel="noopener">
            Course resources
        </a>
    @endif
</div>
