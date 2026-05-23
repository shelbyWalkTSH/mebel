<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(9);
        
        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $article->increment('views');
        
        $related = Article::where('id', '!=', $article->id)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('articles.show', compact('article', 'related'));
    }
}