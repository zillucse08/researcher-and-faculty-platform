<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Person;
use App\Models\Publication;
use App\Support\StructuredData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $person = Person::owner();

        $query = Publication::query()
            ->published()
            ->where('person_id', $person?->id)
            ->with('authors');

        if ($type = $request->string('type')->toString()) {
            if (PublicationType::tryFrom($type)) {
                $query->where('publication_type', $type);
            }
        }

        if ($year = $request->integer('year')) {
            $query->where('publication_year', $year);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where('title', 'like', '%'.$search.'%');
        }

        $publications = $query
            ->orderByDesc('publication_year')
            ->orderByDesc('publication_date')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        $availableYears = Publication::query()
            ->published()
            ->where('person_id', $person?->id)
            ->whereNotNull('publication_year')
            ->distinct()
            ->orderByDesc('publication_year')
            ->pluck('publication_year');

        return view('publications.index', [
            'publications' => $publications,
            'availableYears' => $availableYears,
            'types' => PublicationType::cases(),
            'filters' => $request->only(['type', 'year', 'search']),
        ]);
    }

    public function show(Publication $publication): View
    {
        abort_unless($publication->status === ContentStatus::Published, 404);

        $publication->load(['authors', 'pdf', 'researchProjects']);

        return view('publications.show', [
            'publication' => $publication,
            'publicationSchema' => StructuredData::scholarlyArticle($publication),
        ]);
    }
}
