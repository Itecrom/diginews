<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiNews - @yield('title')</title>

    <!-- Tailwind (via CDN for now, can later compile with Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/digi-01.jpg') }}" type="image/x-icon">

    <!-- Meta for Social Sharing -->
    <meta property="og:title" content="@yield('title', 'DigiNews')" />
    <meta property="og:description" content="@yield('excerpt', 'Latest news from DigiNews')" />
    <meta property="og:image" content="@yield('thumbnail', asset('images/digi-01.jpg'))" />
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/digi-01.jpg') }}" alt="DigiNews Logo" class="h-12">
            </a>

            <!-- Nav -->
            <nav class="flex space-x-6">
                @foreach(App\Models\Category::all() as $category)
                    <div class="group relative">
                        <a href="{{ route('categories.show', $category) }}"
                           class="hover:text-blue-600 font-medium">
                            {{ $category->name }}
                        </a>

                        <!-- Hover dropdown with thumbnails -->
                        <div class="absolute left-0 mt-2 hidden group-hover:block bg-white shadow-lg w-72 z-50">
                            @foreach($category->articles()->latest()->take(3)->get() as $article)
                                <a href="{{ route('articles.show', $article) }}" class="flex items-center p-2 hover:bg-gray-100">
                                    @if($article->thumbnail)
                                        <img src="{{ asset('storage/'.$article->thumbnail) }}"
                                             class="w-16 h-12 object-cover rounded mr-2">
                                    @endif
                                    <div>
                                        <h4 class="text-sm font-semibold">{{ Str::limit($article->title, 40) }}</h4>
                                        <p class="text-xs text-gray-500">{{ Str::limit(strip_tags($article->content), 50) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </div>
    </header>

    <!-- Main -->
    <main class="container mx-auto mt-6 px-6 flex gap-6">
        <!-- Content -->
        <div class="flex-1">
            @yield('content')
        </div>

        <!-- Sidebar Ads -->
        <aside class="w-72">
            <h3 class="text-lg font-bold mb-3">Sponsored</h3>
            @foreach(App\Models\Ad::latest()->take(3)->get() as $ad)
                <div class="mb-4">
                    <a href="{{ $ad->link }}" target="_blank">
                        <img src="{{ asset('storage/'.$ad->image) }}" alt="Ad" class="rounded shadow">
                    </a>
                </div>
            @endforeach
        </aside>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-12 py-6">
        <div class="container mx-auto text-center">
            <p class="mb-2">DigiNews - Your source for trusted news</p>
            <p class="text-sm">&copy; {{ date('Y') }} DigiNews. Powered by <span class="font-semibold">ITEC ICT SOLUTIONS</span>.</p>
        </div>
    </footer>
</body>
</html>
