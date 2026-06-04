<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\WikiArticle;
use App\Models\WikiCategory;
use Illuminate\Http\Request;

class WikiController extends Controller
{
    public function index(Request $request)
    {
        $categories = WikiCategory::with(['children', 'articles' => fn($q) => $q->where('is_published', true)])->whereNull('parent_id')->get();

        $articlesQuery = WikiArticle::with('user', 'category')->where('is_published', true);

        if ($request->category) {
            $articlesQuery->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $articles = $articlesQuery->latest('published_at')->get()->map(fn($a) => [
            'id' => $a->id, 'title' => $a->title, 'slug' => $a->slug,
            'category' => $a->category?->name, 'category_slug' => $a->category?->slug,
            'author' => $a->user->name, 'published_at' => $a->published_at?->diffForHumans(), 'version' => $a->version,
        ]);

        return Inertia::render('Knowledge/Wiki', [
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $request->category,
        ]);
    }

    public function show(WikiArticle $wikiArticle)
    {
        $wikiArticle->load('user', 'category', 'revisions.user');
        return Inertia::render('Knowledge/WikiShow', ['article' => $wikiArticle]);
    }
}
