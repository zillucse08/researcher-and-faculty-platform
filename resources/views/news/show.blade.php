<x-layouts.public
    :title="$post->meta_title ?: $post->title"
    :description="$post->meta_description ?: $post->excerpt"
    :image="$post->featuredImage?->url"
    type="article"
>
    <x-structured-data :schema="$newsSchema" />

    <a href="{{ route('news.index') }}" class="text-sm text-neutral-500 underline">
        &larr; All news
    </a>

    <article class="mt-6">
        <p class="text-sm text-neutral-500">
            {{ $post->published_at?->format('F j, Y') }}
            @if ($post->news_type)
                &middot; {{ $post->news_type }}
            @endif
        </p>

        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-neutral-900">
            {{ $post->title }}
        </h1>

        @if ($post->featuredImage)
            <img
                src="{{ $post->featuredImage->url }}"
                alt="{{ $post->featuredImage->alt_text ?: $post->title }}"
                class="mt-6 aspect-[16/9] w-full rounded-md object-cover"
            >
        @endif

        <div class="prose prose-neutral mt-6 max-w-none">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>
</x-layouts.public>
