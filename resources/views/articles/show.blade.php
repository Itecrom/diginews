@extends('layouts.app')

@section('title', $article->title)
@section('excerpt', $article->excerpt)
@section('thumbnail', asset('storage/'.$article->thumbnail))

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <img src="{{ asset('storage/'.$article->thumbnail) }}" class="card-img-top" alt="">
            <div class="card-body">
                <h2 class="fw-bold">{{ $article->title }}</h2>
                <p class="text-muted small">{{ $article->created_at->format('M d, Y') }} | {{ $article->category->name }}</p>
                <p>{!! nl2br(e($article->content)) !!}</p>
            </div>
        </div>

        {{-- Social Share --}}
        <div class="mb-4">
            <h5>Share this article:</h5>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(request()->url()) }}" class="btn btn-sm btn-info">Twitter</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" class="btn btn-sm btn-primary">Facebook</a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($article->title) }}" class="btn btn-sm btn-secondary">LinkedIn</a>
        </div>

        {{-- Comments --}}
        <div>
            <h5>Comments</h5>
            @foreach($article->comments->where('status', 'approved')->whereNull('parent_id') as $comment)
                <div class="border rounded p-3 mb-3">
                    <strong>{{ $comment->user_name }}</strong> 
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    <p>{{ $comment->content }}</p>

                    {{-- Replies --}}
                    @foreach($comment->replies->where('status', 'approved') as $reply)
                        <div class="ms-4 border-start ps-3">
                            <strong>{{ $reply->user_name }}</strong>
                            <p>{{ $reply->content }}</p>
                        </div>
                    @endforeach

                    {{-- Reply Form --}}
                    <form method="POST" action="{{ route('comments.store', $article->id) }}">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <div class="mb-2">
                            <input type="text" name="user_name" placeholder="Your Name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <input type="email" name="user_email" placeholder="Your Email" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <textarea name="content" placeholder="Reply..." class="form-control" required></textarea>
                        </div>
                        <button class="btn btn-sm btn-outline-success">Reply</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Comment Form --}}
        <h5 class="mt-4">Leave a Comment</h5>
        <form method="POST" action="{{ route('comments.store', $article->id) }}">
            @csrf
            <div class="mb-2">
                <input type="text" name="user_name" placeholder="Your Name" class="form-control" required>
            </div>
            <div class="mb-2">
                <input type="email" name="user_email" placeholder="Your Email" class="form-control" required>
            </div>
            <div class="mb-2">
                <textarea name="content" placeholder="Your Comment" class="form-control" required></textarea>
            </div>
            <button class="btn btn-primary">Submit</button>
        </form>
    </div>

    {{-- Sidebar Ads --}}
    <div class="col-lg-4">
        <h5 class="fw-bold">Sponsored</h5>
        @foreach(\App\Models\Ad::where('location', 'sidebar')->get() as $ad)
            <div class="card mb-3 p-2">
                {!! $ad->code !!}
            </div>
        @endforeach
    </div>
</div>
@endsection
