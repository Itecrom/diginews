@extends('admin.layouts.app')
@section('title', 'Edit Article')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Article</h1>

<form action="{{ route('admin.articles.update', $article) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1 font-semibold">Title</label>
        <input type="text" name="title" value="{{ $article->title }}" class="w-full border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Body</label>
        <textarea name="body" class="w-full border rounded px-3 py-2" rows="6" required>{{ $article->body }}</textarea>
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update Article</button>
</form>
@endsection
