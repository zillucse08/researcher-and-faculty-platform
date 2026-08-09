<x-layouts.public title="News">
    <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">News</h1>

    <div class="mt-8">
        @forelse ($posts as $post)
            <x-news-card :post="$post" />
        @empty
            <p class="text-neutral-500">No news updates have been published yet.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $posts->links() }}
    </div>
</x-layouts.public>
