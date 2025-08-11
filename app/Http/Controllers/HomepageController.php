<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $posts = Post::latest()->limit(4)->get();
        return view('blog.index', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        $categories = Category::all();
        return view('blog.show', compact('post', 'categories'));
    }

    public function allBlog(Request $request)
    {
        if ($request->query('category')) {
            $category = Category::where('slug', $request->query('category'))->first();
            if ($category) {
                $posts = $category->posts()->latest()->get();
                if ($posts->count() > 0) {
                    $category = 'Category : ' . $category->name;
                } else {
                    $category = 'No posts available for this category.';
                }
            } else {
                $posts = collect();
                $category = 'No posts available for this category.';
            }
        } else {
            $category = '';
            $posts = Post::latest()->get();
        }
        $categories = Category::all();
        return view('blog.blogs', compact('posts', 'categories', 'category'));
    }
}
