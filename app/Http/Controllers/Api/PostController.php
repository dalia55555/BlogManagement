<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // List all posts (with user info)
    public function index()
    {
        $posts = Post::with('user:id,name,email')->latest()->get();

        return response()->json([
            'status' => true,
            'posts'  => $posts,
        ]);
    }

    // Store new post
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'status'  => 'boolean',
        ]);

        $post = $request->user()->posts()->create([
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => $request->status ?? false,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Post created successfully',
            'post'    => $post,
        ], 201);
    }

    // Show single post
    public function show(Post $post)
    {
        return response()->json([
            'status' => true,
            'post'   => $post->load('user:id,name,email'),
        ]);
    }

    // Update post
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'status'  => 'sometimes|boolean',
        ]);

        $post->update($request->only(['title', 'content', 'status']));

        return response()->json([
            'status'  => true,
            'message' => 'Post updated successfully',
            'post'    => $post,
        ]);
    }

    // Delete post
    public function destroy(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Post deleted successfully',
        ]);
    }

    public function activePosts()
    {
        $posts = Post::where('status', true)->with('user:id,name,email')->latest()->get();

        return response()->json([
            'status' => true,
            'posts'  => $posts,
        ]);
    }

}
