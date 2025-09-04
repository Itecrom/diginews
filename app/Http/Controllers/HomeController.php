<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $latestArticles = Article::latest()->take(6)->get();
        $categories = Category::all();

        return view('home', compact('latestArticles', 'categories'));
    }
}

