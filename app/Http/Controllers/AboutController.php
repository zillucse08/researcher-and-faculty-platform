<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        if (! $person) {
            return view('about', [
                'person' => null,
                'currentAffiliations' => collect(),
                'educations' => collect(),
                'experiences' => collect(),
            ]);
        }

        return view('about', [
            'person' => $person,
            'currentAffiliations' => $person->academicAffiliations()->current()->ordered()->get(),
            'educations' => $person->educations()->ordered()->get(),
            'experiences' => $person->experiences()->ordered()->get(),
        ]);
    }
}
