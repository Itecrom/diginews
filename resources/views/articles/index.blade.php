@extends('layouts.app')

@section('title', 'Latest News')

@section('content')
<div class="container mx-auto max-w-6xl px-4 py-8">

    {{-- Featured Article --}}
    @if($articles->count())
        @php $featured = $articles->first(); @endphp
        <div class="mb-10">
            <a href="{{ route('articles.show', $featured->id) }}" class="block">
                @if($featured->thumbnail)
                    <img src="{{ asset('storage/' . $featured->thumbnail) }}" 
                         alt="{{ $featured->title }}" 
                         class="w-full h-96 object-cover rounded-xl shadow-md mb-4">
                @endif
                <div>
                    <span class="text-sm text-blue-600 uppercase">{{ $featured->category->name }}</span>
                    <h1 class="text-3xl md:text-4xl font-bold mt-2 hover:text-blue-700">
                        {{ $featured->title }}
                    </h1>
                    <p class="text-gray-600 mt-2">
                        {{ $featured->excerpt }}
                    </p>
                    <div class="text-sm text-gray-500 mt-2">
                        By <span class="font-medium">{{ $featured->author->name }}</span> • 
                        {{ $featured->created_at->format('F j, Y') }}
                    </div>
                </div>
            </a>
        </div>
    @endif

    {{-- News Grid --}}
    <h2 class="text-2xl font-semibold mb-6">Latest Articles</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($articles->skip(1) as $article)
            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('articles.show', $article->id) }}">
                    @if($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" 
                             alt="{{ $article->title }}" 
                             class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <span class="text-xs text-blue-600 uppercase">{{ $article->category->name }}</span>
                        <h3 class="font-semibold text-lg mt-1 hover:text-blue-700">{{ $article->title }}</h3>
                        <p class="text-sm text-gray-600 mt-2">{{ Str::limit($article->excerpt, 100) }}</p>
                        <div class="text-xs text-gray-500 mt-3">
                            {{ $article->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-10">
        {{ $articles->links() }}
    </div>

</div>
@endsection
