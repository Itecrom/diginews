<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Store new comment (pending approval)
    public function store(Request $request, $articleId)
    {
        $request->validate([
            'user_name' => 'required|string|max:100',
            'user_email' => 'required|email',
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'article_id' => $articleId,
            'user_name' => $request->user_name,
            'user_email' => $request->user_email,
            'content' => $request->content,
            'status' => 'pending',
            'parent_id' => $request->parent_id
        ]);

        return back()->with('success', 'Your comment is awaiting approval.');
    }

    // Admin approves comment
    public function approve(Comment $comment)
    {
        $comment->update(['status' => 'approved']);
        return back()->with('success', 'Comment approved!');
    }

    // Admin rejects comment
    public function reject(Comment $comment)
    {
        $comment->update(['status' => 'rejected']);
        return back()->with('success', 'Comment rejected.');
    }
}
