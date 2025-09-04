@extends('layouts.app')

@section('title', 'Post a New Story')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Post a New Story</h2>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="title" class="block font-semibold">Title</label>
            <input type="text" name="title" id="title" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label for="category_id" class="block font-semibold">Category</label>
            <select name="category_id" id="category_id" class="w-full border rounded p-2" required>
                @foreach(App\Models\Category::all() as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="excerpt" class="block font-semibold">Excerpt</label>
            <textarea name="excerpt" id="excerpt" class="w-full border rounded p-2" rows="2"></textarea>
        </div>

        <div class="mb-4">
            <label for="content" class="block font-semibold">Content</label>
            <textarea name="content" id="content" class="w-full border rounded p-2" rows="6" required></textarea>
        </div>

        <div class="mb-4">
            <label for="thumbnail" class="block font-semibold">Thumbnail Image</label>
            <input type="file" name="thumbnail" id="thumbnail" class="w-full">
        </div>

        <div class="mb-4">
            <label>
                <input type="checkbox" name="published" value="1">
                Publish Now
            </label>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Post Story</button>
    </form>
</div>
@endsection
