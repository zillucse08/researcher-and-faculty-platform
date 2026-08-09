@php
    $person = \App\Models\Person::owner();
    $externalProfiles = $person ? $person->externalProfiles()->visible()->ordered()->get() : collect();
    $footerText = \App\Models\SiteSetting::get('footer_text');
    $siteName = \App\Models\SiteSetting::get('site_title') ?: config('app.name');

    $quickLinks = [
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Research', 'route' => 'research.index'],
        ['label' => 'Publications', 'route' => 'publications.index'],
        ['label' => 'News', 'route' => 'news.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<footer id="contact-footer" x-data="{}" aria-label="Site footer" class="mt-16 border-t border-neutral-200 bg-neutral-50/70">
    <div class="mx-auto max-w-7xl px-6 py-14 sm:py-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-center lg:gap-16">
            <div>
                <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-neutral-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                    Get in touch
                </p>
                <h2 class="mt-4 max-w-lg text-3xl font-semibold tracking-tight text-neutral-950 sm:text-4xl">
                    Let’s explore ideas and
                    <span class="text-accent">advance knowledge together.</span>
                </h2>
                <p class="mt-5 max-w-md text-sm leading-7 text-neutral-600">
                    Have a research question, collaboration proposal, speaking invitation, or student inquiry? I’d be glad to hear from you.
                </p>

                <ul class="mt-7 space-y-3 text-sm text-neutral-700">
                    @if ($person?->email)
                        <li class="flex items-center gap-3">
                            <x-heroicon-o-envelope class="h-4 w-4 shrink-0 text-accent" />
                            <a href="mailto:{{ $person->email }}" class="hover:text-accent">{{ $person->email }}</a>
                        </li>
                    @endif
                    @if ($person?->phone)
                        <li class="flex items-center gap-3">
                            <x-heroicon-o-phone class="h-4 w-4 shrink-0 text-accent" />
                            <a href="tel:{{ $person->phone }}" class="hover:text-accent">{{ $person->phone }}</a>
                        </li>
                    @endif
                    @if ($person?->office_location)
                        <li class="flex items-start gap-3">
                            <x-heroicon-o-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-accent" />
                            <span>{{ $person->office_location }}</span>
                        </li>
                    @endif
                </ul>

                @if ($externalProfiles->isNotEmpty())
                    <div class="mt-7 flex flex-wrap gap-2">
                        @foreach ($externalProfiles as $profile)
                            <a
                                href="{{ $profile->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="{{ $profile->label ?: $profile->platform->getLabel() }}"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-accent/20 bg-white text-accent hover:border-accent hover:bg-accent hover:text-white"
                            >
                                <x-heroicon-o-link class="h-4 w-4" />
                                <span class="sr-only">{{ $profile->label ?: $profile->platform->getLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <x-contact-form />
        </div>
    </div>

    <div class="border-t border-neutral-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-7 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <a href="{{ route('home') }}" class="shrink-0">
                <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $siteName }}" class="h-9 w-auto lg:h-11">
            </a>

            <nav aria-label="Quick Links">
                <span class="sr-only">Quick Links</span>
                <ul class="flex flex-wrap gap-x-6 gap-y-2">
                    @foreach ($quickLinks as $link)
                        <li><a href="{{ route($link['route']) }}" class="text-sm font-medium text-neutral-600 hover:text-accent">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center justify-between gap-6 text-xs text-neutral-500 lg:justify-end">
                <div>
                    <p>&copy; {{ now()->year }} {{ $person?->display_name ?? $siteName }}</p>
                    @if ($footerText)
                        <p class="mt-1">{{ $footerText }}</p>
                    @endif
                </div>

                <button
                    type="button"
                    @click="window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })"
                    aria-label="Back to top"
                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-neutral-300 text-neutral-500 hover:border-accent hover:text-accent"
                >
                    <x-heroicon-o-arrow-up class="h-4 w-4" />
                </button>
            </div>
        </div>
    </div>
</footer>
