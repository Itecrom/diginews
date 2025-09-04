@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Featured -->
    <div class="mb-8">
        @if($latestArticles->count() > 0)
            @php $featured = $latestArticles->first(); @endphp
            <div class="relative">
                <img src="{{ asset('storage/'.$featured->thumbnail) }}" class="w-full h-96 object-cover rounded">
                <div class="absolute bottom-0 left-0 bg-black bg-opacity-60 p-6 w-full text-white">
                    <h1 class="text-3xl font-bold">
                        <a href="{{ route('articles.show', $featured) }}">{{ $featured->title }}</a>
                    </h1>
                    <p class="mt-2">{{ Str::limit(strip_tags($featured->content), 150) }}</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Latest News Grid -->
    <h2 class="text-2xl font-bold mb-4">Latest News</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($latestArticles->skip(1) as $article)
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <img src="{{ asset('storage/'.$article->thumbnail) }}" class="h-48 w-full object-cover">
                <div class="p-4">
                    <h3 class="font-semibold">
                        <a href="{{ route('articles.show', $article) }}" class="hover:text-blue-600">
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
