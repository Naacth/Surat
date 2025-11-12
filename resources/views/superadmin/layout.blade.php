<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Admin Panel') - {{ \App\Models\Setting::get('site_name', 'Sistem Manajemen Surat') }}</title>
    @php
        $company = \App\Models\Company::where('is_active', true)->first();
        $faviconUrl = $company && $company->logo_path 
            ? asset('storage/' . $company->logo_path) . '?v=' . ($company->updated_at ? $company->updated_at->timestamp : time())
            : asset('favicon.ico');
    @endphp
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-xl font-bold text-blue-600">Super Admin Panel</span>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="{{ route('superadmin.dashboard') }}" class="border-b-2 border-blue-500 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                        <a href="{{ route('superadmin.users') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-users mr-2"></i> Manajemen Akun
                        </a>
                        <a href="{{ route('superadmin.companies') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-building mr-2"></i> Perusahaan
                        </a>
                        <a href="{{ route('superadmin.settings') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium">
                            <i class="fas fa-cog mr-2"></i> Pengaturan
                        </a>
                        <!-- WhatsApp menu removed -->
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="ml-3 relative">
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-700">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline" id="logout-form">
                                @csrf
                                <button type="submit" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-sign-out-alt"></i>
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
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <script>
        // Email notification system is now handled through Settings page
        // WhatsApp functionality has been completely removed
    </script>
    
    @yield('scripts')
</body>
</html>