@extends('layouts.dashboard')
@section('content')
    <style>
        body {
            background-color: #f4f7f6;
        }
        .chat-container {
            display: flex;
            height: 85vh;
        }
        .chat-list {
            background-color: #fff;
            border-right: 1px solid #ddd;
            width: 30%;
            overflow-y: auto;
        }
        .chat-item {
            display: flex;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
        }
        .chat-item img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
        }
        .chat-info {
            margin-left: 10px;
        }
        .chat-info .name {
            font-weight: bold;
        }
        .chat-item.active {
            background-color: #0d0e1035;
            color: white;
        }
        .chat-window {
            flex-grow: 1;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
        }
        .chat-header {
            background-color: #fff;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
        }
        .chat-header img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }
        .chat-messages {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .message {
            margin-bottom: 20px;
        }
        .message.sent {
            text-align: right;
        }
        .message-content {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 20px;
        }
        .message.sent .message-content {
            background-color: #00d026;
            color: white;
        }
        .message.received .message-content {
            background-color: #f1f1f1;
            color: black;
        }
        .timestamp {
            font-size: 0.8rem;
            color: #999;
            margin-top: 5px;
        }
        .chat-footer {
            padding: 10px;
            background-color: #fff;
            border-top: 1px solid #ddd;
        }
        .chat-footer input[type="text"], .chat-footer input[type="file"] {
            margin-right: 10px;
        }
        .profile-pic {
        background-color: #282826
    }
    .unread {
    color: rgba(6, 237, 44, 0.71);
}

    </style>


<div class="chat-container">
    @if($users->isNotEmpty())
    <div class="chat-list">
        @foreach($users as $user)
            @php
              
                $latestMessage = $user->receivedMessages()
                    ->where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id())
                    ->latest()
                    ->first();
            @endphp
            <a href="{{ route('chat.index', ['receiverId' => $user->id]) }}">
                <div class="chat-item {{ $receiverId == $user->id ? 'active' : '' }} ">
                    <img src="{{  $user->profile_picture ? asset($user->profile_picture) : asset('uploads/profile_pictures/LOGO.png') }}"
                         alt="User's Avatar" class="profile-pic">
                    <div class="chat-info">
                        <div class="name {{ $latestMessage && $latestMessage->is_read == false ? 'unread' : '' }}">{{ $user->FirstName }} {{ $user->LastName }}</div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif



    <div class="chat-window">

        <div class="chat-header">
            <img src="{{  $receiver->profile_picture ? asset( $receiver->profile_picture) : asset('uploads/profile_pictures/LOGO.png') }}"
                     alt="User's Avatar" class="profile-pic">
            <div class="name">{{ $receiver->FirstName }} {{ $receiver->LastName }}</div>
        </div>


        <div class="chat-messages">
            @foreach($messages as $message)
            <div class="message {{ $message->sender_id == Auth::id() ? 'sent' : 'received' }}">
                <div class="message-content">
                    @if ($message->file_path)
                        <a href="{{ Storage::url($message->file_path) }}" target="_blank">{{ basename($message->file_path) }}</a><br>
                    @endif
                    {{ $message->message }}
                </div>
                <div class="timestamp">{{ $message->created_at->diffForHumans() }}</div>
            </div>
            @endforeach
        </div>


        <div class="chat-footer">
            <form action="{{ route('chat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $receiverId }}">
                <div class="d-flex align-items-center">
                    <input type="text" name="message" placeholder="Type your message" class="form-control">
                    <input type="file" name="file" class="form-control" style="width: 20rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="glyphicon glyphicon-send"></i> Send
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
