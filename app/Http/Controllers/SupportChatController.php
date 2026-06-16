<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportChatController extends Controller
{
    // User: Send a message from widget
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $currentUser = Auth::user();
        
        // If admin is sending to a specific user, or user is sending for themselves
        $targetUserId = ($currentUser->role === 'admin' && $request->user_id) ? $request->user_id : $currentUser->id;

        // Find or create conversation for the target user (each user has one conversation with admin)
        $conversation = Conversation::firstOrCreate(
            ['user_id' => $targetUserId]
        );

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $currentUser->id,
            'message' => $request->message,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'status' => 'success',
            'message' => $message
        ]);
    }

    // User/Admin: Fetch messages for a conversation
    public function fetchMessages(Request $request)
    {
        $currentUser = Auth::user();
        
        if ($currentUser->role === 'admin') {
            $userId = $request->query('user_id');
            if (!$userId) return response()->json(['error' => 'User ID required'], 400);
            
            $conversation = Conversation::where('user_id', $userId)->first();
        } else {
            $conversation = Conversation::where('user_id', $currentUser->id)->first();
        }

        if (!$conversation) {
            return response()->json([], 200);
        }

        // Fetch messages with sender info
        $messages = Message::where('conversation_id', $conversation->id)
            ->with(['sender' => function($query) {
                $query->select('id', 'name', 'role');
            }])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark unread messages as read
        if ($currentUser->role === 'admin') {
            Message::where('conversation_id', $conversation->id)
                ->where('sender_id', '!=', $currentUser->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            Message::where('conversation_id', $conversation->id)
                ->whereHas('sender', function($q) {
                    $q->where('role', 'admin');
                })
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return response()->json($messages);
    }

    // Admin: List all conversations
    public function adminIndex()
    {
        $conversations = Conversation::with(['user', 'messages'])->orderBy('last_message_at', 'desc')->get();

        if (request()->ajax()) {
            return response()->json($conversations->map(function($convo) {
                return [
                    'id' => $convo->id,
                    'user' => [
                        'name' => $convo->user->name,
                    ],
                    'last_message' => $convo->messages->last()?->message,
                    'time_ago' => $convo->last_message_at ? $convo->last_message_at->diffForHumans() : '',
                    'unread_count' => $convo->messages()->where('sender_id', '!=', Auth::id())->where('is_read', false)->count()
                ];
            }));
        }

        return view('admin.support.index', compact('conversations'));
    }

    // Admin: Chat with specific user
    public function adminChat(Conversation $conversation)
    {
        return view('admin.support.chat', compact('conversation'));
    }
}
