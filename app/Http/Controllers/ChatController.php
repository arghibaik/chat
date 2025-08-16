<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        // kalau belum ada username di session, buatkan random
        if (!$request->session()->has('username')) {
            $randomNames = ['Anonim', 'Panda', 'Kucing', 'Singa', 'Elang', 'Naga', 'Harimau', 'Lumba'];
            $prefix = $randomNames[array_rand($randomNames)];
            $request->session()->put('username', $prefix . rand(100, 999));
        }

        $messages = Message::latest()->take(50)->get()->reverse();

        return view('chat', [
            'messages' => $messages,
            'username' => $request->session()->get('username'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        Message::create([
            'username' => $request->session()->get('username'),
            'content' => $request->input('content'),
            'type'    => 'chat',
        ]);

        return redirect()->back();
    }

    public function feedback(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        Message::create([
            'username' => 'Feedback',
            'content' => $request->input('content'),
            'type'    => 'feedback',
        ]);

        return redirect()->back()->with('success', 'Masukan berhasil dikirim!');
    }
}
