@php
    $person = \App\Models\Person::owner();
    $externalProfiles = $person ? $person->externalProfiles()->visible()->ordered()->get() : collect();
    $footerText = \App\Models\SiteSetting::get('footer_text');
    $siteName = \App\Models\SiteSetting::get('site_title') ?: config('app.name');
@endphp

<footer class="border-t border-neutral-200">
    <div class="mx-auto max-w-5xl px-6 py-8 text-sm text-neutral-500">
        @if ($person && ($person->email || $externalProfiles->isNotEmpty()))
            <div class="mb-4 flex flex-wrap items-center gap-x-4 gap-y-2">
                @if ($person->email)
                    <a href="mailto:{{ $person->email }}" class="text-neutral-600 hover:text-neutral-900">
                        {{ $person->email }}
                    </a>
                @endif

                @foreach ($externalProfiles as $profile)
                    <x-external-profile-link :profile="$profile" />
                @endforeach
            </div>
        @endif

        <p>&copy; {{ now()->year }} {{ $person?->display_name ?? $siteName }}</p>

        @if ($footerText)
            <p class="mt-1">{{ $footerText }}</p>
        @endif
    </div>
</footer>
