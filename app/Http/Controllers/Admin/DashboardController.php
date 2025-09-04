<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        $categories = Category::all();
        $users = User::all();
        $comments = Comment::latest()->get(); // latest comments

        return view('admin.dashboard', compact('articles', 'categories', 'users', 'comments'));
    }
}
