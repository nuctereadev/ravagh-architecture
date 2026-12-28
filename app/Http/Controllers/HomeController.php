<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Article::active()->ordered()->where('is_featured', true)->first()
            ?? Article::active()->ordered()->first();

        return view('home', [
            'steps' => Step::active()->ordered()->get(),
            'features' => Feature::active()->ordered()->get(),
            'stats' => Stat::active()->ordered()->get(),
            'services' => Service::active()->ordered()->get(),
            'projects' => Project::active()->ordered()->get(),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'partners' => Partner::active()->ordered()->get(),
            'featuredArticle' => $featured,
            'articles' => Article::active()->ordered()->get()->reject(fn ($a) => $featured && $a->id === $featured->id)->take(3),
            'faqs' => Faq::active()->ordered()->get(),
        ]);
    }

    public function projects()
    {
        return view('pages.projects', [
            'projects' => Project::active()->ordered()->get(),
        ]);
    }

    public function magazine()
    {
        return view('pages.magazine', [
            'featuredArticle' => null,
            'articles' => Article::active()->ordered()->get(),
        ]);
    }

    public function article(Article $article)
    {
        abort_unless($article->is_active, 404);

        $more = Article::active()->ordered()->where('id', '!=', $article->id)->take(3)->get();

        return view('pages.article', compact('article', 'more'));
    }
}
