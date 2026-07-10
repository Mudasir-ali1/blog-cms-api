<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    // GET /api/posts - Sab dekh sakte hain (public)
    public function index()
    {
        $posts = Post::with('user:id,name,role')->get();
        return response()->json([
            'success' => true,
            'data'    => $posts,
        ], 200);
    }

    // POST /api/posts - Admin + Editor
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        $post = Post::create([
            'title'   => $request->title,
            'content' => $request->content,
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data'    => $post,
        ], 201);
    }

    // PUT /api/posts/{id} - Admin + Editor
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $post->update($request->only(['title', 'content']));

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data'    => $post,
        ], 200);
    }

    // DELETE /api/posts/{id} - Admin only
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully',
        ], 200);
    }
}