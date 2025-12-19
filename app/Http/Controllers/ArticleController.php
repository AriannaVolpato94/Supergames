<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware
{
   
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['create']),
        ];
    }

   
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(10);
        $categories = Category::all();

        return view('article.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        return view('article.show', compact('article'));
    }

    public function byCategory(Category $category)
    {
        $articles = $category->articles()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('article.byCategory', compact('articles', 'category'));
    }

    public function create()
    {
        return view('article.create');
    }
}
