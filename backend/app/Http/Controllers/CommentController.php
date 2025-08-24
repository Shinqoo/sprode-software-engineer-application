<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display all comments for a specific post.
     */
    public function index($postId)
    {
        $post = Post::findOrFail($postId);

        return response()->json(
            $post->comments()->with('user')->latest()->get()
        );
    }

    /**
     * Show a single comment.
     */
    public function show($id)
    {
        $comment = Comment::with(['user', 'post'])->findOrFail($id);
        return response()->json($comment);
    }

    /**
     * Store a new comment for a post.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $validated['post_id'],
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Comment created successfully!',
            'comment' => $comment
        ], 201);
    }

    /**
     * Update a comment (only owner can update).
     */
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($validated);

        return response()->json([
            'message' => 'Comment updated successfully!',
            'comment' => $comment
        ]);
    }

    /**
     * Soft delete a comment (only owner can delete).
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully!']);
    }
}
