<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class MessageController extends Controller
{
    public function index()
    {
        $users = User::where("id", "!=", Auth::id())->get();
        return view('user.messages.index', ["users" => $users]);
    }

    public function getChat(User $user)
    {

        $currentUser = Auth::user();

        $messages = Message::where(function ($query) use ($user, $currentUser) {
            $query->where('sender_id', $currentUser->id)
                ->where('receiver_id', $user->id);
        })->orWhere(function ($query) use ($user, $currentUser) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', $currentUser->id);
        })->orderBy('created_at')->get();

        // Return full right panel
        return view('user.messages.full-chat-panel', [
            'messages' => $messages,
            'user' => $user,
        ]);
    }

    public function getMessages($receiverId)
    {
        $user = User::findOrFail($receiverId);

        $messages = Message::where(function ($query) use ($receiverId) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($receiverId) {
            $query->where('sender_id', $receiverId)
                ->where('receiver_id', Auth::id());
        })->orderBy('created_at')->get();

        return view('user.messages.messages', compact('messages', 'user')); // 👈 partial view only
    }

public function sendMessage(Request $request)
{
    $request->validate([
        'receiver_id' => 'required|exists:users,id',
        'content' => 'nullable|string|max:1000',
        'attachments.*' => 'nullable|file|max:5120', // Max 5MB per file
    ]);

    $currentUser = Auth::user();

    // Save the new message
    $message = Message::create([
        'sender_id' => $currentUser->id,
        'receiver_id' => $request->receiver_id,
        'message' => $request->content ?? '',
    ]);

    // Handle attachments if present
    if ($request->hasFile('attachments')) {
        foreach ($request->file('attachments') as $file) {
            $message
                ->addMedia($file)
                ->toMediaCollection('attachments');
        }
    }

    // Fetch updated conversation (messages)
    $messages = Message::where(function ($query) use ($request, $currentUser) {
        $query->where('sender_id', $currentUser->id)
              ->where('receiver_id', $request->receiver_id);
    })->orWhere(function ($query) use ($request, $currentUser) {
        $query->where('sender_id', $request->receiver_id)
              ->where('receiver_id', $currentUser->id);
    })->orderBy('created_at')->get();

    // Return the updated chat view
    $user = User::find($request->receiver_id);

    return view('user.messages.full-chat-panel', compact('messages', 'user'));
}

    public function typing(Request $request)
    {
        $senderId = Auth::id();
        $receiverId = $request->receiver_id;

        // Set a short cache
        Cache::put("is-typing-{$senderId}-to-{$receiverId}", true, now()->addSeconds(5));

        return response()->json(['status' => 'typing']);
    }

    public function typingStatus(User $user)
    {
        $receiverId = Auth::id(); // current logged in user
        $isTyping = Cache::has("is-typing-{$user->id}-to-{$receiverId}");

        return response()->json(['typing' => $isTyping]);
    }

    // public function uploadAttachment(Request $request)
    // {
    //     $request->validate([
    //         'attachments.*' => 'required|file|mimes:jpg,png,gif,pdf,docx|max:10240', // example validation
    //     ]);

    //     $uploadedPaths = [];

    //     foreach ($request->file('attachments') as $file) {
    //         $media = Auth::user()->addMedia($file)->toMediaCollection('chat_attachments');
    //         $uploadedPaths[] = $media->getUrl(); // URL for frontend
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'files' => $uploadedPaths,
    //     ]);
    // }
}
