@extends('layouts.app')

@section('title', 'Latest News')

@section('content')
<div class="row g-4">
    {{-- MAIN NEWS --}}
    <div class="col-lg-8">
        <h2 class="mb-3 fw-bold">Latest Articles</h2>
        @foreach($articles as $article)
            <div class="card mb-4 shadow-sm">
                <img src="{{ asset('storage/'.$article->thumbnail) }}" class="card-img-top" alt="">
                <div class="card-body">
                    <h4><a href="{{ route('articles.show', $article) }}" class="text-dark">{{ $article->title }}</a></h4>
                    <p class="text-muted small">{{ $article->created_at->format('M d, Y') }} | {{ $article->category->name }}</p>
                    <p>{{ $article->excerpt }}</p>
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary">Read more</a>
                </div>
            </div>
        @endforeach

        <div>
            {{ $articles->links() }}
        </div>
    </div>

    {{-- SIDEBAR (Ads + Popular) --}}
    <div class="col-lg-4">
        <div class="mb-4">
            <h5 class="fw-bold">Sponsored</h5>
            @foreach(\App\Models\Ad::where('location', 'sidebar')->get() as $ad)
                <div class="card mb-3 p-2">
                    {!! $ad->code !!}
                </div>
            @endforeach
        </div>

        <div>
            <h5 class="fw-bold">Popular</h5>
            @foreach(\App\Models\Article::latest()->take(5)->get() as $pop)
                <div class="mb-3">
                    <a href="{{ route('articles.show', $pop) }}" class="fw-semibold">{{ $pop->title }}</a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
