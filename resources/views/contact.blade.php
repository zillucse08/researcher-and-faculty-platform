<x-layouts.public title="Contact" description="Get in touch for research collaboration, speaking invitations, or general inquiries.">
    <div class="grid gap-12 lg:grid-cols-2 lg:items-start">
        <div>
            <p class="flex items-center gap-2 text-sm font-medium uppercase tracking-wide text-accent">
                <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                Get In Touch
            </p>

            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900 sm:text-4xl">
                Let's Get in Touch
            </h1>

            <p class="mt-4 max-w-md leading-relaxed text-neutral-600">
                Have a question about my research, a potential collaboration, or a speaking invitation?
                I'd love to hear from you.
            </p>

            <div class="mt-8 space-y-4">
                @if ($person?->email)
                    <div class="flex items-center gap-3 text-sm text-neutral-700">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent/10 text-accent">
                            <x-heroicon-o-envelope class="h-4 w-4" />
                        </span>
                        <a href="mailto:{{ $person->email }}" class="hover:text-accent">{{ $person->email }}</a>
                    </div>
                @endif

                @if ($person?->phone)
                    <div class="flex items-center gap-3 text-sm text-neutral-700">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent/10 text-accent">
                            <x-heroicon-o-phone class="h-4 w-4" />
                        </span>
                        <a href="tel:{{ $person->phone }}" class="hover:text-accent">{{ $person->phone }}</a>
                    </div>
                @endif

                @if ($person?->office_location)
                    <div class="flex items-center gap-3 text-sm text-neutral-700">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent/10 text-accent">
                            <x-heroicon-o-map-pin class="h-4 w-4" />
                        </span>
                        {{ $person->office_location }}
                    </div>
                @endif
            </div>

            @if ($externalProfiles->isNotEmpty())
                <div class="mt-8 flex flex-wrap gap-3">
                    @foreach ($externalProfiles as $profile)
                        <a
                            href="{{ $profile->url }}"
                            target="_blank"
                            rel="noopener"
                            title="{{ $profile->label ?: $profile->platform->getLabel() }}"
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-accent text-white hover:bg-accent-hover"
                        >
                            <x-heroicon-o-link class="h-4 w-4" />
                            <span class="sr-only">{{ $profile->label ?: $profile->platform->getLabel() }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm sm:p-8">
            @if (session('status') === 'sent')
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    Thank you — your message has been sent.
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf

                {{-- Honeypot: hidden from real visitors via CSS, bots tend to fill every field. --}}
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="sr-only">Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Your Name"
                            value="{{ old('name') }}"
                            required
                            class="w-full rounded-md border border-neutral-300 px-3 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
                        >
                    </div>

                    <div>
                        <label for="email" class="sr-only">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Your Email"
                            value="{{ old('email') }}"
                            required
                            class="w-full rounded-md border border-neutral-300 px-3 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
                        >
                    </div>
                </div>

                <div>
                    <label for="subject" class="sr-only">Subject</label>
                    <div class="relative">
                        <select
                            id="subject"
                            name="subject"
                            class="w-full appearance-none rounded-md border border-neutral-300 bg-white px-3 py-2.5 text-sm text-neutral-900 focus:border-accent"
                        >
                            <option value="">Select a subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->value }}" @selected(old('subject') === $subject->value)>
                                    {{ $subject->getLabel() }}
                                </option>
                            @endforeach
                        </select>
                        <x-chevron-down class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-500" />
                    </div>
                </div>

                <div>
                    <label for="message" class="sr-only">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Your Message"
                        required
                        class="w-full rounded-md border border-neutral-300 px-3 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
                    >{{ old('message') }}</textarea>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-md bg-accent px-5 py-2.5 text-sm font-medium text-white hover:bg-accent-hover"
                >
                    Send Message
                    <x-heroicon-s-paper-airplane class="h-4 w-4 -rotate-45" />
                </button>
            </form>
        </div>
    </div>
</x-layouts.public>
