@extends('layouts.admin')

@section('title', 'Comments')

@section('content')
<h3>Pending Comments</h3>
<table class="table table-striped">
    <thead>
        <tr>
            <th>User</th>
            <th>Comment</th>
            <th>Article</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comments as $comment)
        <tr>
            <td>{{ $comment->user_name }}</td>
            <td>{{ Str::limit($comment->content, 50) }}</td>
            <td><a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a></td>
            <td>{{ ucfirst($comment->status) }}</td>
            <td>
                <form action="{{ route('comments.update', $comment) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="approved">
                    <button class="btn btn-success btn-sm">Approve</button>
                </form>
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
