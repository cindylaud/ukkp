<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DirectMessage;

class DirectMessageController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $inbox = DirectMessage::where('receiver_id', $userId)->orderBy('created_at', 'desc')->paginate(20);
        return view('dm.index', compact('inbox'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => 'required|exists:users,id_user',
            'body' => 'required|string|max:2000',
        ]);

        DirectMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $data['receiver_id'],
            'body' => $data['body'],
            'type' => 'chat'
        ]);

        return back()->with('success', 'Pesan terkirim');
    }
}
