<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-md flex flex-col">
        <div class="p-6 text-xl font-bold border-b">DigiNews Admin</div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('articles.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                Articles
            </a>
            <a href="{{ route('categories.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                Categories
            </a>
            <a href="{{ route('ads.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                Ads
            </a>
            <a href="{{ route('admin.comments.index') }}" class="block px-4 py-2 rounded hover:bg-gray-200">
                Comments
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-gray-200">
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</body>
</html>
