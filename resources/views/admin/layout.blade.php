<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ \App\Models\Setting::get('site_name', 'Sistem Manajemen Surat') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @php
        $company = Auth::user()?->company ?? \App\Models\Company::where('is_active', true)->first();
        $faviconUrl = $company && $company->logo_path 
            ? asset('storage/' . $company->logo_path) . '?v=' . ($company->updated_at ? $company->updated_at->timestamp : time())
            : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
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
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-xl font-bold text-gray-800 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors duration-300">
                                @php($company = Auth::user()?->company ?? \App\Models\Company::query()->where('is_active', true)->first())
                                <div class="h-10 w-10 rounded-lg flex items-center justify-center overflow-hidden bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                                    @if($company && $company->logo_path)
                                        <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" class="h-full w-full object-contain">
                                    @else
                                        <i class="fas fa-user-shield text-white text-lg bg-indigo-500 dark:bg-indigo-600 p-1.5 rounded-md"></i>
                                    @endif
                                </div>
                                <span class="hidden sm:block">{{ $company?->name ?? 'Admin Panel' }}</span>
                            </a>
                        </div>

                        <!-- Right Side -->
                        <div class="flex items-center space-x-4">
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
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Admin</p>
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
                <div class="w-72 bg-white dark:bg-gray-800 shadow-lg min-h-screen border-r border-gray-200 dark:border-gray-700 relative">
                    <div class="p-6 pb-24">
                        <!-- Navigation Header -->
                        <div class="mb-8">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="h-10 w-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-bars text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Menu Admin</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Navigasi Utama</p>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Menu -->
                        <nav class="space-y-2">
                            <!-- Dashboard -->
                            <a href="{{ route('admin.dashboard') }}"
                               class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                      {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                <span>Dashboard</span>
                            </a>

                            <!-- Data Master -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-database mr-2"></i>
                                    Data Master
                                </h4>
                                <a href="{{ route('admin.data-master') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.data-master') && !request()->routeIs('admin.data-master.*') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-database mr-2"></i>
                                    <span>Master Data</span>
                                </a>

                                <!-- Sub Menu Data Master -->
                                <div class="ml-6 mt-2 space-y-1">
                                    <a href="{{ route('admin.data-master.jenis-surat') }}"
                                       class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out text-sm
                                              {{ request()->routeIs('admin.data-master.jenis-surat') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                        <i class="fas fa-envelope mr-2 text-xs"></i>
                                        <span>Jenis Surat</span>
                                    </a>

                                    <!-- Menu Data Perusahaan dengan submenu -->
                                    <div>
                                        <a href="{{ route('admin.data-master.data-perusahaan') }}"
                                           class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out text-sm
                                                  {{ (request()->routeIs('admin.data-master.data-perusahaan') || request()->routeIs('admin.signature-stamp')) ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                            <i class="fas fa-building mr-2 text-xs"></i>
                                            <span>Data Perusahaan</span>
                                        </a>

                                        <!-- Submenu Data Perusahaan -->
                                        <div class="ml-6 mt-1 space-y-1">
                                            <a href="{{ route('admin.data-master.data-perusahaan') }}"
                                               class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out text-xs
                                                      {{ request()->routeIs('admin.data-master.data-perusahaan') ? 'bg-indigo-50 text-indigo-600 font-medium dark:bg-indigo-900/20 dark:text-indigo-300' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-300' }}">
                                                <i class="fas fa-list mr-2 text-xs"></i>
                                                <span>Daftar Perusahaan</span>
                                            </a>
                                            <a href="{{ route('admin.signature-stamp') }}"
                                               class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out text-xs
                                                      {{ request()->routeIs('admin.signature-stamp') ? 'bg-indigo-50 text-indigo-600 font-medium dark:bg-indigo-900/20 dark:text-indigo-300' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-300' }}">
                                                <i class="fas fa-signature mr-2 text-xs"></i>
                                                <span>Tanda Tangan & Cap</span>
                                            </a>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.data-master.data-divisi') }}"
                                       class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out text-sm
                                              {{ request()->routeIs('admin.data-master.data-divisi') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                        <i class="fas fa-sitemap mr-2 text-xs"></i>
                                        <span>Data Divisi</span>
                                    </a>
                                </div>
                            </div>


                            <!-- Data Surat -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-envelope mr-2"></i>
                                    Data Surat
                                </h4>
                                <a href="{{ route('admin.data-surat') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.data-surat') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-envelope mr-2"></i>
                                    <span>Manajemen Surat</span>
                                </a>
                                <a href="{{ route('admin.arsip-surat') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.arsip-surat') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-archive mr-2"></i>
                                    <span>Arsip Surat Perbulan</span>
                                </a>
                            </div>

                            <!-- Data File -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-file mr-2"></i>
                                    Data File
                                </h4>
                                <a href="{{ route('admin.data-file') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.data-file') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-file mr-2"></i>
                                    <span>Manajemen File</span>
                                </a>
                            </div>

                            <!-- Data Laporan -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-chart-bar mr-2"></i>
                                    Data Laporan
                                </h4>
                                <a href="{{ route('admin.data-laporan') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.data-laporan') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-chart-bar mr-2"></i>
                                    <span>Laporan</span>
                                </a>
                            </div>

                            <!-- Data User -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-users mr-2"></i>
                                    Data User
                                </h4>
                                <a href="{{ route('admin.data-user') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.data-user') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-users mr-2"></i>
                                    <span>Manajemen User</span>
                                </a>
                            </div>

                            <!-- Kelompok Akses User -->
                            <div class="mt-8 mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4 flex items-center">
                                    <i class="fas fa-user-shield mr-2"></i>
                                    Kelompok Akses User
                                </h4>
                                <a href="{{ route('admin.kelompok-akses-user') }}"
                                   class="sidebar-link flex items-center px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                                          {{ request()->routeIs('admin.kelompok-akses-user') ? 'bg-indigo-100 text-indigo-600 font-semibold shadow-sm dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-indigo-600 dark:hover:text-indigo-400' }}">
                                    <i class="fas fa-user-shield mr-2"></i>
                                    <span>Akses User</span>
                                </a>
                            </div>
                        </nav>
                    </div>

                    <!-- User Info at Bottom -->
                    <div class="absolute bottom-6 left-6 right-6">
                        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-xl p-4 border border-indigo-100 dark:border-indigo-800">
                            <div class="flex items-center space-x-3">
                                <div class="h-10 w-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-shield text-white text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Admin</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-500">{{ Auth::user()->division ?? 'Sistem' }}</p>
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

    @stack('scripts')
</body>
</html>

