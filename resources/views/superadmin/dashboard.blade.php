@extends('superadmin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Super Admin</h1>
        <p class="text-gray-600 mt-2">Kelola seluruh sistem manajemen surat Anda</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-blue-100">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Total Pengguna</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-green-100">
                    <i class="fas fa-building text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Total Perusahaan</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_companies'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-purple-100">
                    <i class="fas fa-cog text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Nama Situs</h3>
                    <p class="text-lg font-bold text-gray-900 truncate">{{ $stats['site_name'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-lg bg-indigo-100">
                    <i class="fas fa-envelope text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-sm font-medium text-gray-500">Email Notifications</h3>
                    <p class="text-lg font-bold text-gray-900">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            {{ $stats['email_notifications_enabled'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $stats['email_notifications_enabled'] ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('superadmin.users') }}" class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center hover:bg-blue-100 transition-colors duration-200">
                <i class="fas fa-users text-blue-600 text-3xl mb-3"></i>
                <h3 class="font-semibold text-gray-900">Manajemen Akun</h3>
                <p class="text-gray-600 text-sm mt-2">Tambah, edit, atau hapus akun pengguna</p>
            </a>

            <a href="{{ route('superadmin.companies') }}" class="bg-green-50 border border-green-200 rounded-lg p-6 text-center hover:bg-green-100 transition-colors duration-200">
                <i class="fas fa-building text-green-600 text-3xl mb-3"></i>
                <h3 class="font-semibold text-gray-900">Manajemen Perusahaan</h3>
                <p class="text-gray-600 text-sm mt-2">Tambah, edit, atau hapus data perusahaan</p>
            </a>

            <a href="{{ route('superadmin.settings') }}" class="bg-purple-50 border border-purple-200 rounded-lg p-6 text-center hover:bg-purple-100 transition-colors duration-200">
                <i class="fas fa-cog text-purple-600 text-3xl mb-3"></i>
                <h3 class="font-semibold text-gray-900">Pengaturan Website</h3>
                <p class="text-gray-600 text-sm mt-2">Konfigurasi nama situs dan notifikasi email</p>
            </a>
        </div>
    </div>

    <!-- Information Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Tentang Super Admin Panel</h2>
            <p class="text-gray-600 mb-4">
                Super Admin Panel memungkinkan Anda untuk mengelola secara menyeluruh sistem manajemen surat ini. 
                Dengan panel ini, Anda dapat mengelola akun pengguna, pengaturan perusahaan, dan konfigurasi sistem.
            </p>
            <ul class="text-gray-600 space-y-2">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>CRUD manajemen akun pengguna</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Konfigurasi nama dan logo perusahaan</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Sistem notifikasi email terintegrasi</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Konfigurasi sistem secara menyeluruh</span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Status Email Notifications</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Konfigurasi</label>
                    <span id="email-status" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        {{ $stats['email_notifications_enabled'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $stats['email_notifications_enabled'] ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfigurasi Email</label>
                    <p class="text-gray-600">
                        {{ $stats['email_notifications_enabled'] ? 
                            'Notifikasi email sedang aktif dan siap untuk mengirimkan pemberitahuan.' : 
                            'Notifikasi email sedang tidak aktif. Aktifkan untuk mengirim notifikasi kepada pengguna.' }}
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Driver Email</label>
                    <p class="text-gray-600">{{ $stats['mail_config_status']['driver'] ?? 'log' }}</p>
                </div>
                
                <div>
                    <a href="{{ route('superadmin.settings') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-cog mr-2"></i> Konfigurasi Email
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Email notification status will be handled by SuperAdmin settings page
// This script is no longer needed since we moved to email notifications
</script>
@endsection