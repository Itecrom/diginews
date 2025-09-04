<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('category', 'author')
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
            'thumbnail'   => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Generate slug
        $slug = Str::slug($request->title);
        $count = Article::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        // Handle thumbnail
        $thumbnailPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('thumbnails', 'public')
            : null;

        $article = Article::create([
            'title'       => $request->title,
            'slug'        => $slug,
            'excerpt'     => Str::limit(strip_tags($request->content), 150),
            'content'     => clean($request->content),
            'thumbnail'   => $thumbnailPath,
            'category_id' => $request->category_id,
            'user_id'     => auth()->id(),
            'published'   => $request->has('published'),
        ]);

        return redirect()->route('articles.show', $article)
                         ->with('success', 'Story posted successfully!');
    }

    public function show(Article $article)
    {
        $article->load(['category', 'author', 'comments']);

        $related = Article::where('category_id', $article->category_id)
                          ->where('id', '!=', $article->id)
                          ->latest()
                          ->take(4)
                          ->get();

        return view('articles.show', compact('article', 'related'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
            'thumbnail'   => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $slug = Str::slug($request->title);
        $count = Article::where('slug', 'LIKE', "{$slug}%")
                        ->where('id', '!=', $article->id)
                        ->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        if ($request->hasFile('thumbnail')) {
            $article->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $article->update([
            'title'       => $request->title,
            'slug'        => $slug,
            'excerpt'     => Str::limit(strip_tags($request->content), 150),
            'content'     => clean($request->content),
            'category_id' => $request->category_id,
            'published'   => $request->has('published'),
        ]);

        return redirect()->route('articles.index')
                         ->with('success', 'Article updated successfully!');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')
                         ->with('success', 'Article deleted successfully!');
    }
}
