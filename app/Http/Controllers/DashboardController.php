<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Message;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'Dashboard';
        $post = Post::where('user_id', $user->id)->count();
        $category = Category::all()->count();
        $message = Message::all()->count();
        return view(
            'admin.index',
            compact('title', 'post', 'category', 'message')
        );
    }
}