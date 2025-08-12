<?php

namespace App\Http\Controllers;

use App\Models\message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index($receiverId = null)
    {
        $authUserId = Auth::id();

        $previousChatUserIds = message::where('sender_id', $authUserId)
                                ->orWhere('receiver_id', $authUserId)
                                ->select('sender_id', 'receiver_id')
                                ->get()
                                ->flatMap(function ($chat) use ($authUserId) {

                                    return [$chat->sender_id, $chat->receiver_id];
                                })
                                ->unique()
                                ->filter(function ($id) use ($authUserId) {
                                    return $id != $authUserId;
                                });


        $users = User::whereIn('id', $previousChatUserIds)->get();
        $receiver = $receiverId ? User::find($receiverId) : null;
        $messages = [];
        if ($receiver) {
            $messages = message::where(function($query) use ($receiverId, $authUserId) {
                    $query->where('sender_id', $authUserId)
                          ->where('receiver_id', $receiverId);
                })->orWhere(function($query) use ($receiverId, $authUserId) {
                    $query->where('sender_id', $receiverId)
                          ->where('receiver_id', $authUserId);
                })->orderBy('created_at', 'asc')->get();

                message::where('sender_id', $receiverId)
                ->where('receiver_id', $authUserId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('pages\Communication\message', compact('messages', 'receiverId', 'users', 'receiver'));
    }
public function store(Request $request)
{

    $request->validate([
        'message' => 'nullable|string|max:255',
        'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);


    $chat = new message();
    $chat->sender_id = Auth::id();
    $chat->receiver_id = $request->receiver_id;


    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('uploads/message', 'public');
        $chat->file_path = $path;
    }


    $chat->message = $request->input('message', null);
    $chat->save();


    return redirect()->back();
}

}

