@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Live Chat</h1>
                    <p class="text-blue-100 text-lg">Chat dengan rekan kerja</p>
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
                    <a href="{{ route('chat.with', $user->id) }}" class="flex items-center p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 user-item" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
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
                        @if($user->is_online)
                        <span class="text-xs text-green-600 dark:text-green-400 font-medium">Online</span>
                        @endif
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="lg:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-12 text-center">
                <i class="fas fa-comments text-gray-300 dark:text-gray-500 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Pilih User untuk Memulai Chat</h3>
                <p class="text-gray-500 dark:text-gray-400">Klik pada user di daftar untuk memulai percakapan</p>
            </div>
        </div>
    </div>
</div>

<script>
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

