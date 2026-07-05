<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laravel Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="max-w-6xl mx-auto p-6"> <!-- Increased max-w for a cleaner side-by-side grid -->
        <header class="flex justify-between items-center py-6 mb-8 border-b">
            <h1 class="text-3xl font-bold text-gray-800"><a href="/">My Laravel Blog</a></h1>
            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 underline mr-4">Log in</a>
                    <a href="{{ route('register') }}" class="text-sm text-gray-700 underline">Register</a>
                @endauth
            </div>
        </header>

        <!-- Changed from space-y-8 to a 2-Column Grid layout -->
        <main class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($posts as $post)
                <!-- Unified Article Card Container -->
                <article class="bg-white p-6 rounded-lg shadow flex flex-col justify-between">
                    <div>
                        <!-- Featured Image brought INSIDE the card container -->
                        @if ($post->image)
                            <div class="mb-4">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                    class="w-full h-48 object-cover rounded-md shadow-sm">
                            </div>
                        @endif

                        <h2 class="text-2xl font-semibold text-gray-900 hover:underline mb-2">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h2>
                        
                        <p class="text-sm text-gray-500 mb-4">
                            By {{ $post->user->name }} on {{ $post->created_at->format('M d, Y') }}
                        </p>
                        
                        <p class="text-gray-700 leading-relaxed">{{ Str::limit($post->body, 150) }}</p>
                    </div>
                </article>
            @endforeach
        </main>
    </div>
</body>

</html>