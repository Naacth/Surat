@extends('admin.layout')

@section('content')
<div class="animate-fade-in">
    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Dashboard Admin</h1>
                    <p class="text-indigo-100 text-lg">Selamat datang, {{ Auth::user()->name }}!</p>
                    <p class="text-indigo-200 text-sm mt-2">{{ ucfirst(Auth::user()->role) }} - {{ Auth::user()->division ?? 'Sistem' }}</p>
                    <p class="text-indigo-200 text-sm">{{ date('l, d F Y') }}</p>
                </div>
                <div class="hidden md:block">
                    <i class="fas fa-user-shield text-6xl text-indigo-200"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Letters -->
        <a href="{{ route('admin.data-surat') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Surat</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_letters'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-alt text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Incoming Letters -->
        <a href="{{ route('admin.data-surat', ['type' => 'incoming']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-green-300 dark:hover:border-green-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Surat Masuk</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['incoming_letters'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-inbox text-green-600 dark:text-green-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Outgoing Letters -->
        <a href="{{ route('admin.data-surat', ['type' => 'outgoing']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-purple-300 dark:hover:border-purple-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Surat Keluar</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['outgoing_letters'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-paper-plane text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Pending Dispositions -->
        <a href="{{ route('admin.data-surat', ['status' => 'pending']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-orange-300 dark:hover:border-orange-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Disposisi Pending</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['pending_dispositions'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Additional Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <a href="{{ route('admin.data-user') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-indigo-300 dark:hover:border-indigo-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Total User</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_users'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Staff Count -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Staff</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['staff_count'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Pimpinan Count -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Pimpinan</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['pimpinan_count'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-crown text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">User Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['active_users'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-green-600 dark:text-green-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
            Menu Admin
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            <a href="{{ route('admin.data-aplikasi') }}" class="flex flex-col items-center p-4 bg-blue-50 dark:bg-gray-700 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-blue-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data Aplikasi</p>
            </a>

            <a href="{{ route('admin.data-master') }}" class="flex flex-col items-center p-4 bg-green-50 dark:bg-gray-700 rounded-lg hover:bg-green-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-green-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-database text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data Master</p>
            </a>

            <a href="{{ route('admin.data-surat') }}" class="flex flex-col items-center p-4 bg-purple-50 dark:bg-gray-700 rounded-lg hover:bg-purple-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-purple-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data Surat</p>
            </a>

            <a href="{{ route('admin.data-file') }}" class="flex flex-col items-center p-4 bg-orange-50 dark:bg-gray-700 rounded-lg hover:bg-orange-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-orange-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-file text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data File</p>
            </a>

            <a href="{{ route('admin.data-laporan') }}" class="flex flex-col items-center p-4 bg-red-50 dark:bg-gray-700 rounded-lg hover:bg-red-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-red-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-chart-bar text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data Laporan</p>
            </a>

            <a href="{{ route('admin.data-user') }}" class="flex flex-col items-center p-4 bg-indigo-50 dark:bg-gray-700 rounded-lg hover:bg-indigo-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-indigo-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-users text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Data User</p>
            </a>

            <a href="{{ route('admin.kelompok-akses-user') }}" class="flex flex-col items-center p-4 bg-teal-50 dark:bg-gray-700 rounded-lg hover:bg-teal-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-teal-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-user-shield text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Kelompok Akses User</p>
            </a>

            <a href="{{ route('admin.backup-restore') }}" class="flex flex-col items-center p-4 bg-emerald-50 dark:bg-gray-700 rounded-lg hover:bg-emerald-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-emerald-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-database text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Backup & Restore</p>
            </a>

            <a href="{{ route('admin.arsip-surat') }}" class="flex flex-col items-center p-4 bg-amber-50 dark:bg-gray-700 rounded-lg hover:bg-amber-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                <div class="h-10 w-10 bg-amber-500 rounded-lg flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-archive text-white"></i>
                </div>
                <p class="font-medium text-gray-900 dark:text-white text-sm text-center">Arsip Surat</p>
            </a>
        </div>
    </div>
</div>
@endsection

