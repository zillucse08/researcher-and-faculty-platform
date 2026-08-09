@php
    $person = \App\Models\Person::owner();
@endphp

@if ($person)
    <div class="flex items-center gap-3 px-3 py-2.5 border-b border-gray-100 dark:border-white/10">
        <x-filament::avatar
            :src="$person->profilePhoto?->url"
            :alt="$person->display_name"
            size="lg"
        />

        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-gray-950 dark:text-white">
                {{ $person->display_name }}
            </p>

            @if ($person->professional_title)
                <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                    {{ $person->professional_title }}
                </p>
            @endif
        </div>
    </div>
@endif
