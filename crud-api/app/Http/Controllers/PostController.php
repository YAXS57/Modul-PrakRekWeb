<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jangan lupa import Auth

class PostController extends Controller
{
    // GET: Tampilkan semua post (Public)
    public function index()
    {
        // Kita load juga data user pembuatnya (eager loading)
        $posts = Post::with('user:id,name')->get(); 
        
        return response()->json([
            'status' => true,
            'posts' => $posts
        ]);
    }

    // POST: Buat post baru (Protected)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Cara 1: Menggunakan relasi user yang sedang login
        // Laravel otomatis mengisi 'user_id' dari token user
        $post = $request->user()->posts()->create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }

    // GET: Detail post (Public)
    public function show($id)
    {
        $post = Post::with('user:id,name')->find($id);

        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found'], 404);
        }

        return response()->json(['status' => true, 'post' => $post]);
    }

    // PUT: Update post (Protected - Cek Kepemilikan)
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found'], 404);
        }

        // KEAMANAN: Cek apakah user yang login adalah pemilik post
        if ($post->user_id !== Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Forbidden: You are not the owner'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);

        $post->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Post updated successfully',
            'post' => $post
        ]);
    }

    // DELETE: Hapus post (Protected - Cek Kepemilikan)
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found'], 404);
        }

        // KEAMANAN: Cek apakah user yang login adalah pemilik post
        if ($post->user_id !== Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Forbidden: You are not the owner'], 403);
        }

        $post->delete();

        return response()->json([
            'status' => true,
            'message' => 'Post deleted successfully'
        ]);
    }
}