<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;

class CvController extends Controller
{
    public function show(): View
    {
        return view('cv', [
            'person' => Person::owner(),
        ]);
    }
}
