<x-layouts.public title="About">
    <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">About</h1>

    @if (! $person)
        <p class="mt-8 text-neutral-500">This site profile has not been configured yet.</p>
    @else
        @if ($person->biography)
            <section class="mt-8">
                <div class="prose prose-neutral max-w-none leading-relaxed text-neutral-800">
                    {!! nl2br(e($person->biography)) !!}
                </div>
            </section>
        @endif

        @if ($currentAffiliations->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Current Affiliations</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($currentAffiliations as $affiliation)
                        <x-affiliation :affiliation="$affiliation" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($educations->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Education</h2>
                <div class="mt-4 divide-y divide-neutral-200">
                    @foreach ($educations as $education)
                        <div class="py-4 first:pt-0">
                            <h3 class="font-medium text-neutral-900">
                                {{ $education->degree }}
                                @if ($education->field_of_study)
                                    &middot; {{ $education->field_of_study }}
                                @endif
                            </h3>
                            <p class="mt-1 text-sm text-neutral-500">
                                {{ $education->institution }}
                                @if ($education->start_year || $education->end_year)
                                    &middot; {{ $education->start_year }}@if($education->end_year)–{{ $education->end_year }}@endif
                                @endif
                            </p>
                            @if ($education->thesis_title)
                                <p class="mt-1 text-sm text-neutral-600">Thesis: {{ $education->thesis_title }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($experiences->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-sm font-medium uppercase tracking-wide text-neutral-500">Experience</h2>
                <div class="mt-4 divide-y divide-neutral-200">
                    @foreach ($experiences as $experience)
                        <div class="py-4 first:pt-0">
                            <h3 class="font-medium text-neutral-900">{{ $experience->job_title }}</h3>
                            <p class="mt-1 text-sm text-neutral-500">
                                {{ $experience->organization }}
                                @if ($experience->start_date)
                                    &middot; {{ $experience->start_date->format('Y') }}–{{ $experience->is_current ? 'Present' : $experience->end_date?->format('Y') }}
                                @endif
                            </p>
                            @if ($experience->description)
                                <p class="mt-2 text-sm text-neutral-700">{{ $experience->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</x-layouts.public>
