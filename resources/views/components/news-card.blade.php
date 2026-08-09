@props(['post'])

<article class="-mx-3 flex gap-4 border-b border-neutral-200 px-3 py-6 transition-colors first:pt-0 last:border-b-0 hover:bg-neutral-50">
    @if ($post->featuredImage)
        <img
            src="{{ $post->featuredImage->url }}"
            alt="{{ $post->featuredImage->alt_text ?: $post->title }}"
            class="h-20 w-28 shrink-0 rounded-md object-cover"
        >
    @endif

    <div class="min-w-0">
        <p class="text-sm text-neutral-500">
            {{ $post->published_at?->format('F j, Y') }}
            @if ($post->news_type)
                &middot; {{ $post->news_type }}
            @endif
        </p>

        <h3 class="mt-1 text-lg font-medium text-neutral-900">
            <a href="{{ route('news.show', $post) }}" class="hover:text-accent hover:underline">
                {{ $post->title }}
            </a>
        </h3>

        @if ($post->excerpt)
            <p class="mt-2 text-neutral-700">{{ $post->excerpt }}</p>
        @endif
    </div>
</article>
