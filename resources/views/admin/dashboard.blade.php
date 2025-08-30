@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Welcome, Admin</h2>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
            <h4>{{ \App\Models\Article::count() }}</h4>
            <p>Articles</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
            <h4>{{ \App\Models\Category::count() }}</h4>
            <p>Categories</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
            <h4>{{ \App\Models\Ad::count() }}</h4>
            <p>Ads</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
            <h4>{{ \App\Models\Comment::where('status','pending')->count() }}</h4>
            <p>Pending Comments</p>
        </div>
    </div>
</div>
@endsection