<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DigiNews</title>
    <link rel="icon" href="{{ asset('logo.ico') }}" type="image/x-icon">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            background-color: #b71c1c; /* dark red */
        }
        .sidebar a {
            color: #fff;
        }
        .sidebar a:hover {
            background-color: #8b0000;
        }
        .topbar {
            background-color: #1a1a1a; /* dark black top bar */
        }
        .card {
            background-color: #2c2c2c;
        }
        .card h3, .card p {
            color: #fff;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="sidebar w-64 flex flex-col min-h-screen p-6 transition-transform transform -translate-x-0 md:translate-x-0 md:static fixed z-50">
        <div class="mb-8 text-center">
            <img src="{{ asset('logo.ico') }}" alt="Logo" class="w-16 h-16 mx-auto rounded-full">
            <h1 class="text-white text-2xl mt-2 font-bold">DigiNews</h1>
        </div>
        <nav class="flex flex-col gap-2">
            <a href="{{ route('admin.dashboard') }}" class="p-2 rounded hover:bg-black">Dashboard</a>
            <a href="{{ route('admin.articles.index') }}" class="p-2 rounded hover:bg-black">Articles</a>
            <a href="{{ route('admin.categories.index') }}" class="p-2 rounded hover:bg-black">Categories</a>
            <a href="{{ route('admin.users.index') }}" class="p-2 rounded hover:bg-black">Users</a>
            <a href="{{ route('admin.comments.index') }}" class="p-2 rounded hover:bg-black">Comments</a>
            <a href="{{ route('admin.ads.index') }}" class="p-2 rounded hover:bg-black">Ads</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left p-2 rounded hover:bg-black">Logout</button>
            </form>
        </nav>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col">

        <!-- Top Bar -->
        <header class="topbar p-4 flex justify-between items-center text-white shadow-md">
            <button class="md:hidden text-white" id="menu-toggle">☰</button>
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <div>Welcome, {{ auth()->user()->name }}</div>
        </header>

        <!-- Content -->
        <main class="p-6 overflow-y-auto bg-gray-900 flex-1">

            <!-- Stats Cards with Charts -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Articles -->
                <div class="card p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold">Articles</h3>
                    <p class="text-3xl mt-2">{{ $articles->count() }}</p>
                    <canvas id="articlesChart" class="mt-4"></canvas>
                    <a href="{{ route('admin.articles.index') }}" class="text-red-500 mt-4 inline-block hover:underline">Manage Articles</a>
                </div>

                <!-- Users -->
                <div class="card p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold">Users</h3>
                    <p class="text-3xl mt-2">{{ $users->count() }}</p>
                    <canvas id="usersChart" class="mt-4"></canvas>
                    <a href="{{ route('admin.users.index') }}" class="text-red-500 mt-4 inline-block hover:underline">Manage Users</a>
                </div>

                <!-- Comments -->
                <div class="card p-6 rounded-lg shadow">
                    <h3 class="text-xl font-semibold">Comments</h3>
                    <p class="text-3xl mt-2">{{ $comments->count() }}</p>
                    <canvas id="commentsChart" class="mt-4"></canvas>
                    <a href="{{ route('admin.comments.index') }}" class="text-red-500 mt-4 inline-block hover:underline">Manage Comments</a>
                </div>
            </div>

            <!-- Latest Articles & Comments -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Latest Articles -->
                <div class="card p-6 rounded-lg shadow">
                    <h2 class="text-2xl font-semibold mb-4">Latest Articles</h2>
                    <ul class="space-y-2">
                        @foreach($articles->take(5) as $article)
                        <li class="p-3 rounded hover:bg-gray-800 flex justify-between">
                            <div>
                                <a href="{{ route('articles.show', $article->id) }}" class="hover:underline">{{ $article->title }}</a>
                                <p class="text-gray-400 text-sm">{{ $article->category->name ?? 'No Category' }}</p>
                            </div>
                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="text-red-500 hover:underline">Edit</a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Latest Comments -->
                <div class="card p-6 rounded-lg shadow">
                    <h2 class="text-2xl font-semibold mb-4">Latest Comments</h2>
                    <ul class="space-y-2">
                        @foreach($comments->take(5) as $comment)
                        <li class="p-3 rounded hover:bg-gray-800">
                            <p class="text-white"><strong>{{ $comment->user->name }}:</strong> {{ $comment->body }}</p>
                            <p class="text-gray-400 text-sm">On: 
                                <a href="{{ route('articles.show', $comment->article->id) }}" class="text-red-500 hover:underline">{{ $comment->article->title }}</a>
                            </p>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </main>
    </div>

    <!-- Sidebar toggle script -->
    <script>
        const btn = document.getElementById('menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        btn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    </script>

    <!-- Chart.js -->
    <script>
        // Prepare chart labels (last 7 days)
        const days = Array.from({length: 7}, (_, i) => {
            const d = new Date();
            d.setDate(d.getDate() - (6 - i));
            return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        });

        // Example data: count per day
        const articlesData = @json($articles->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map->count()->values()->toArray());

        const usersData = @json($users->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map->count()->values()->toArray());

        const commentsData = @json($comments->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map->count()->values()->toArray());

        function createChart(ctx, data, color) {
            return new Chart(ctx, {
                type: 'line',
                data: {
                    labels: days,
                    datasets: [{
                        data: data,
                        backgroundColor: color + '33',
                        borderColor: color,
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { x: { display: false }, y: { display: false } }
                }
            });
        }

        createChart(document.getElementById('articlesChart'), articlesData, 'rgba(255,0,0,1)');
        createChart(document.getElementById('usersChart'), usersData, 'rgba(0,0,0,1)');
        createChart(document.getElementById('commentsChart'), commentsData, 'rgba(255,255,255,1)');
    </script>

</body>
</html>
