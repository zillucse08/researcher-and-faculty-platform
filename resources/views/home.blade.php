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
        @php
            $professionalCredentials = collect(preg_split('/\s*\|\s*/', $person->professional_title ?? ''))
                ->filter()
                ->values();
        @endphp

        {{-- Academic hero --}}
        <section class="relative isolate overflow-hidden rounded-[2rem] border border-neutral-200 bg-gradient-to-br from-white via-white to-blue-50/70 px-6 py-10 shadow-[0_30px_90px_-55px_rgba(37,99,235,0.35)] sm:px-10 sm:py-14 lg:px-14 lg:py-16">
            <div class="pointer-events-none absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full border border-blue-100 bg-blue-50/60"></div>
            <div class="pointer-events-none absolute right-20 top-16 -z-10 h-56 w-56 rounded-full border border-dashed border-blue-200/80"></div>
            <div class="pointer-events-none absolute bottom-8 left-1/2 -z-10 h-px w-1/3 bg-gradient-to-r from-transparent via-blue-200 to-transparent"></div>

            <div class="grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">
                <div>
                    <p class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-accent">
                        <span class="h-0.5 w-8 rounded-full bg-accent"></span>
                        Academic · Researcher · Educator
                    </p>

                    <h1 class="mt-6 max-w-3xl text-4xl font-semibold leading-[1.08] tracking-tight text-neutral-950 sm:text-5xl lg:text-6xl">
                        {{ $person->display_name }}
                    </h1>

                    @if ($person->headline)
                        <p class="mt-5 text-xl font-medium text-neutral-800 sm:text-2xl">
                            {{ $person->headline }}
                        </p>
                    @endif

                    @if ($primaryAffiliation)
                        <div class="mt-3 flex items-start gap-2.5 text-sm leading-relaxed text-neutral-600 sm:text-base">
                            <x-heroicon-o-building-library class="mt-1 h-4 w-4 shrink-0 text-accent" />
                            <div><x-affiliation :affiliation="$primaryAffiliation" /></div>
                        </div>
                    @elseif ($person->department_text)
                        <p class="mt-3 flex items-center gap-2.5 text-sm text-neutral-600 sm:text-base">
                            <x-heroicon-o-building-library class="h-4 w-4 shrink-0 text-accent" />
                            {{ $person->department_text }}
                        </p>
                    @endif

                    @if ($person->short_bio)
                        <p class="mt-6 max-w-2xl text-base leading-8 text-neutral-600 sm:text-lg">
                            {{ \Illuminate\Support\Str::limit($person->short_bio, 280) }}
                        </p>
                    @endif

                    @if ($professionalCredentials->isNotEmpty())
                        <div class="mt-6 flex flex-wrap gap-2" aria-label="Professional credentials and expertise">
                            @foreach ($professionalCredentials as $credential)
                                <span class="rounded-full border border-blue-100 bg-blue-50/70 px-3 py-1.5 text-xs font-medium text-blue-800">
                                    {{ $credential }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('research.index') }}" class="inline-flex items-center gap-2 rounded-full bg-accent px-6 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-accent-hover hover:shadow-md">
                            Explore my research
                            <x-heroicon-o-arrow-right class="h-4 w-4" />
                        </a>
                        <a href="{{ route('publications.index') }}" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-6 py-3 text-sm font-semibold text-neutral-800 transition-all duration-200 hover:-translate-y-0.5 hover:border-accent hover:text-accent hover:shadow-sm">
                            View publications
                        </a>
                        @if ($person->cv)
                            <a href="{{ route('cv.show') }}" class="inline-flex items-center gap-2 px-3 py-3 text-sm font-semibold text-neutral-600 hover:text-accent">
                                <x-heroicon-o-document-arrow-down class="h-4 w-4" />
                                Academic CV
                            </a>
                        @endif
                    </div>

                    @if ($externalProfiles->isNotEmpty())
                        <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-3 border-t border-neutral-200/80 pt-6">
                            <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Academic profiles</span>
                            @foreach ($externalProfiles as $profile)
                                <x-external-profile-link :profile="$profile" />
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="relative mx-auto w-full max-w-md lg:mr-0">
                    <div class="absolute -inset-4 -z-10 rotate-3 rounded-[2rem] border border-blue-100 bg-blue-50/80"></div>
                    <div class="overflow-hidden rounded-[1.75rem] border border-white bg-white p-2 shadow-[0_24px_70px_-30px_rgba(15,23,42,0.45)]">
                        @if ($person->profilePhoto)
                            <img
                                src="{{ $person->profilePhoto->url }}"
                                alt="{{ $person->profilePhoto->alt_text ?: $person->display_name }}"
                                class="aspect-[4/5] w-full rounded-[1.35rem] bg-neutral-100 object-cover object-top"
                            >
                        @else
                            <div class="flex aspect-[4/5] w-full items-center justify-center rounded-[1.35rem] bg-gradient-to-br from-blue-50 to-blue-100 text-7xl font-semibold tracking-tight text-accent/70">
                                {{ collect(preg_split('/\s+/', $person->display_name))->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}
                            </div>
                        @endif
                    </div>

                    <div class="absolute -bottom-5 left-4 right-4 rounded-2xl border border-neutral-200 bg-white/95 px-5 py-4 shadow-lg backdrop-blur sm:left-8 sm:right-8">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-accent">
                                <x-heroicon-o-light-bulb class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-neutral-400">Current focus</p>
                                <p class="mt-0.5 line-clamp-1 text-sm font-medium text-neutral-800">
                                    {{ $researchInterests->first()?->name ?? 'Research, teaching & academic collaboration' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- About overview --}}
        <section class="mt-20 grid gap-12 lg:grid-cols-[1.35fr_0.65fr] lg:gap-20" aria-labelledby="about-heading">
            <div>
                <p class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-accent">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                    About
                </p>
                <h2 id="about-heading" class="mt-4 text-3xl font-semibold tracking-tight text-neutral-950 sm:text-4xl">
                    Academic and professional profile
                </h2>

                <div class="mt-6 max-w-3xl space-y-5 text-base leading-8 text-neutral-600">
                    @if ($person->biography)
                        @foreach (preg_split('/\r?\n\s*\r?\n/', trim($person->biography)) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    @elseif ($person->short_bio)
                        <p>{{ $person->short_bio }}</p>
                    @else
                        <p>
                            Learn more about {{ $person->display_name }}’s academic background, research, teaching, and professional contributions.
                        </p>
                    @endif
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 transition-all duration-200 hover:-translate-y-0.5 hover:border-accent hover:text-accent hover:shadow-sm">
                        Full profile
                        <x-heroicon-o-arrow-right class="h-4 w-4" />
                    </a>
                    @if ($person->cv)
                        <a href="{{ route('cv.show') }}" class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-accent hover:bg-blue-50">
                            <x-heroicon-o-document-arrow-down class="h-4 w-4" />
                            Download CV
                        </a>
                    @endif
                </div>
            </div>

            <aside class="self-start rounded-2xl border border-neutral-200 bg-neutral-50/80 p-6 sm:p-7" aria-label="Profile details">
                <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-neutral-500">At a glance</h3>
                <dl class="mt-5 divide-y divide-neutral-200">
                    @if ($person->headline)
                        <div class="py-4 first:pt-0">
                            <dt class="text-xs font-medium uppercase tracking-wider text-neutral-400">Current role</dt>
                            <dd class="mt-1.5 text-sm font-medium leading-6 text-neutral-800">{{ $person->headline }}</dd>
                        </div>
                    @endif
                    @if ($person->department_text)
                        <div class="py-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-neutral-400">Department / field</dt>
                            <dd class="mt-1.5 text-sm font-medium leading-6 text-neutral-800">{{ $person->department_text }}</dd>
                        </div>
                    @endif
                    @if ($person->office_location)
                        <div class="py-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-neutral-400">Location</dt>
                            <dd class="mt-1.5 flex items-start gap-2 text-sm leading-6 text-neutral-700">
                                <x-heroicon-o-map-pin class="mt-1 h-4 w-4 shrink-0 text-accent" />
                                {{ $person->office_location }}
                            </dd>
                        </div>
                    @endif
                    @if ($person->website_url)
                        <div class="py-4 last:pb-0">
                            <dt class="text-xs font-medium uppercase tracking-wider text-neutral-400">Professional website</dt>
                            <dd class="mt-1.5">
                                <a href="{{ $person->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 break-all text-sm font-medium text-accent hover:text-accent-hover">
                                    {{ preg_replace('#^https?://(www\.)?#', '', rtrim($person->website_url, '/')) }}
                                    <x-heroicon-o-arrow-top-right-on-square class="h-3.5 w-3.5 shrink-0" />
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </aside>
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
