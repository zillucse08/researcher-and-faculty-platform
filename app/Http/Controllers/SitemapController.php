<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Person;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            return $this->buildXml();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    private function buildXml(): string
    {
        $person = Person::owner();

        $urls = [
            ['loc' => route('home')],
            ['loc' => route('about')],
            ['loc' => route('research.index')],
            ['loc' => route('research.projects.index')],
            ['loc' => route('teaching.index')],
            ['loc' => route('activities.index')],
            ['loc' => route('publications.index')],
            ['loc' => route('news.index')],
            ['loc' => route('cv.show')],
            ['loc' => route('contact')],
        ];

        if ($person) {
            foreach ($person->researchProjects()->get() as $project) {
                $urls[] = ['loc' => route('research.projects.show', $project), 'lastmod' => $project->updated_at];
            }

            foreach ($person->publications()->where('status', ContentStatus::Published)->get() as $publication) {
                $urls[] = ['loc' => route('publications.show', $publication), 'lastmod' => $publication->updated_at];
            }

            foreach ($person->newsPosts()->where('status', ContentStatus::Published)->get() as $post) {
                $urls[] = ['loc' => route('news.show', $post), 'lastmod' => $post->updated_at];
            }
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];

        foreach ($urls as $url) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>'.e($url['loc']).'</loc>';

            if (! empty($url['lastmod'])) {
                $xml[] = '    <lastmod>'.$url['lastmod']->toAtomString().'</lastmod>';
            }

            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml);
    }
}
