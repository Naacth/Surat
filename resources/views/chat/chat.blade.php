@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('chat.index') }}" class="bg-white/30 hover:bg-white/40 text-white px-4 py-2 rounded-lg transition-all duration-200">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <div class="h-12 w-12 rounded-full overflow-hidden bg-white flex items-center justify-center">
                                @if($otherUser->avatar_path)
                                    <img src="{{ asset('storage/' . $otherUser->avatar_path) }}" alt="{{ $otherUser->name }}" class="h-full w-full object-cover">
                                @else
                                    <i class="fas fa-user text-blue-600 text-lg"></i>
                                @endif
                            </div>
                            @if($otherUser->is_online)
                            <span class="absolute bottom-0 right-0 h-4 w-4 bg-green-500 border-2 border-white rounded-full"></span>
                            @else
                            <span class="absolute bottom-0 right-0 h-4 w-4 bg-gray-400 border-2 border-white rounded-full"></span>
                            @endif
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold">{{ $otherUser->name }}</h1>
                            <p class="text-blue-100 text-sm">
                                {{ $otherUser->is_online ? 'Online' : 'Offline' }}
                                @if(!$otherUser->is_online && $otherUser->last_seen)
                                    • Terakhir aktif {{ $otherUser->last_seen->diffForHumans() }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-white/30 hover:bg-white/40 text-white px-6 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 flex items-center font-medium border-2 border-white/50">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- User List -->
        <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <i class="fas fa-users mr-2 text-blue-500"></i>
                    Daftar User
                </h3>
            </div>
            <div class="overflow-y-auto max-h-[600px]">
                <div class="p-2">
                    <input type="text" id="searchUsers" placeholder="Cari user..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white mb-3">
                </div>
                <div class="space-y-1 p-2" id="usersList">
                    @foreach($users as $user)
                    <a href="{{ route('chat.with', $user->id) }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 {{ $user->id == $otherUser->id ? 'bg-blue-50 dark:bg-blue-900/20' : '' }} user-item" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                        <div class="relative">
                            <div class="h-10 w-10 rounded-full overflow-hidden bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                                @if($user->avatar_path)
                                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                @else
                                    <i class="fas fa-user text-white text-sm"></i>
                                @endif
                            </div>
                            @if($user->is_online)
                            <span class="absolute bottom-0 right-0 h-3 w-3 bg-green-500 border-2 border-white dark:border-gray-800 rounded-full"></span>
                            @else
                            <span class="absolute bottom-0 right-0 h-3 w-3 bg-gray-400 border-2 border-white dark:border-gray-800 rounded-full"></span>
                            @endif
                        </div>
                        <div class="ml-3 flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user->division ?? 'N/A' }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Chat Messages -->
        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 flex flex-col" style="height: 600px;">
            <!-- Messages Container -->
            <div id="messagesContainer" class="flex-1 overflow-y-auto p-6 space-y-4" style="max-height: calc(600px - 80px);">
                @foreach($messages as $message)
                <div class="flex {{ $message->sender_id == Auth::id() ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
                    <div class="flex items-start space-x-2 max-w-[70%]">
                        @if($message->sender_id != Auth::id())
                        <div class="h-8 w-8 rounded-full overflow-hidden bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center flex-shrink-0">
                            @if($message->sender->avatar_path)
                                <img src="{{ asset('storage/' . $message->sender->avatar_path) }}" alt="{{ $message->sender->name }}" class="h-full w-full object-cover">
                            @else
                                <i class="fas fa-user text-white text-xs"></i>
                            @endif
                        </div>
                        @endif
                        <div class="{{ $message->sender_id == Auth::id() ? 'bg-blue-500 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white' }} rounded-lg px-4 py-2">
                            @if($message->sender_id != Auth::id())
                            <p class="text-xs font-semibold mb-1">{{ $message->sender->name }}</p>
                            @endif
                            <p class="text-sm whitespace-pre-wrap">{{ $message->message }}</p>
                            <p class="text-xs mt-1 opacity-70">{{ $message->created_at->format('H:i') }}</p>
                        </div>
                        @if($message->sender_id == Auth::id())
                        <div class="h-8 w-8 rounded-full overflow-hidden bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center flex-shrink-0">
                            @if(Auth::user()->avatar_path)
                                <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}" class="h-full w-full object-cover">
                            @else
                                <i class="fas fa-user text-white text-xs"></i>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Message Input -->
            <div class="border-t border-gray-200 dark:border-gray-700 p-4">
                <form id="messageForm" class="flex items-center space-x-3">
                    @csrf
                    <input type="text" id="messageInput" placeholder="Ketik pesan..." class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const chatId = {{ $chat->id }};
