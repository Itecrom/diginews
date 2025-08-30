<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digi News Admin - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const editors = document.querySelectorAll('.rich-editor');
        editors.forEach((el) => {
            ClassicEditor.create(el, {
                toolbar: [
                    'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                    'blockQuote', 'insertTable', 'mediaEmbed', 'undo', 'redo'
                ]
            }).catch(error => console.error(error));
        });
    });
</script>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Digi News Admin</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">View Site</a></li>
            <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container my-4">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item">Dashboard</a>
                <a href="{{ route('articles.index') }}" class="list-group-item">Articles</a>
                <a href="{{ route('categories.index') }}" class="list-group-item">Categories</a>
                <a href="{{ route('ads.index') }}" class="list-group-item">Ads</a>
                <a href="{{ route('comments.index') }}" class="list-group-item">Comments</a>
            </div>
        </div>
        <div class="col-md-9">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>
