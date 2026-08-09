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

<footer class="border-t border-neutral-200">
    <div class="mx-auto max-w-5xl px-6 py-12">
        <div class="grid gap-10 sm:grid-cols-3">
            <div>
                <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $siteName }}" class="h-7 w-auto">
                @if ($person?->headline || $person?->professional_title)
                    <p class="mt-3 text-sm leading-relaxed text-neutral-500">
                        {{ $person->headline ?: $person->professional_title }}
                    </p>
                @endif
            </div>

            <div>
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Quick Links</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-sm text-neutral-600 hover:text-accent">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Contact</h2>
                <ul class="mt-3 space-y-2 text-sm text-neutral-600">
                    @if ($person?->email)
                        <li><a href="mailto:{{ $person->email }}" class="hover:text-accent">{{ $person->email }}</a></li>
                    @endif
                    @if ($person?->office_location)
                        <li>{{ $person->office_location }}</li>
                    @endif
                </ul>

                @if ($externalProfiles->isNotEmpty())
                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2">
                        @foreach ($externalProfiles as $profile)
                            <x-external-profile-link :profile="$profile" />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-neutral-200 pt-6 text-sm text-neutral-500 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p>&copy; {{ now()->year }} {{ $person?->display_name ?? $siteName }}</p>
                @if ($footerText)
                    <p class="mt-1">{{ $footerText }}</p>
                @endif
            </div>

            <a href="#main-content" class="text-neutral-500 hover:text-accent">
                Back to top &uarr;
            </a>
        </div>
    </div>
</footer>
