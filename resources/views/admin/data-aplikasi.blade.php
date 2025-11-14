@extends('admin.layout')

@section('title', 'Data Aplikasi')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Aplikasi</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Pengaturan dan konfigurasi aplikasi</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Settings Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-cog text-indigo-500 mr-2"></i>
                Pengaturan Umum
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Aplikasi</label>
                    <p class="text-gray-900 dark:text-white">{{ \App\Models\Setting::get('site_name', 'Sistem Manajemen Surat') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Notifikasi Email</label>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ \App\Models\Setting::get('email_notifications_enabled', true) ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                        {{ \App\Models\Setting::get('email_notifications_enabled', true) ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                Informasi Sistem
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Versi Aplikasi</label>
                    <p class="text-gray-900 dark:text-white">1.0.0</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Framework</label>
                    <p class="text-gray-900 dark:text-white">Laravel {{ app()->version() }}</p>
                </div>
            </div>
        </div>

        <!-- Backup & Restore -->
        <a href="{{ route('admin.backup-restore') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-200 group">
            <div class="flex items-center mb-4">
                <div class="h-12 w-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-database text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Backup & Restore</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kelola backup database</p>
                </div>
            </div>
            <div class="flex items-center text-indigo-600 dark:text-indigo-400 group-hover:translate-x-2 transition-transform duration-200">
                <span class="text-sm font-medium">Kelola Backup</span>
                <i class="fas fa-chevron-right ml-2"></i>
            </div>
        </a>
    </div>

    <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <p class="text-sm text-blue-800 dark:text-blue-200">
            <i class="fas fa-info-circle mr-2"></i>
            Untuk mengubah pengaturan aplikasi, silakan hubungi Super Admin.
        </p>
    </div>
</div>
@endsection

