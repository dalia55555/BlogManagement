<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', true)
        ->with('user:id,name,email')->latest()->get();

        return response()->json([
            'status' => true,
            'posts'  => $posts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $user = $request->user();

        $hasPaid = $user->payments()
            ->where('status', 'paid')
            ->exists();

        $post = $user->posts()->create([
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => $hasPaid ? true : false,
        ]);

        return response()->json([
            'status'  => true,
            'message' => $hasPaid
                ? 'Post created and published (user has paid)'
                : 'Post created as draft (no successful payment found)',
            'post'    => $post,
        ], 201);
    }

    public function show(Post $post)
    {
        if (!$post->status) {
            return response()->json([
                'status'  => false,
                'message' => 'Post not found or not published yet',
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'post'   => $post->load('user:id,name,email'),
        ]);
    }
    

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $post->update($request->only(['title', 'content']));

        return response()->json([
            'status'  => true,
            'message' => 'Post updated successfully',
            'post'    => $post,
        ]);
    }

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
}
