<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\NewsPost;
use App\Models\Person;
use App\Support\StructuredData;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $person = Person::owner();

        $posts = NewsPost::query()
            ->published()
            ->where('person_id', $person?->id)
            ->with('featuredImage')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('news.index', [
            'posts' => $posts,
        ]);
    }

    public function show(NewsPost $post): View
    {
        abort_unless($post->status === ContentStatus::Published, 404);

        $post->load('featuredImage');

        return view('news.show', [
            'post' => $post,
            'newsSchema' => StructuredData::newsArticle($post),
        ]);
    }
}
