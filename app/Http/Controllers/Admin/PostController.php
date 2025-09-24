<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\DataTables\PostDataTable;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PostDataTable $dataTable)
    {
        return $dataTable->render('dashboard.posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        if (!$post->status) {
            abort(404, 'Post not found or not published yet.');
        }

        return view('dashboard.posts.show', compact('post'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', __('Post deleted successfully.'));
    }

    /**
     * Change the status (publish/unpublish).
     */
    public function changeStatus(Post $post)
    {
        $post->update(['status' => !$post->status]);

        return redirect()->route('admin.posts.index')
            ->with('success', __('Post status updated successfully.'));
    }
}
