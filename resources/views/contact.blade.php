<x-layouts.public title="Contact" description="Get in touch for research collaboration, speaking invitations, or general inquiries.">
    <h1 class="text-3xl font-semibold tracking-tight text-neutral-900">Contact</h1>
    <p class="mt-3 max-w-xl leading-relaxed text-neutral-600">
        Have a question about my research, a potential collaboration, or a speaking invitation?
        Send a message below and I'll get back to you.
    </p>

    @if (session('status') === 'sent')
        <div class="mt-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            Thank you — your message has been sent.
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" class="mt-8 max-w-2xl space-y-5">
        @csrf

        {{-- Honeypot: hidden from real visitors via CSS, bots tend to fill every field. --}}
        <div class="hidden" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm text-neutral-600">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2 text-sm text-neutral-900 focus:border-accent"
                >
            </div>

            <div>
                <label for="email" class="block text-sm text-neutral-600">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2 text-sm text-neutral-900 focus:border-accent"
                >
            </div>
        </div>

        <div>
            <label for="subject" class="block text-sm text-neutral-600">Subject</label>
            <div class="relative mt-1">
                <select
                    id="subject"
                    name="subject"
                    class="w-full appearance-none rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 focus:border-accent"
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
            <label for="message" class="block text-sm text-neutral-600">Message</label>
            <textarea
                id="message"
                name="message"
                rows="6"
                required
                class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2 text-sm text-neutral-900 focus:border-accent"
            >{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="rounded-md border border-accent bg-accent px-5 py-2 text-sm font-medium text-white hover:bg-accent-hover">
            Send Message
        </button>
    </form>
</x-layouts.public>
