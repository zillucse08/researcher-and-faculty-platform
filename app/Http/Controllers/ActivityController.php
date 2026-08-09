<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        $activities = $person
            ? $person->professionalActivities()->ordered()->get()
            : collect();

        return view('activities.index', [
            'activities' => $activities,
        ]);
    }
}
