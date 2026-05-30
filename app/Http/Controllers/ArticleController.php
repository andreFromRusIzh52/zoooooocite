<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('tags')
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::with('tags')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $otherArticles = Article::with('tags')
            ->where('id', '!=', $article->id)
            ->where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'otherArticles'));
    }
}