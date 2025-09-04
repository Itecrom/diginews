@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="container mx-auto max-w-4xl px-4 py-6">
    
    {{-- Category + Title --}}
    <div class="mb-6">
        <a href="{{ route('categories.show', $article->category->id) }}" 
           class="text-sm text-blue-600 uppercase tracking-wide">
            {{ $article->category->name }}
        </a>
        <h1 class="text-3xl md:text-4xl font-bold mt-2">{{ $article->title }}</h1>
        
        {{-- Meta info --}}
        <div class="text-gray-500 text-sm mt-2">
            By <span class="font-medium">{{ $article->author->name }}</span> • 
            {{ $article->created_at->format('F j, Y') }}
        </div>
    </div>

    {{-- Thumbnail --}}
    @if($article->thumbnail)
        <img src="{{ asset('storage/' . $article->thumbnail) }}" 
             alt="{{ $article->title }}" 
             class="w-full rounded-xl shadow-md mb-6">
    @endif

    {{-- Article Body --}}
    <div class="prose prose-lg max-w-none mb-10">
        {!! $article->content !!}
    </div>

    {{-- Share buttons --}}
    <div class="flex items-center gap-4 mb-10">
        <span class="text-gray-600 font-semibold">Share:</span>
        <a href="https://twitter.com/intent/tweet?url={{ urlencode(Request::url()) }}&text={{ urlencode($article->title) }}" 
           target="_blank" class="text-blue-500 hover:underline">Twitter</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::url()) }}" 
           target="_blank" class="text-blue-700 hover:underline">Facebook</a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(Request::url()) }}" 
           target="_blank" class="text-blue-800 hover:underline">LinkedIn</a>
    </div>

    {{-- Related Articles --}}
    @if($related->count())
    <div class="mb-12">
        <h2 class="text-xl font-semibold mb-4">Related Articles</h2>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($related as $rel)
                <div class="border rounded-lg p-4 hover:shadow-md transition">
                    <a href="{{ route('articles.show', $rel->id) }}">
                        @if($rel->thumbnail)
                            <img src="{{ asset('storage/' . $rel->thumbnail) }}" 
                                 alt="{{ $rel->title }}" 
                                 class="w-full h-40 object-cover rounded-md mb-3">
                        @endif
                        <h3 class="font-semibold text-lg">{{ $rel->title }}</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $rel->created_at->format('M d, Y') }}
                        </p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Comments --}}
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Comments</h2>

        {{-- List of comments --}}
        @forelse($article->comments as $comment)
            <div class="border-b py-4">
                <p class="text-gray-800">{{ $comment->content }}</p>
                <div class="text-sm text-gray-500 mt-1">
                    {{ $comment->user->name }} • {{ $comment->created_at->diffForHumans() }}
                </div>
            </div>
        @empty
            <p class="text-gray-500">No comments yet. Be the first to comment!</p>
        @endforelse
    </div>

    {{-- Comment form --}}
    @auth
    <div class="mb-10">
        <h3 class="text-lg font-semibold mb-2">Leave a Comment</h3>
        <form method="POST" action="{{ route('comments.store', $article->id) }}">
            @csrf
            <textarea name="content" rows="4" required 
                class="w-full border rounded-md p-3 focus:ring focus:ring-blue-300"></textarea>
            <button type="submit" 
                class="mt-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Post Comment
            </button>
        </form>
    </div>
    @else
        <p class="text-gray-500">Please <a href="{{ route('login') }}" class="text-blue-600 underline">log in</a> to leave a comment.</p>
    @endauth
</div>
@endsection
