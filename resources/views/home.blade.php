<x-layouts.public
    :description="$person?->headline ?: $person?->short_bio"
    :image="$person?->profilePhoto?->url"
>
    @if ($personSchema)
        <x-structured-data :schema="$personSchema" />
    @endif

    @if (! $person)
        <div class="max-w-2xl">
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">
                {{ config('app.name') }}
            </h1>
            <p class="mt-4 text-neutral-600">
                This site profile has not been configured yet.
            </p>
        </div>
    @else
        {{-- Hero --}}
        <section class="flex flex-col gap-8 sm:flex-row sm:items-start">
            @if ($person->profilePhoto)
                <img
                    src="{{ $person->profilePhoto->url }}"
                    alt="{{ $person->profilePhoto->alt_text ?: $person->display_name }}"
                    class="h-36 w-36 shrink-0 rounded-full object-cover"
                >
            @endif

            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-neutral-900 sm:text-4xl">
                    {{ $person->display_name }}
                </h1>

                @if ($person->professional_title)
                    <p class="mt-2 text-lg text-neutral-700">{{ $person->professional_title }}</p>
                @endif

                @if ($primaryAffiliation)
                    <div class="mt-1">
                        <x-affiliation :affiliation="$primaryAffiliation" />
                    </div>
                @endif

                @if ($person->headline)
                    <p class="mt-3 leading-relaxed text-neutral-600">{{ $person->headline }}</p>
                @endif

                <div class="mt-4 flex flex-wrap gap-4">
                    @if ($person->cv)
                        <a href="{{ route('cv.show') }}" class="text-sm font-medium text-accent underline">
                            View CV
                        </a>
                    @endif

                    @foreach ($externalProfiles as $profile)
                        <x-external-profile-link :profile="$profile" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Research Overview --}}
        @if ($researchInterests->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Research Interests</h2>
                <div class="mt-4 grid gap-6 sm:grid-cols-2">
                    @foreach ($researchInterests as $interest)
                        <x-research-interest :interest="$interest" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Featured Publications --}}
        @if ($featuredPublications->isNotEmpty())
            <section class="mt-16">
                <div class="flex items-baseline justify-between">
                    <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Featured Publications</h2>
                    <a href="{{ route('publications.index') }}" class="text-sm text-neutral-600 underline">
                        View all publications
                    </a>
                </div>
                <div class="mt-4">
                    @foreach ($featuredPublications as $publication)
                        <x-publication-item :publication="$publication" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Featured Research Projects --}}
        @if ($featuredProjects->isNotEmpty())
            <section class="mt-16">
                <div class="flex items-baseline justify-between">
                    <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Featured Research Projects</h2>
                    <a href="{{ route('research.projects.index') }}" class="text-sm text-neutral-600 underline">
                        View all projects
                    </a>
                </div>
                <div class="mt-4">
                    @foreach ($featuredProjects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Academic Highlights --}}
        @if ($featuredAwards->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Academic Highlights</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($featuredAwards as $award)
                        <x-award-item :award="$award" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Latest News --}}
        @if ($latestNews->isNotEmpty())
            <section class="mt-16">
                <div class="flex items-baseline justify-between">
                    <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Latest News</h2>
                    <a href="{{ route('news.index') }}" class="text-sm text-neutral-600 underline">
                        View all news
                    </a>
                </div>
                <div class="mt-4">
                    @foreach ($latestNews as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Contact --}}
        <section class="mt-16 border-t border-neutral-200 pt-8">
            <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Contact</h2>
            <div class="mt-4 space-y-1 text-sm text-neutral-700">
                @if ($person->email)
                    <p>{{ $person->email }}</p>
                @endif
                @if ($person->office_location)
                    <p>{{ $person->office_location }}</p>
                @endif
                @if ($person->department_text)
                    <p>{{ $person->department_text }}</p>
                @endif
            </div>
        </section>
    @endif
</x-layouts.public>
