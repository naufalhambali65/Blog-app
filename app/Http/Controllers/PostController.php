<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user  = Auth::user();
        $posts = Post::where('user_id', $user->id)->get();
        $title = 'Blog Posts';
        return view('admin.posts.index', compact('posts', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Post';
        $categories = Category::all();
        return view('admin.posts.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $validatedData = $request->validate([
            'category_id' => 'required',
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts',
            'image' => 'image|file|max:2048',
            'body' => 'required'
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('posts-image', 'public');
        }

        $validatedData['excerpt'] = str_replace(['<div>', '</div>'], '', Str::limit($request->body, 200, '...'));
        $validatedData['user_id'] = $user->id;

        Post::create($validatedData);

        return redirect('/admin/posts')->with('success', 'New post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $title = 'Detail Post';
        return view('admin.posts.show', compact('title', 'post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $title = 'Edit Post';
        $categories = Category::all();
        return view('admin.posts.edit', compact('title', 'post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $user = Auth::user();
        $rules = [
            'category_id' => 'required',
            'title' => 'required|max:255',
            'image' => 'image|file|max:2048',
            'body' => 'required'
        ];

        if ($request->slug != $post->slug) {
            $rules['slug'] = 'required|unique:posts';
        }
        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            if ($request->oldImage) {
                Storage::disk('public')->delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('posts-image', 'public');
        }

        $validatedData['excerpt'] = str_replace(['<div>', '</div>'], '', Str::limit($request->body, 200, '...'));
        $validatedData['user_id'] = $user->id;

        Post::where('id', $post->id)->update($validatedData);

        return redirect('/admin/posts')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        Post::destroy($post->id);
        return redirect('/admin/posts')->with('success', 'Post deleted successfully.');
    }

    public function createSlug(Request $request)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $request->title);

        return response()->json(['slug' => $slug]);
    }
}