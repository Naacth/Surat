<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon from Company Logo -->
    @php
        $company = auth()->user()?->company ?? \App\Models\Company::where('is_active', true)->first();
        $faviconUrl = $company && $company->logo_path 
            ? asset('storage/' . $company->logo_path) . '?v=' . ($company->updated_at ? $company->updated_at->timestamp : time())
            : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        .animate-fade-in { animation: fadeIn 0.5s ease-in-out; }
        .animate-slide-up { animation: slideUp 0.6s ease-out; }
        .animate-bounce-in { animation: bounceIn 0.8s ease-out; }
        .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .hover-scale { transition: transform 0.3s ease; }
        .hover-scale:hover { transform: scale(1.05); }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes bounceIn { 0% { opacity: 0; transform: scale(0.3); } 50% { opacity: 1; transform: scale(1.05); } 70% { transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
        .pulse-animation { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
        
        /* Enhanced Notification Styles */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .spinner-border {
            border: 2px solid #f3f3f3;
            border-radius: 50%;
            border-top: 2px solid #3498db;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Enhanced transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        .duration-200 { transition-duration: 200ms; }
        .duration-300 { transition-duration: 300ms; }

        .sidebar-link { 
            @apply flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-300 ease-in-out group relative;
        }
        .sidebar-link.active { 
            @apply bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/30 dark:to-indigo-900/30 text-blue-700 dark:text-blue-300 border-r-4 border-blue-500 shadow-sm;
        }
        .sidebar-link:hover { 
            @apply transform translate-x-1;
        }
        .sidebar-link i { 
            @apply mr-3 w-5 text-gray-400 dark:text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 transition-colors duration-200;
        }
        .sidebar-link.active i { 
            @apply text-blue-600 dark:text-blue-400;
        }

        .notification-badge {
            @apply absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center;
            animation: badgeBounce 1s ease-in-out infinite;
        }
        
        @keyframes badgeBounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-3px);
            }
            60% {
                transform: translateY(-2px);
            }
        }
        
        .bell-pulse {
            animation: bellPulse 2s infinite;
        }
        
        @keyframes bellPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .notification-dropdown { @apply fixed bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 z-50; max-height: 26rem; overflow-y: auto; }
        .notification-header { @apply px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between bg-white dark:bg-gray-800; }
        .notification-title { @apply text-sm font-semibold text-gray-900 dark:text-white; }
        .notification-actions a { @apply text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300; }
        .notification-item { @apply p-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200 cursor-pointer; }
        .notification-item:last-child { border-bottom: 0; }
        .notification-item.unread { @apply bg-blue-50/40 dark:bg-blue-900/20; }
        .notification-thumb { @apply h-10 w-12 rounded-md bg-gray-100 dark:bg-gray-700 flex items-center justify-center mr-3 shrink-0 overflow-hidden; }
        .notification-icon { @apply h-8 w-8 rounded-full flex items-center justify-center mr-3 shrink-0; }
        .notification-type { @apply inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium shrink-0; }
        .type-disposition { @apply bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300; }
        .type-letter { @apply bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300; }
        .type-system { @apply bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300; }
        .notification-time { @apply text-[11px] text-gray-500 dark:text-gray-400 mt-0.5; }
        .unread-dot { @apply h-2 w-2 bg-blue-500 rounded-full ml-2; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        @auth
            <!-- Top Navigation -->
            <nav class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-40">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <!-- Logo -->
                        <div class="flex items-center">
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 text-xl font-bold text-gray-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-300">
                                @php($company = Auth::user()?->company ?? \App\Models\Company::query()->where('is_active', true)->first())
                                <div class="h-10 w-10 rounded-lg flex items-center justify-center overflow-hidden bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                                    @if($company && $company->logo_path)
                                        <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" class="h-full w-full object-contain">
                                    @else
                                        <i class="fas fa-file-alt text-white text-lg bg-blue-500 dark:bg-blue-600 p-1.5 rounded-md"></i>
                                    @endif
                                </div>
                                <span class="hidden sm:block">{{ $company?->name ?? 'Surat Management' }}</span>
                            </a>
                        </div>

                        <!-- Right Side -->
                        <div class="flex items-center space-x-4">
                            <!-- Chat Button -->
                            <a href="{{ route('chat.index') }}" class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none transition-all duration-200 hover:scale-105 active:scale-95" title="Live Chat">
                                <i class="fas fa-comments text-gray-600 dark:text-gray-300"></i>
                            </a>

                            <!-- Notifications Dropdown -->
                            <div class="relative" x-data="notificationDropdown" @keydown.escape.window="open = false">
                            
                            <!-- Bell Button -->
                            <button 
                                @click="toggleDropdown()" 
                                class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none transition-all duration-200 hover:scale-105 active:scale-95"
                                :class="{ 'bg-blue-50 dark:bg-blue-900/20': open }"
                                aria-haspopup="true" 
                                :aria-expanded="open.toString()"
                                title="Notifikasi">
                                
                                <!-- Bell Icon -->
                                <i class="fas fa-bell text-gray-600 dark:text-gray-300 transition-all duration-200"
                                   :class="{ 
                                       'text-blue-600 dark:text-blue-400': open,
                                       'animate-pulse': unreadCount > 0
                                   }"></i>
                                
                                <!-- Notification Badge -->
                                <span x-show="unreadCount > 0" 
                                      class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-lg"
                                      x-text="unreadCount > 99 ? '99+' : unreadCount">
                                </span>

                                <!-- Unread Indicator -->
                                <span x-show="unreadCount > 0 && !open" 
                                      class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-400 border-2 border-white dark:border-gray-800 animate-ping">
                                </span>
                            </button>

                            <!-- Backdrop - Transparent overlay -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 @click="open = false"
                                 class="fixed inset-0 z-40"
                                 style="display: none;">
                            </div>

                            <!-- Notification Panel -->
                            <div x-show="open" 
                                 x-ref="dropdown"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform scale-95 translateY(-10px)"
                                 x-transition:enter-end="opacity-100 transform scale-100 translateY(0)"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 transform scale-100 translateY(0)"
                                 x-transition:leave-end="opacity-0 transform scale-95 translateY(-10px)"
                                 class="absolute z-50 mt-2 w-80 max-w-md right-0"
                                 style="display: none;">
                                
                                <!-- Card Container -->
                                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                                    
                                    <!-- Header -->
                                    <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <i class="fas fa-bell text-blue-600 dark:text-blue-400"></i>
                                                <span class="font-semibold text-gray-800 dark:text-white">Notifikasi</span>
                                                <span x-show="unreadCount > 0" 
                                                      class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 text-xs px-2 py-1 rounded-full font-medium"
                                                      x-text="unreadCount + ' baru'"></span>
                                            </div>
                                            <button @click="markAllRead()" 
                                                    class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium flex items-center space-x-1"
                                                    :disabled="unreadCount === 0">
                                                <i class="fas fa-check-double"></i>
                                                <span>Tandai Semua</span>
                                            </button>
                                        </div>
                                        
                                        <!-- Tab Navigation -->
                                        <div class="flex space-x-1 bg-gray-100 dark:bg-gray-700 rounded-lg p-1 mt-3">
                                            <button @click="activeTab = 'all'" 
                                                    class="flex-1 text-xs py-1.5 px-2 rounded-md font-medium transition-colors"
                                                    :class="activeTab === 'all' ? 'bg-white dark:bg-gray-600 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'">
                                                Semua
                                            </button>
                                            <button @click="activeTab = 'unread'" 
                                                    class="flex-1 text-xs py-1.5 px-2 rounded-md font-medium transition-colors"
                                                    :class="activeTab === 'unread' ? 'bg-white dark:bg-gray-600 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'">
                                                <span class="flex items-center justify-center space-x-1">
                                                    <span>Belum Dibaca</span>
                                                    <span x-show="unreadCount > 0" 
                                                          class="bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full"
                                                          x-text="unreadCount"></span>
                                                </span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Notification List -->
                                    <div class="max-h-80 overflow-y-auto">
                                        <!-- Loading State -->
                                        <div x-show="loading" class="p-4 text-center">
                                            <div class="flex items-center justify-center space-x-2 text-gray-500 dark:text-gray-400">
                                                <div class="animate-spin h-4 w-4 border-2 border-blue-600 border-t-transparent rounded-full"></div>
                                                <span class="text-sm">Memuat notifikasi...</span>
                                            </div>
                                        </div>

                                        <!-- Empty State -->
                                        <div x-show="!loading && notifications.length === 0" class="p-6 text-center">
                                            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-3">
                                                <i class="fas fa-bell-slash text-gray-400 text-xl"></i>
                                            </div>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada notifikasi</p>
                                            <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">Notifikasi akan muncul disini</p>
                                        </div>

                                        <!-- Notifications List -->
                                        <div x-show="!loading && notifications.length > 0" class="divide-y divide-gray-100 dark:divide-gray-700">
                                            <template x-for="notification in filteredNotifications" :key="notification.id">
                                                <div @click="markAsReadAndNavigate(notification)"
                                                     class="p-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group relative"
                                                     :class="{ 'bg-blue-50/30 dark:bg-blue-900/10 border-l-4 border-blue-500': !notification.read_at }">
                                                    
                                                    <!-- Notification Content -->
                                                    <div class="flex items-start space-x-3">
                                                        <!-- Icon -->
                                                        <div class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center"
                                                             :class="{
                                                                 'bg-green-100 text-green-600': notification.type === 'disposition',
                                                                 'bg-blue-100 text-blue-600': notification.type === 'letter',
                                                                 'bg-purple-100 text-purple-600': notification.type === 'chat',
                                                                 'bg-gray-100 text-gray-600': notification.type === 'system'
                                                             }">
                                                            <i :class="{
                                                                'fa-share-alt': notification.type === 'disposition',
                                                                'fa-envelope-open-text': notification.type === 'letter',
                                                                'fa-comments': notification.type === 'chat',
                                                                'fa-bell': notification.type === 'system'
                                                            }" class="fas text-sm"></i>
                                                        </div>
                                                        
                                                        <!-- Content -->
                                                        <div class="flex-1 min-w-0">
                                                            <div class="flex items-start justify-between">
                                                                <div class="flex-1">
                                                                    <p class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors"
                                                                       x-text="notification.title"></p>
                                                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2"
                                                                       x-text="notification.message"></p>
                                                                </div>
                                                                
                                                                <!-- Read Status & Time -->
                                                                <div class="flex items-center space-x-2 ml-2">
                                                                    <span x-show="!notification.read_at" 
                                                                          class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                                                    <span class="text-xs text-gray-500 dark:text-gray-400"
                                                                          x-text="formatTime(notification.created_at)"></span>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Type Badge -->
                                                            <div class="mt-2">
                                                                <span class="text-xs px-2 py-1 rounded-full font-medium"
                                                                      :class="{
                                                                          'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300': notification.type === 'disposition',
                                                                          'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300': notification.type === 'letter',
                                                                          'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300': notification.type === 'chat',
                                                                          'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300': notification.type === 'system'
                                                                      }"
                                                                      x-text="notification.type === 'chat' ? 'Pesan' : notification.type"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                        <a href="{{ route('notifications.page') }}" 
                                           class="block w-full text-center text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium py-2">
                                            Lihat Semua Notifikasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <!-- User Info & Logout -->
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('profile') }}" class="hidden sm:flex items-center space-x-2 hover:bg-gray-100 dark:hover:bg-gray-700 px-2 py-1 rounded-lg transition">
                                    <div class="h-8 w-8 rounded-full overflow-hidden bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 flex items-center justify-center">
                                        @if(Auth::user()->avatar_path)
                                            <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" alt="Avatar" class="h-full w-full object-cover object-center">
                                        @else
                                            <i class="fas fa-user text-white text-sm bg-gray-300 dark:bg-gray-600 p-1 rounded-full"></i>
                                        @endif
                                    </div>
                                    <div class="text-sm">
                                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ ucfirst(Auth::user()->role) }}</p>
                                    </div>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <button type="submit" class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400 transition-colors duration-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span class="hidden sm:block">Logout</span>
                                    </button>
                                </form>
                                <script>
                                    // Fallback jika CSRF token expired
                                    document.getElementById('logout-form')?.addEventListener('submit', function(e) {
                                        // Jika form gagal, coba refresh halaman dan submit lagi
                                        if (e.detail === false) {
                                            e.preventDefault();
                                            window.location.href = "{{ route('login') }}";
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Layout -->
            <div class="flex">
                <!-- Sidebar -->
                <div class="w-72 bg-white shadow-lg min-h-screen border-r border-gray-200 relative">
                    <div class="p-6 pb-24">
                        <!-- Navigation Header -->
                        <div class="mb-8">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="h-10 w-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-bars text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">Menu</h3>
                                    <p class="text-xs text-gray-500">Navigasi Utama</p>
                                </div>
                            </div>
                        </div>

                      <!-- Navigation Menu -->
<nav class="space-y-2">
    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
              {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600 font-semibold shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-blue-600' }}">
        <i class="fas fa-tachometer-alt mr-2"></i>
        <span>Dashboard</span>
    </a>

    <!-- Surat Section -->
    <div class="mt-8 mb-4">
        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
            <i class="fas fa-envelope mr-2"></i>
            Manajemen Surat
        </h4>

        <a href="{{ route('letters.index', ['type' => 'incoming']) }}"
           class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                  {{ request()->routeIs('letters.*') && request('type') == 'incoming'
                      ? 'bg-blue-100 text-blue-600 font-semibold shadow-sm'
                      : 'text-gray-600 hover:bg-gray-100 hover:text-blue-600' }}">
            <i class="fas fa-inbox mr-2"></i>
            <span>Surat Masuk</span>
        </a>

        <a href="{{ route('letters.index', ['type' => 'outgoing']) }}"
           class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                  {{ request()->routeIs('letters.*') && request('type') == 'outgoing'
                      ? 'bg-blue-100 text-blue-600 font-semibold shadow-sm'
                      : 'text-gray-600 hover:bg-gray-100 hover:text-blue-600' }}">
            <i class="fas fa-paper-plane mr-2"></i>
            <span>Surat Keluar</span>
        </a>
    </div>

    <!-- Disposisi Section -->
    <div class="mt-8 mb-4">
        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
            <i class="fas fa-share-alt mr-2"></i>
            Workflow
        </h4>

        <a href="{{ route('dispositions.index') }}"
           class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                  {{ request()->routeIs('dispositions.*')
                      ? 'bg-blue-100 text-blue-600 font-semibold shadow-sm'
                      : 'text-gray-600 hover:bg-gray-100 hover:text-blue-600' }}">
            <i class="fas fa-tasks mr-2"></i>
            <span>Disposisi</span>
        </a>
    </div>
</nav>

                            

                            <!-- Pengaturan Section (Admin & Staff IT/Media Kreatif only) -->
                            @can('manage-company')
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-cog mr-2"></i>
                                    Pengaturan
                                </h4>
                                
                                <a href="{{ route('company.edit') }}" class="sidebar-link {{ request()->routeIs('company.*') ? 'active' : '' }}">
                                    <div class="flex items-center">
                                        <i class="fas fa-building"></i>
                                        <span>Pengaturan Perusahaan</span>
                                    </div>
                                </a>
                                
                                <!-- Link Super Admin hanya untuk superadmin -->
                                @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link {{ request()->routeIs('superadmin.*') ? 'active' : '' }}">
                                    <div class="flex items-center">
                                        <i class="fas fa-crown"></i>
                                        <span>Super Admin Panel</span>
                                    </div>
                                </a>
                                @endif
                                
                                <!-- Link Admin Dashboard untuk admin biasa -->
                                @if(auth()->user()->isRegularAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                    <div class="flex items-center">
                                        <i class="fas fa-user-shield"></i>
                                        <span>Admin Panel</span>
                                    </div>
                                </a>
                                @endif
                            </div>
                            @endcan

                        </nav>
                    </div>

                    <!-- User Info at Bottom -->
                    <div class="absolute bottom-6 left-6 right-6">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                            <div class="flex items-center space-x-3">
                                <div class="h-10 w-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-600">{{ ucfirst(Auth::user()->role) }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->division ?? 'Sistem' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page Content -->
                <div class="flex-1 p-8">
                    @if (session('success'))
                        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 px-4 py-3 rounded-lg flex items-start animate-fade-in">
                            <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 px-4 py-3 rounded-lg animate-fade-in">
                            <div class="font-semibold mb-1"><i class="fas fa-times-circle mr-2"></i>Terjadi kesalahan:</div>
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>
        @else
            @yield('content')
        @endauth
    </div>

    <!-- Alpine.js for interactivity -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Enhanced Notification System -->
    <script>
        // Enhanced notification system dengan Alpine.js
        document.addEventListener('alpine:init', () => {
            Alpine.data('notificationDropdown', () => ({
                open: false,
                loading: false,
                notifications: [],
                unreadCount: 0,
                activeTab: 'all',
                refreshInterval: null,

                init() {
                    this.loadNotifications();
                    this.startAutoRefresh();
                    
                    // Listen for new notifications
                    window.addEventListener('notification-received', (event) => {
                        this.handleNewNotification(event.detail);
                    });
                },

                toggleDropdown() {
                    this.open = !this.open;
                    if (this.open) {
                        this.loadNotifications();
                        // Focus pada dropdown untuk accessibility
                        this.$nextTick(() => {
                            const dropdown = this.$refs.dropdown;
                            if (dropdown) {
                                dropdown.focus();
                            }
                        });
                    }
                },

                get filteredNotifications() {
                    if (this.activeTab === 'unread') {
                        return this.notifications.filter(n => !n.read_at);
                    }
                    return this.notifications;
                },

                async loadNotifications() {
                    if (this.loading) return;
                    
                    this.loading = true;
                    try {
                        const response = await fetch('/api/notifications');
                        const data = await response.json();
                        
                        this.notifications = data.notifications || [];
                        this.unreadCount = data.unread_count || 0;
                        
                    } catch (error) {
                        console.error('Error loading notifications:', error);
                        this.showToast('Error memuat notifikasi', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async markAsRead(notification) {
                    try {
                        const response = await fetch(`/notifications/${notification.id}/read`, {
                            body: JSON.stringify({}),
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            method: 'PATCH',
                        });

                        if (response.ok) {
                            notification.read_at = new Date().toISOString();
                            this.unreadCount = Math.max(0, this.unreadCount - 1);
                        }
                    } catch (error) {
                        console.error('Error marking notification as read:', error);
                    }
                },

                async markAllRead() {
                    if (this.unreadCount === 0) return;

                    try {
                        const response = await fetch('{{ route("notifications.read-all") }}', {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            // Update all notifications to read
                            this.notifications.forEach(notification => {
                                notification.read_at = new Date().toISOString();
                            });
                            this.unreadCount = 0;
                            this.showToast('Semua notifikasi telah ditandai sebagai sudah dibaca', 'success');
                        }
                    } catch (error) {
                        console.error('Error marking all as read:', error);
                        this.showToast('Error menandai notifikasi', 'error');
                    }
                },

                markAsReadAndNavigate(notification) {
                    this.markAsRead(notification);
                    this.open = false;

                    // Navigate to relevant page
                    setTimeout(() => {
                        if (notification.type === 'letter') {
                            window.location.href = `/letters/${notification.data?.id || ''}`;
                        } else if (notification.type === 'disposition') {
                            window.location.href = `/dispositions/${notification.data?.id || ''}`;
                        } else if (notification.type === 'chat') {
                            window.location.href = `/chat/${notification.data?.chat_id || ''}/message/${notification.data?.message_id || ''}`;
                        } else {
                            window.location.href = '/dashboard';
                        }
                    }, 100);
                },

                handleNewNotification(notification) {
                    this.notifications.unshift(notification);
                    this.unreadCount++;
                    
                    // Show toast notification
                    this.showToast(notification.title, 'info');
                    
                    // Play notification sound if available
                    this.playNotificationSound();
                },

                formatTime(dateString) {
                    const date = new Date(dateString);
                    const now = new Date();
                    const diff = now - date;
                    
                    if (diff < 60000) return 'Baru saja';
                    if (diff < 3600000) return `${Math.floor(diff / 60000)} menit yang lalu`;
                    if (diff < 86400000) return `${Math.floor(diff / 3600000)} jam yang lalu`;
                    return date.toLocaleDateString('id-ID');
                },

                startAutoRefresh() {
                    // Refresh every 30 seconds
                    this.refreshInterval = setInterval(() => {
                        if (!this.open) {
                            this.loadNotifications();
                        }
                    }, 30000);

                    // Clear interval when component is destroyed
                    document.addEventListener('beforeunload', () => {
                        if (this.refreshInterval) {
                            clearInterval(this.refreshInterval);
                        }
                    });
                },

                playNotificationSound() {
                    // Simple notification sound using Audio Context
                    try {
                        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                        const oscillator = audioContext.createOscillator();
                        const gainNode = audioContext.createGain();
                        
                        oscillator.connect(gainNode);
                        gainNode.connect(audioContext.destination);
                        
                        oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                        oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);
                        
                        gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);
                        
                        oscillator.start(audioContext.currentTime);
                        oscillator.stop(audioContext.currentTime + 0.2);
                    } catch (error) {
                        // Ignore audio errors (user interaction required)
                    }
                },

                showToast(message, type = 'info') {
                    const colors = {
                        success: 'bg-green-500',
                        error: 'bg-red-500',
                        info: 'bg-blue-500',
                        warning: 'bg-yellow-500'
                    };

                    const toast = document.createElement('div');
                    toast.className = `fixed top-4 right-4 ${colors[type]} text-white px-4 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
                    toast.innerHTML = `
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-bell text-sm"></i>
                            <span class="text-sm font-medium">${message}</span>
                            <button onclick="this.parentElement.parentElement.remove()" class="text-white/70 hover:text-white">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    `;
                    
                    document.body.appendChild(toast);
                    
                    // Animate in
                    setTimeout(() => {
                        toast.classList.remove('translate-x-full');
                        toast.classList.add('translate-x-0');
                    }, 100);
                    
                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        toast.classList.remove('translate-x-0');
                        toast.classList.add('translate-x-full');
                        setTimeout(() => toast.remove(), 300);
                    }, 5000);
                }
            }));
        });

        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        // Utility functions
        function triggerNewNotification(newNotification) {
            document.dispatchEvent(new CustomEvent('notification-received', {
                detail: newNotification
            }));
        }

        // Global function untuk ditest dari console
        window.testNotification = function() {
            triggerNewNotification({
                id: Date.now(),
                title: 'Test Notification',
                message: 'Notification berhasil ditambahkan',
                type: 'system',
                created_at: new Date().toISOString(),
                read_at: null
            });
        };
    </script>

    @stack('scripts')
</body>
</html>
