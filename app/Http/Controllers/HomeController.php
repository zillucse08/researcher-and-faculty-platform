<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Support\StructuredData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        if (! $person) {
            return view('home', [
                'person' => null,
                'primaryAffiliation' => null,
                'researchInterests' => collect(),
                'featuredPublications' => collect(),
                'featuredProjects' => collect(),
                'featuredAwards' => collect(),
                'latestNews' => collect(),
                'externalProfiles' => collect(),
                'personSchema' => null,
            ]);
        }

        return view('home', [
            'person' => $person,
            'primaryAffiliation' => $person->academicAffiliations()->where('is_primary', true)->first(),
            'researchInterests' => $person->researchInterests()->featured()->ordered()->get(),
            'featuredPublications' => $person->publications()->published()->featured()->ordered()->limit(5)->get(),
            'featuredProjects' => $person->researchProjects()->featured()->ordered()->limit(3)->get(),
            'featuredAwards' => $person->awards()->featured()->ordered()->limit(4)->get(),
            'latestNews' => $person->newsPosts()->published()->orderByDesc('published_at')->limit(3)->get(),
            'externalProfiles' => $person->externalProfiles()->visible()->ordered()->get(),
            'personSchema' => StructuredData::person($person),
        ]);
    }
}
