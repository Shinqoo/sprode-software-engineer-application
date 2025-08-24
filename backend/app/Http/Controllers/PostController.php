<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of posts (only non-deleted).
     */
    public function index()
    {
        return response()->json(
            Post::with(['user', 'comments'])->latest()->get()
        );
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Post created successfully!',
            'post' => $post
        ], 201);
    }

    /**
     * Display a single post with its comments.
     */
    public function show(Post $post)
    {
        return response()->json(
            $post->load(['user', 'comments.user']) // includes author & commenters
        );
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $post->update($validated);

        return response()->json([
            'message' => 'Post updated successfully!',
            'post' => $post
        ]);
    }

    /**
     * Soft delete the specified post.
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json(['message' => 'Post soft deleted successfully!']);
    }
}
