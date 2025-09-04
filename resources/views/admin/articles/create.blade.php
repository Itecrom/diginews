@extends('admin.layouts.app')
@section('title', 'Create Article')

@section('content')
<h1 class="text-xl font-bold mb-4">Add New Article</h1>

<form action="{{ route('admin.articles.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block mb-1 font-semibold">Title</label>
        <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Body</label>
        <textarea name="body" class="w-full border rounded px-3 py-2" rows="6" required></textarea>
    </div>

    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Create Article</button>
</form>
@endsection
