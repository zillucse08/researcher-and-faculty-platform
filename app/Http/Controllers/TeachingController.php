<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;

class TeachingController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        $courses = $person
            ? $person->courses()->ordered()->get()
            : collect();

        return view('teaching.index', [
            'currentCourses' => $courses->where('is_current', true)->values(),
            'previousCourses' => $courses->where('is_current', false)->values(),
        ]);
    }
}
