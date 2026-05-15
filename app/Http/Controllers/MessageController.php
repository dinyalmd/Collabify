<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|integer',
            'content'     => 'required|string',
        ]);
        $message = Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'content'     => $request->content,
        ]);   
        return response()->json($message,201); 
    }
    public function index()
    {
        $messages = Message::where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id())
                    ->get();

        return response()->json($messages);
    }
    }
