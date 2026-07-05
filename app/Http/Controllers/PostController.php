<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Show all posts on homepage
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('welcome', compact('posts'));
    }

    // Show a single post
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }
    
    // Show user's posts in dashboard
    public function dashboard()
    {
        $posts = Auth::user()->posts()->latest()->get();
        // REMOVED dd($posts); so the dashboard works normally!
        return view('dashboard', compact('posts'));
    }

    // Show create form
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', 
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        Auth::user()->posts()->create($validated);

        return redirect()->route('dashboard')->with('status', 'Post created successfully!');
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return redirect()->route('dashboard')->with('status', 'Post updated successfully!');
    }

    // Show the edit form
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    // Delete the post safely
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        // Clean up the image file from physical storage before deleting DB record
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        // FIX: Only delete this specific single post instance!
        $post->delete();

        return redirect()->route('dashboard')->with('status', 'Post deleted successfully!');
    }
}