{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('title', 'Digi News - Breaking & Latest News')

@section('content')
    <div class="row">
        {{-- Featured Article --}}
        <div class="col-md-8 mb-4">
            @if($featured)
                <div class="card bg-dark text-white border-0 shadow-lg">
                    <img src="{{ $featured->thumbnail ? asset('storage/'.$featured->thumbnail) : 'https://via.placeholder.com/900x400' }}" 
                         class="card-img" alt="{{ $featured->title }}">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4"
                         style="background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0));">
                        <h2 class="card-title fw-bold">
                            <a href="{{ route('articles.show', $featured) }}" class="text-white text-decoration-none">
                                {{ $featured->title }}
                            </a>
                        </h2>
                        <p class="card-text">{{ $featured->excerpt }}</p>
                        <small class="text-light">
                            By {{ $featured->author->name ?? 'Reporter' }} | 
                            {{ $featured->created_at->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-md-4">
            <h5 class="fw-bold border-bottom pb-2">Trending Now</h5>
            @foreach($trending as $article)
                <div class="d-flex mb-3">
                    <img src="{{ $article->thumbnail ? asset('storage/'.$article->thumbnail) : 'https://via.placeholder.com/100x80' }}" 
                         class="me-2 rounded" width="100" height="80" alt="{{ $article->title }}">
                    <div>
                        <a href="{{ route('articles.show', $article) }}" class="fw-semibold text-dark text-decoration-none">
                            {{ $article->title }}
                        </a>
                        <p class="small text-muted mb-0">{{ $article->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Latest Articles Grid --}}
    <div class="row mt-4">
        <h4 class="fw-bold mb-3">Latest News</h4>
        @foreach($latest as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $article->thumbnail ? asset('storage/'.$article->thumbnail) : 'https://via.placeholder.com/400x250' }}" 
                         class="card-img-top" alt="{{ $article->title }}">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('articles.show', $article) }}" class="text-dark text-decoration-none">
                                {{ $article->title }}
                            </a>
                        </h5>
                        <p class="card-text small text-muted">
                            {{ $article->excerpt }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
