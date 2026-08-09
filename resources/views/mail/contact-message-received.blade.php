<x-mail::message>
# New Contact Form Message

**From:** {{ $contactMessage->name }} ({{ $contactMessage->email }})

**Subject:** {{ $contactMessage->subject?->getLabel() ?? 'General Inquiry' }}

{{ $contactMessage->message }}

<x-mail::button :url="route('filament.admin.resources.contact-messages.index')">
View in Admin
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
