@extends('admin.layout')

@section('title', 'Kelompok Akses User')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Kelompok Akses User</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Kelompok dan akses pengguna berdasarkan role dan divisi</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- By Role -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-user-tag text-indigo-500 mr-2"></i>
                Kelompok Berdasarkan Role
            </h3>
            <div class="space-y-3">
                @forelse($usersByRole as $group)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $group->role === 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' : ($group->role === 'pimpinan' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300') }}">
                            {{ ucfirst($group->role) }}
                        </span>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $group->count }}</span>
                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400">Tidak ada data</p>
                @endforelse
            </div>
        </div>

        <!-- By Division -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-building text-purple-500 mr-2"></i>
                Kelompok Berdasarkan Divisi
            </h3>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($usersByDivision as $group)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-building text-gray-400 mr-2"></i>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $group->division }}</span>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $group->count }}</span>
                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400">Tidak ada data</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

