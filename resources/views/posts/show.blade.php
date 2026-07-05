<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto p-6">
        <a href="/" class="text-blue-500 hover:underline">&larr; Back to Blog</a>
        @if ($post->image)
            <div class="mb-6">
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                    class="w-full h-96 object-cover rounded-lg shadow">
            </div>
        @endif
        <article class="bg-white p-8 rounded-lg shadow mt-4">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $post->title }}</h1>
            <p class="text-sm text-gray-500 mb-6">By {{ $post->user->name }} • {{ $post->created_at->format('M d, Y') }}
            </p>
            <div class="text-gray-800 space-y-4 whitespace-pre-line">{{ $post->body }}</div>
        </article>
    </div>
</body>

</html>
