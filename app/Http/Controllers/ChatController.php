<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Update last seen
    public function updateLastSeen()
    {
        Auth::user()->update(['last_seen' => now()]);
        return response()->json(['success' => true]);
    }

    // Get or create chat with user
    public function getOrCreateChat($userId)
    {
        $currentUserId = Auth::id();
        
        if ($currentUserId == $userId) {
            return response()->json(['error' => 'Cannot chat with yourself'], 400);
        }

        $chat = Chat::where(function($q) use ($currentUserId, $userId) {
                $q->where('user1_id', $currentUserId)
                  ->where('user2_id', $userId);
            })
            ->orWhere(function($q) use ($currentUserId, $userId) {
                $q->where('user1_id', $userId)
                  ->where('user2_id', $currentUserId);
            })
            ->first();

        if (!$chat) {
            // Ensure user1_id < user2_id for consistency
            $user1Id = min($currentUserId, $userId);
            $user2Id = max($currentUserId, $userId);
            
            $chat = Chat::create([
                'user1_id' => $user1Id,
                'user2_id' => $user2Id,
            ]);
        }

        return response()->json(['chat_id' => $chat->id]);
    }

    // Get chat messages
    public function getMessages($chatId)
    {
        $chat = Chat::findOrFail($chatId);
        $currentUserId = Auth::id();

        // Verify user is part of this chat
        if ($chat->user1_id != $currentUserId && $chat->user2_id != $currentUserId) {
            abort(403, 'Unauthorized');
        }

        // Mark messages as read
        Message::where('chat_id', $chatId)
            ->where('sender_id', '!=', $currentUserId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Mark related notifications as read
        \App\Models\Notification::where('user_id', $currentUserId)
            ->where('type', 'chat')
            ->where('data->chat_id', $chatId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $chat->messages()->with('sender:id,name,avatar_path')->get();

        return response()->json($messages);
    }

    // Send message
    public function sendMessage(Request $request, $chatId)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $chat = Chat::findOrFail($chatId);
        $currentUserId = Auth::id();

        // Verify user is part of this chat
        if ($chat->user1_id != $currentUserId && $chat->user2_id != $currentUserId) {
            abort(403, 'Unauthorized');
        }

        $message = Message::create([
            'chat_id' => $chatId,
            'sender_id' => $currentUserId,
            'message' => $request->message,
        ]);

        // Update chat last_message_at
        $chat->update(['last_message_at' => now()]);

        // Update user last_seen
        Auth::user()->update(['last_seen' => now()]);

        // Create notification for the recipient
        $recipientId = ($chat->user1_id == $currentUserId) ? $chat->user2_id : $chat->user1_id;
        $sender = User::find($currentUserId);

        // Create a notification for the recipient
        $notificationService = new \App\Services\NotificationService();
        $notificationService::send(
            $recipientId,
            'chat',
            'Pesan Baru dari ' . $sender->name,
            $request->message,
            [
                'chat_id' => $chatId,
                'message_id' => $message->id,
                'sender_id' => $currentUserId,
                'sender_name' => $sender->name
            ]
        );

        return response()->json([
            'success' => true,
            'message' => $message->load('sender:id,name,avatar_path')
        ]);
    }

    // Chat dengan pesan tertentu
    public function chatWithMessage($chatId, $messageId = null)
    {
        $currentUserId = Auth::id();

        $chat = Chat::with(['user1', 'user2'])->findOrFail($chatId);

        // Verify user is part of this chat
        if ($chat->user1_id != $currentUserId && $chat->user2_id != $currentUserId) {
            return redirect()->route('chat.index')->with('error', 'Unauthorized access to this chat');
        }

        $otherUser = $chat->getOtherUser($currentUserId);

        if ($messageId) {
            // Ambil pesan spesifik
            $message = Message::findOrFail($messageId);

            // Pastikan pesan ini bagian dari chat ini
            if ($message->chat_id !== $chatId) {
                return redirect()->route('chat.index')->with('error', 'Pesan tidak ditemukan dalam chat ini');
            }
        }

        $messages = $chat->messages()->with('sender:id,name,avatar_path')->orderBy('created_at', 'asc')->get();

        // Mark messages as read
        Message::where('chat_id', $chat->id)
            ->where('sender_id', '!=', $currentUserId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $users = User::where('id', '!=', $currentUserId)
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'avatar_path', 'division', 'role', 'last_seen')
            ->orderBy('name')
            ->get()
            ->map(function($user) {
                $user->is_online = $user->isOnline();
                return $user;
            });

        return view('chat.chat', compact('chat', 'otherUser', 'messages', 'users', 'messageId'));
    }

    // Get all chats for current user
    public function getChats()
    {
        $currentUserId = Auth::id();
        
        $chats = Chat::where('user1_id', $currentUserId)
            ->orWhere('user2_id', $currentUserId)
            ->with(['user1:id,name,avatar_path,last_seen', 'user2:id,name,avatar_path,last_seen'])
            ->withCount(['messages as unread_count' => function($q) use ($currentUserId) {
                $q->where('sender_id', '!=', $currentUserId)
                  ->where('is_read', false);
            }])
            ->with(['messages' => function($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('last_message_at', 'desc')
            ->get()
            ->map(function($chat) use ($currentUserId) {
                $otherUser = $chat->getOtherUser($currentUserId);
                $lastMessage = $chat->messages->first();
                
                return [
                    'id' => $chat->id,
                    'other_user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'avatar_path' => $otherUser->avatar_path,
                        'is_online' => $otherUser->isOnline(),
                    ],
                    'last_message' => $lastMessage ? [
                        'message' => $lastMessage->message,
                        'created_at' => $lastMessage->created_at,
                        'sender_id' => $lastMessage->sender_id,
                    ] : null,
                    'unread_count' => $chat->unread_count,
                ];
            });

        return response()->json($chats);
    }

    // Chat page
    public function index()
    {
        $currentUser = Auth::user();
        $users = User::where('id', '!=', $currentUser->id)
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'avatar_path', 'division', 'role', 'last_seen')
            ->orderBy('name')
            ->get()
            ->map(function($user) {
                $user->is_online = $user->isOnline();
                return $user;
            });

        return view('chat.index', compact('users'));
    }

    // Chat with specific user
    public function chatWith($userId)
    {
        $otherUser = User::findOrFail($userId);
        $currentUserId = Auth::id();

        if ($currentUserId == $userId) {
            return redirect()->route('chat.index')->with('error', 'Cannot chat with yourself');
        }

        $chat = Chat::where(function($q) use ($currentUserId, $userId) {
                $q->where('user1_id', $currentUserId)
                  ->where('user2_id', $userId);
            })
            ->orWhere(function($q) use ($currentUserId, $userId) {
                $q->where('user1_id', $userId)
                  ->where('user2_id', $currentUserId);
            })
            ->first();

        if (!$chat) {
            $user1Id = min($currentUserId, $userId);
            $user2Id = max($currentUserId, $userId);
            
            $chat = Chat::create([
                'user1_id' => $user1Id,
                'user2_id' => $user2Id,
            ]);
        }

        $messages = $chat->messages()->with('sender:id,name,avatar_path')->orderBy('created_at', 'asc')->get();

        // Mark messages as read
        Message::where('chat_id', $chat->id)
            ->where('sender_id', '!=', $currentUserId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $users = User::where('id', '!=', $currentUserId)
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'avatar_path', 'division', 'role', 'last_seen')
            ->orderBy('name')
            ->get()
            ->map(function($user) {
                $user->is_online = $user->isOnline();
                return $user;
            });

        return view('chat.chat', compact('chat', 'otherUser', 'messages', 'users'));
    }
}