const currentUserId = {{ Auth::id() }};
const initialMessageId = {{ $messageId ?? 'null' }};

// Auto scroll to bottom
function scrollToBottom() {
    const container = document.getElementById('messagesContainer');
    container.scrollTop = container.scrollHeight;
}

// Scroll to specific message
function scrollToMessage(messageId) {
    const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
    if (messageElement) {
        messageElement.classList.add('bg-yellow-100', 'dark:bg-yellow-900/50'); // Highlight the message
        messageElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Remove highlight after 2 seconds
        setTimeout(() => {
            messageElement.classList.remove('bg-yellow-100', 'dark:bg-yellow-900/50');
        }, 2000);
    }
}

// Initial scroll
if (initialMessageId) {
    // Give some time for messages to load, then scroll to specific message
    setTimeout(() => scrollToMessage(initialMessageId), 500);
} else {
    scrollToBottom();
}

// Send message
document.getElementById('messageForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const input = document.getElementById('messageInput');
    const message = input.value.trim();

    if (!message) return;

    try {
        const response = await fetch(`/api/chat/${chatId}/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: message })
        });

        const data = await response.json();
        if (data.success) {
            input.value = '';
            // Reload messages
            loadMessages();
        }
    } catch (error) {
        console.error('Error:', error);
    }
});

// Load messages
async function loadMessages() {
    try {
        const response = await fetch(`/api/chat/${chatId}/messages`);
        const messages = await response.json();
        
        const container = document.getElementById('messagesContainer');
        container.innerHTML = messages.map(msg => {
            const isOwn = msg.sender_id == currentUserId;
            return `
                <div class="flex ${isOwn ? 'justify-end' : 'justify-start'}" data-message-id="${msg.id}">
                    <div class="flex items-start space-x-2 max-w-[70%]">
                        ${!isOwn ? `
                        <div class="h-8 w-8 rounded-full overflow-hidden bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center flex-shrink-0">
                            ${msg.sender.avatar_path ? `<img src="/storage/${msg.sender.avatar_path}" alt="${msg.sender.name}" class="h-full w-full object-cover">` : `<i class="fas fa-user text-white text-xs"></i>`}
                        </div>
                        ` : ''}
                        <div class="${isOwn ? 'bg-blue-500 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white'} rounded-lg px-4 py-2">
                            ${!isOwn ? `<p class="text-xs font-semibold mb-1">${msg.sender.name}</p>` : ''}
                            <p class="text-sm whitespace-pre-wrap">${msg.message}</p>
                            <p class="text-xs mt-1 opacity-70">${new Date(msg.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</p>
                        </div>
                        ${isOwn ? `
                        <div class="h-8 w-8 rounded-full overflow-hidden bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-white text-xs"></i>
                        </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }).join('');
        
        scrollToBottom();
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

// Update last seen periodically
setInterval(() => {
    fetch('/api/chat/update-last-seen', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    });
}, 30000); // Every 30 seconds

// Poll for new messages every 2 seconds
setInterval(loadMessages, 2000);

// Check for new notifications
function checkNewNotifications() {
    // Call the notifications dropdown update function if exists
    if (window.Alpine && document.querySelector('[x-data]')) {
        // Find the notifications component and update it
        const notificationComponents = document.querySelectorAll('[x-data*="notifications"]');
        notificationComponents.forEach(el => {
            if (el.__x && el.__x.$data && typeof el.__x.$data.loadNotifications === 'function') {
                el.__x.$data.loadNotifications();
            }
        });
    }
    // Alternative: manually fetch and update notification count
    else {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                // Update notification count in navbar if exists
                const notificationBadge = document.querySelector('[x-data] [x-text*="notificationCount"]');
                if (notificationBadge) {
                    const unreadCount = data.notifications.filter(n => !n.read_at).length;
                    // Update the text content
                    const parentComponent = notificationBadge.closest('[x-data]');
                    if (parentComponent && parentComponent.__x) {
                        parentComponent.__x.$data.unreadCount = unreadCount;
                    }
                }
            })
            .catch(error => console.error('Error fetching notifications:', error));
    }
}

// Check for new notifications periodically
setInterval(checkNewNotifications, 5000); // Check every 5 seconds

// Search users
document.getElementById('searchUsers')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const userItems = document.querySelectorAll('.user-item');
    
    userItems.forEach(item => {
        const name = item.getAttribute('data-name');
        const email = item.getAttribute('data-email');
        
        if (name.includes(searchTerm) || email.includes(searchTerm)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>
@endsection

