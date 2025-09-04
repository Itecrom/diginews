@extends('admin.layouts.app')
@section('title', 'Articles')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Articles</h1>
    <a href="{{ route('admin.articles.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">Add New</a>
</div>

<table class="w-full border rounded bg-white">
    <thead class="bg-gray-200">
        <tr>
            <th class="border px-4 py-2">#</th>
            <th class="border px-4 py-2">Title</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($articles as $article)
        <tr>
            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
            <td class="border px-4 py-2">{{ $article->title }}</td>
            <td class="border px-4 py-2 flex gap-2">
                <a href="{{ route('admin.articles.edit', $article) }}" class="px-2 py-1 bg-blue-500 text-white rounded">Edit</a>
                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="border px-4 py-2 text-center">No articles yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
