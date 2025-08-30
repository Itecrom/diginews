<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digi News - @yield('title')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('digi-01.jpg') }}" type="image/png">

    {{-- Open Graph for social sharing --}}
    <meta property="og:title" content="@yield('title')" />
    <meta property="og:description" content="@yield('excerpt')" />
    <meta property="og:image" content="@yield('thumbnail')" />
</head>
<body class="bg-light text-dark">

    {{-- HEADER --}}
    <header class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('digi-01.jpg') }}" alt="Logo" width="40" class="me-2">
                <span class="fw-bold text-warning">Digi News</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    @foreach(\App\Models\Category::all() as $cat)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="nav-{{ $cat->id }}" role="button" data-bs-toggle="dropdown">
                                {{ $cat->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @foreach($cat->articles->take(4) as $art)
                                    <li>
                                        <a class="dropdown-item d-flex" href="{{ route('articles.show', $art) }}">
                                            <img src="{{ asset('storage/'.$art->thumbnail) }}" width="60" class="me-2 rounded">
                                            <div>
                                                <strong>{{ $art->title }}</strong>
                                                <small class="d-block text-muted">{{ Str::limit($art->excerpt, 40) }}</small>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="container my-4">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-dark text-center text-white py-3 mt-4">
        <p class="mb-1">Digi News - Breaking stories that matter.</p>
        <p class="small mb-0">
            © {{ date('Y') }} Digi News | Powered by 
            <span class="text-warning fw-bold">ITEC ICT SOLUTIONS</span>
        </p>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
