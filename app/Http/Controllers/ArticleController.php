<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $featured = Article::with('author')->where('is_featured', true)->first();

        $articles = Article::with('author')
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->latest()
            ->get();

        return view('articles.index', [
            'featured' => $featured,
            'articles' => $articles,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::with('author')->where('slug', $slug)->firstOrFail();

        return view('articles.show', [
            'article' => $article,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function toggleLike(Request $request, Article $article): JsonResponse
    {
        $liked = $request->session()->get('liked_articles', []);

        if (in_array($article->id, $liked, true)) {
            if ($article->likes > 0) {
                $article->decrement('likes');
            }
            $liked = array_values(array_diff($liked, [$article->id]));
            $active = false;
        } else {
            $article->increment('likes');
            $liked[] = $article->id;
            $active = true;
        }

        $request->session()->put('liked_articles', $liked);

        return response()->json([
            'likes' => (int) $article->fresh()->likes,
            'active' => $active,
        ]);
    }
}