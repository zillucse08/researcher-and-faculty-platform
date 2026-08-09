@props(['post'])

<article class="border-b border-neutral-200 py-6 first:pt-0 last:border-b-0">
    <p class="text-sm text-neutral-500">
        {{ $post->published_at?->format('F j, Y') }}
        @if ($post->news_type)
            &middot; {{ $post->news_type }}
        @endif
    </p>

    <h3 class="mt-1 text-lg font-medium text-neutral-900">
        <a href="{{ route('news.show', $post) }}" class="hover:underline">
            {{ $post->title }}
        </a>
    </h3>

    @if ($post->excerpt)
        <p class="mt-2 text-neutral-700">{{ $post->excerpt }}</p>
    @endif
</article>
