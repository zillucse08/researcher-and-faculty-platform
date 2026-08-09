<?php

namespace App\Http\Controllers;

use App\Enums\ContactSubject;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        return view('contact', [
            'subjects' => ContactSubject::cases(),
            'person' => $person,
            'externalProfiles' => $person ? $person->externalProfiles()->visible()->ordered()->get() : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot: a real visitor never fills this hidden field in; a bot
        // filling every field will. Pretend to succeed either way so the
        // bot doesn't learn anything from the response.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('status', 'sent');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', Rule::enum(ContactSubject::class)],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create([
            ...$data,
            'ip_address' => $request->ip(),
        ]);

        $person = Person::owner();

        if ($person?->email) {
            Mail::to($person->email)->send(new ContactMessageReceived($contactMessage));
        }

        return redirect()->route('contact')->with('status', 'sent');
    }
}
