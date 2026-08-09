@php
    $subjects = \App\Enums\ContactSubject::cases();
@endphp

<div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-[0_18px_60px_-35px_rgba(15,23,42,0.35)] sm:p-7">
    @if (session('status') === 'sent')
        <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            Thank you — your message has been sent.
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-medium">Please check the form and try again.</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
        @csrf

        <div class="hidden" aria-hidden="true">
            <label for="footer-website">Website</label>
            <input type="text" id="footer-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="footer-name" class="sr-only">Name</label>
                <input
                    type="text"
                    id="footer-name"
                    name="name"
                    placeholder="Your Name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    class="w-full rounded-lg border border-neutral-200 bg-white px-4 py-3 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
                >
            </div>

            <div>
                <label for="footer-email" class="sr-only">Email</label>
                <input
                    type="email"
                    id="footer-email"
                    name="email"
                    placeholder="Your Email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="w-full rounded-lg border border-neutral-200 bg-white px-4 py-3 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
                >
            </div>
        </div>

        <div>
            <label for="footer-subject" class="sr-only">Subject</label>
            <div class="relative">
                <select
                    id="footer-subject"
                    name="subject"
                    class="w-full appearance-none rounded-lg border border-neutral-200 bg-white px-4 py-3 pr-10 text-sm text-neutral-700 focus:border-accent"
                >
                    <option value="">Select a subject</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->value }}" @selected(old('subject') === $subject->value)>
                            {{ $subject->getLabel() }}
                        </option>
                    @endforeach
                </select>
                <x-chevron-down class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
            </div>
        </div>

        <div>
            <label for="footer-message" class="sr-only">Message</label>
            <textarea
                id="footer-message"
                name="message"
                rows="5"
                placeholder="Your Message"
                required
                class="w-full resize-y rounded-lg border border-neutral-200 bg-white px-4 py-3 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-accent"
            >{{ old('message') }}</textarea>
        </div>

        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-accent px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-accent-hover"
        >
            Send Message
            <x-heroicon-s-paper-airplane class="h-4 w-4 -rotate-45" />
        </button>
    </form>
</div>
