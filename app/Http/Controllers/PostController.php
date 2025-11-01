<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact( 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'number' => 'required',
            'address' => 'required|string',
        ]);

        Post::create($validate);
        return response()->json(['response' => 'success']);

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post, User $user)
    {
        return view('posts.show', compact('posts', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'number' => 'required',
            'address' => 'required|string',
        ]);

        $post->update($validate);
        return response()->json(['response' => 'success']);
    }

    // public function updateUser(Request $request,  User $user)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:100',
    //         'email' => 'required|email',
    //         'role' => 'required|string|in:admin,user',
            
    //     ]);

    //     $user->update($validated);
    //     return response()->json(['response' => 'success']);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json(['status' => 'success', 'message' => 'Entry deleted successfully']);
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return response()->json(['status' => 'success', 'message' => 'Entry deleted successfully']);
        
    }
}
