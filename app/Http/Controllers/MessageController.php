<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $title = 'All Messages';
        $messages = Message::latest();

        return view('admin.messages.index', compact('title', 'messages'));
    }

    public function store(Request $request)
    {
        dd($request);
    }
}
