<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\ResearchProject;
use Illuminate\View\View;

class ResearchController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        $researchInterests = $person
            ? $person->researchInterests()->ordered()->get()
            : collect();

        $featuredProjects = $person
            ? $person->researchProjects()->featured()->ordered()->limit(3)->get()
            : collect();

        return view('research.index', [
            'researchInterests' => $researchInterests,
            'featuredProjects' => $featuredProjects,
        ]);
    }

    public function projects(): View
    {
        $person = Person::owner();

        $projects = $person
            ? $person->researchProjects()->ordered()->paginate(12)
            : ResearchProject::query()->whereNull('id')->paginate(12);

        return view('research.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function projectShow(ResearchProject $project): View
    {
        $project->load('publications');

        return view('research.projects.show', [
            'project' => $project,
        ]);
    }
}
