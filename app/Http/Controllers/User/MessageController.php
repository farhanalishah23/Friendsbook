<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Message;
use App\Events\UserTyping;
use Illuminate\Http\Request;
use App\Events\ChatMessageSent;
use App\Events\MessageSeenEvent;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Reverb\Events\MessageSent;

class MessageController extends Controller
{
    public function index()
    {
        $authId =  Auth::id();
        $users = User::where('id', '!=', $authId)
            ->with([
                'sender' => function ($q) use ($authId) {
                    $q->where('receiver_id', $authId);
                },
                'receiver' => function ($q) use ($authId) {
                    $q->where('sender_id', $authId);
                }
            ])->get();
        return view('user.messages.index', ["users" => $users]);
    }

    public function getChat(User $user)
    {
        $currentUser = Auth::user();

        // ✅ Mark messages from this user to the current user as seen
        // Message::where('sender_id', $user->id)
        //     ->where('receiver_id', $currentUser->id)
        //     ->where('status', 0)
        //     ->update(['status' => 1]);

        // ✅ Fetch full chat between both users
        $messages = Message::where(function ($query) use ($user, $currentUser) {
            $query->where('sender_id', $currentUser->id)
                ->where('receiver_id', $user->id);
        })->orWhere(function ($query) use ($user, $currentUser) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', $currentUser->id);
        })->orderBy('created_at')->get();

        // ✅ Return the right-side full chat panel partial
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
        // $request->validate([
        //     'receiver_id' => 'required|exists:users,id',
        //     // 'content' => 'nullable|string|max:1000',
        //     'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm,pdf,doc,docx|max:51200',
        // ]);

        $currentUser = Auth::user();

        $message = Message::create([
            'sender_id' => $currentUser->id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->content ?? '',
            'status' =>  0,
        ]);

        if ($request->hasFile('attachment')) {
            $message->addMedia($request->file('attachment'))->toMediaCollection('attachments');
        }

        broadcast(new ChatMessageSent($message)); // ✅ REMOVE ->toOthers()

        // Get updated chat
        $messages = Message::where(function ($query) use ($request, $currentUser) {
            $query->where('sender_id', $currentUser->id)
                ->where('receiver_id', $request->receiver_id);
        })->orWhere(function ($query) use ($request, $currentUser) {
            $query->where('sender_id', $request->receiver_id)
                ->where('receiver_id', $currentUser->id);
        })->orderBy('created_at')->get();

        $user = User::find($request->receiver_id);

        return response()->json([
            'success' => true,
            'message' => $message->message,
            'sender_id' => $message->sender_id,
            'created_at' => $message->created_at->toDateTimeString(),
            'profile_image' => $message->sender->profile_image_url, // write accessor
            'attachment_url' => $message->getFirstMediaUrl('attachments'),
            'attachment_mime' => optional($message->getFirstMedia('attachments'))->mime_type,
        ]);
    }
    // public function sendMessage(Request $request)
    // {
    //     $request->validate([
    //         'receiver_id' => 'required|exists:users,id',
    //         'content' => 'nullable|string|max:1000',
    //         'attachments.*' => 'nullable|file|max:5120', // Max 5MB per file
    //     ]);

    //     $currentUser = Auth::user();

    //     // Save the new message
    //     $message = Message::create([
    //         'sender_id' => $currentUser->id,
    //         'receiver_id' => $request->receiver_id,
    //         'message' => $request->content ?? '',
    //     ]);

    //   $message->addMedia($file)->toMediaCollection('attachments');

    //     // Fetch updated conversation (messages)
    //     $messages = Message::where(function ($query) use ($request, $currentUser) {
    //         $query->where('sender_id', $currentUser->id)
    //               ->where('receiver_id', $request->receiver_id);
    //     })->orWhere(function ($query) use ($request, $currentUser) {
    //         $query->where('sender_id', $request->receiver_id)
    //               ->where('receiver_id', $currentUser->id);
    //     })->orderBy('created_at')->get();

    //     // Return the updated chat view
    //     $user = User::find($request->receiver_id);

    //     return view('user.messages.full-chat-panel', compact('messages', 'user'));
    // }

    public function typing(Request $request)
    {
        $senderId = Auth::id();
        $receiverId = $request->receiver_id;

        // Fire WebSocket event
        broadcast(new UserTyping($senderId, $receiverId))->toOthers();

        return response()->json(['status' => 'typing']);
    }

    // Receiver checks typing status of sender
    public function typingStatus($senderId)
    {
        $receiverId = Auth::id(); // current logged in user

        $key = "typing_{$senderId}_to_{$receiverId}";
        $isTyping = Cache::get($key, false);

        return response()->json(['is_typing' => $isTyping]);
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

    public function markMessagesAsSeen($userId)
    {
        $authId = Auth::id();
        // Update messages where:
        // sender = $userId AND receiver = $authId AND status = 0 (unseen)
        Message::where('sender_id', $userId)
            ->where('receiver_id', $authId)
            ->where('status', 0)
            ->update(['status' => 1]); // mark as seen
        event(new MessageSeenEvent($userId));
        return response()->json(['success' => true]);
    }


    public function call(){
        return view('user.messages.call');
    }
}
