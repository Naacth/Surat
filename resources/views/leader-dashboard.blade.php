@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Dashboard Pimpinan</h1>
                    <p class="text-purple-100 text-lg">Selamat datang, {{ Auth::user()->name }}!</p>
                    <p class="text-purple-200 text-sm mt-2">{{ Auth::user()->position }} - {{ Auth::user()->division }}</p>
                    <p class="text-purple-200 text-sm">{{ date('l, d F Y') }}</p>
                </div>
                <div class="hidden md:block">
                    <i class="fas fa-crown text-6xl text-purple-200"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Letters -->
        <a href="{{ route('leader.letters') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-600 cursor-pointer">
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
        <a href="{{ route('leader.letters', ['type' => 'incoming']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-green-300 dark:hover:border-green-600 cursor-pointer">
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
        <a href="{{ route('leader.letters', ['type' => 'outgoing']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-purple-300 dark:hover:border-purple-600 cursor-pointer">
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
        <a href="{{ route('leader.dispositions', ['status' => 'pending']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-orange-300 dark:hover:border-orange-600 cursor-pointer">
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

    <!-- Additional Statistics for Leaders -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Completed Letters -->
        <a href="{{ route('leader.letters', ['status' => 'completed']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-green-300 dark:hover:border-green-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Surat Selesai</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['completed_letters'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Total Dispositions -->
        <a href="{{ route('leader.dispositions') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-indigo-300 dark:hover:border-indigo-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Total Disposisi</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_dispositions'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-share-alt text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Completed Dispositions -->
        <a href="{{ route('leader.dispositions', ['status' => 'completed']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-emerald-300 dark:hover:border-emerald-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Disposisi Selesai</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['completed_dispositions'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-double text-emerald-600 dark:text-emerald-400 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Pending Letters -->
        <a href="{{ route('leader.letters', ['status' => 'pending']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-yellow-300 dark:hover:border-yellow-600 cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Surat Pending</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['pending_letters'] ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-yellow-600 dark:text-yellow-400 text-xl"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Aksi Cepat - Dashboard Pimpinan
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <a href="{{ route('leader.letters') }}" class="flex items-center p-4 bg-blue-50 dark:bg-gray-700 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-list text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Semua Surat</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Lihat semua surat</p>
                    </div>
                </a>

                <a href="{{ route('leader.dispositions') }}" class="flex items-center p-4 bg-green-50 dark:bg-gray-700 rounded-lg hover:bg-green-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-green-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-share-alt text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Semua Disposisi</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Lihat semua disposisi</p>
                    </div>
                </a>

                <a href="{{ route('letters.create') }}" class="flex items-center p-4 bg-purple-50 dark:bg-gray-700 rounded-lg hover:bg-purple-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Buat Surat</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Surat baru</p>
                    </div>
                </a>

                <a href="{{ route('dispositions.create') }}" class="flex items-center p-4 bg-orange-50 dark:bg-gray-700 rounded-lg hover:bg-orange-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-share-alt text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Buat Disposisi</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Tugaskan surat</p>
                    </div>
                </a>

                <a href="{{ route('leader.data-file') }}" class="flex items-center p-4 bg-indigo-50 dark:bg-gray-700 rounded-lg hover:bg-indigo-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-indigo-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-folder text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Data File</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Kelola file lampiran</p>
                    </div>
                </a>

                <a href="{{ route('leader.data-laporan') }}" class="flex items-center p-4 bg-pink-50 dark:bg-gray-700 rounded-lg hover:bg-pink-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-pink-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Data Laporan</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Statistik & laporan</p>
                    </div>
                </a>

                <a href="{{ route('leader.data-user') }}" class="flex items-center p-4 bg-teal-50 dark:bg-gray-700 rounded-lg hover:bg-teal-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-teal-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-users text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Data User</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Lihat data user</p>
                    </div>
                </a>

                <a href="{{ route('leader.data-perusahaan') }}" class="flex items-center p-4 bg-cyan-50 dark:bg-gray-700 rounded-lg hover:bg-cyan-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-cyan-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Data Perusahaan</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Profil perusahaan</p>
                    </div>
                </a>

                <a href="{{ route('leader.arsip-surat') }}" class="flex items-center p-4 bg-amber-50 dark:bg-gray-700 rounded-lg hover:bg-amber-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-amber-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-archive text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Arsip Surat</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Arsip perbulan</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-history text-blue-500 mr-2"></i>
                Aktivitas Terbaru - Semua Staff
            </h3>
            <div class="space-y-4">
                @forelse($recent_letters ?? [] as $letter)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-200">
                    <div class="h-8 w-8 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-{{ $letter->letter_type === 'incoming' ? 'inbox' : 'paper-plane' }} text-blue-600 dark:text-blue-400 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $letter->subject }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Oleh: {{ $letter->creator->name ?? 'Unknown' }} 
                            ({{ $letter->creator->division ?? 'N/A' }})
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $letter->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $letter->status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : ($letter->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                        {{ ucfirst($letter->status) }}
                    </span>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Division List with Quick Access -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-building text-purple-500 mr-2"></i>
            Daftar Divisi - Akses Cepat Surat & Disposisi
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($staff_stats['division_list'] ?? [] as $division)
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700/50 dark:to-gray-800/50 rounded-xl p-5 border border-gray-200 dark:border-gray-600 hover:shadow-lg transition-all duration-300">
                <!-- Division Header -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-building text-white text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ $division['division'] }}</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                <i class="fas fa-users mr-1"></i>{{ $division['staff_count'] }} Staff
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-white dark:bg-gray-700 rounded-lg p-3">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-envelope text-blue-500 text-sm"></i>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Total Surat</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $division['total_letters'] }}</p>
                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <span class="text-green-600 dark:text-green-400">
                                <i class="fas fa-arrow-down mr-1"></i>{{ $division['incoming_letters'] }}
                            </span>
                            <span class="text-blue-600 dark:text-blue-400">
                                <i class="fas fa-arrow-up mr-1"></i>{{ $division['outgoing_letters'] }}
                            </span>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-700 rounded-lg p-3">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-share-alt text-purple-500 text-sm"></i>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Disposisi</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $division['total_dispositions'] }}</p>
                        <div class="text-xs mt-1">
                            <span class="text-orange-600 dark:text-orange-400">
                                <i class="fas fa-clock mr-1"></i>Pending: {{ $division['pending_dispositions'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <a href="{{ route('leader.letters', ['division' => $division['division']]) }}" 
                       class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-xs font-medium py-2 px-3 rounded-lg transition-colors duration-200 text-center">
                        <i class="fas fa-file-alt mr-1"></i>Lihat Surat
                    </a>
                    <a href="{{ route('leader.dispositions', ['division' => $division['division']]) }}" 
                       class="flex-1 bg-purple-500 hover:bg-purple-600 text-white text-xs font-medium py-2 px-3 rounded-lg transition-colors duration-200 text-center">
                        <i class="fas fa-share-alt mr-1"></i>Lihat Disposisi
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <i class="fas fa-building text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada divisi</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
