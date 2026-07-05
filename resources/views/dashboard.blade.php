<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Your Posts') }}
            </h2>
            <a href="{{ route('posts.create') }}"
                class="bg-blue-500 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-600">Create Post</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- 2-Column Grid Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($posts as $post)
                    <!-- Unified Post Card -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col justify-between p-6">
                        <div>
                            <!-- Featured Image (Contained inside the card) -->
                            @if ($post->image)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                        class="w-full h-48 object-cover rounded-md shadow-sm">
                                </div>
                            @endif
                            
                            <!-- Post Details -->
                            <h3 class="text-xl font-bold mb-1">
                                <a href="{{ route('posts.show', $post) }}" class="hover:underline text-gray-900">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-500 text-sm mb-4">Created on {{ $post->created_at->format('M d, Y') }}</p>
                        </div>

                        <!-- Action Buttons (Stays pinned at the bottom of the card) -->
                        <div class="flex items-center space-x-4 pt-4 border-t border-gray-100 mt-4">
                            <a href="{{ route('posts.edit', $post) }}"
                                class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</a>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this post?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>