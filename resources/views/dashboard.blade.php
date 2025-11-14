@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
                    <p class="text-blue-100 text-lg">{{ ucfirst(Auth::user()->role) }} - {{ Auth::user()->division ?? 'Sistem' }}</p>
                    <p class="text-blue-200 text-sm mt-2">{{ date('l, d F Y') }}</p>
                </div>
                <div class="hidden md:block">
                    <i class="fas fa-chart-line text-6xl text-blue-200"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Letters -->
        <a href="{{ route('letters.index') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-600 cursor-pointer">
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
        <a href="{{ route('letters.index', ['type' => 'incoming']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-green-300 dark:hover:border-green-600 cursor-pointer">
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
        <a href="{{ route('letters.index', ['type' => 'outgoing']) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-purple-300 dark:hover:border-purple-600 cursor-pointer">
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
        <a href="{{ route('dispositions.index') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover-lift transition-all duration-300 hover:shadow-lg hover:border-orange-300 dark:hover:border-orange-600 cursor-pointer">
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

    <!-- Filter Surat Berdasarkan Tanggal Pengiriman (untuk Staff) -->
    @if(Auth::user()->isStaff())
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-filter text-blue-500 mr-2"></i>
            Filter Surat Berdasarkan Tanggal Pengiriman
        </h3>
        <form method="GET" action="{{ route('letters.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Surat</label>
                <select name="type" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-white">
                    <option value="incoming">Surat Masuk</option>
                    <option value="outgoing">Surat Keluar</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900 dark:text-white">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i>
                    Filter
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Aksi Cepat
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('letters.create') }}" class="flex items-center p-4 bg-blue-50 dark:bg-gray-700 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Buat Surat</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Surat baru</p>
                    </div>
                </a>

                <a href="{{ route('dispositions.create') }}" class="flex items-center p-4 bg-green-50 dark:bg-gray-700 rounded-lg hover:bg-green-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-green-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-share-alt text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Buat Disposisi</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Tugaskan surat</p>
                    </div>
                </a>

                <a href="{{ route('letters.index', ['type' => 'incoming']) }}" class="flex items-center p-4 bg-purple-50 dark:bg-gray-700 rounded-lg hover:bg-purple-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-inbox text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Surat Masuk</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Lihat surat masuk</p>
                    </div>
                </a>

                <a href="{{ route('letters.index', ['type' => 'outgoing']) }}" class="flex items-center p-4 bg-orange-50 dark:bg-gray-700 rounded-lg hover:bg-orange-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-paper-plane text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Surat Keluar</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Lihat surat keluar</p>
                    </div>
                </a>

                @if(Auth::user()->isStaff())
                <a href="{{ route('staff.data-laporan-divisi') }}" class="flex items-center p-4 bg-indigo-50 dark:bg-gray-700 rounded-lg hover:bg-indigo-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-indigo-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Laporan Divisi</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Statistik divisi</p>
                    </div>
                </a>

                <a href="{{ route('staff.arsip-surat') }}" class="flex items-center p-4 bg-amber-50 dark:bg-gray-700 rounded-lg hover:bg-amber-100 dark:hover:bg-gray-600 transition-colors duration-200 group">
                    <div class="h-10 w-10 bg-amber-500 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="fas fa-archive text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Arsip Surat</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Arsip perbulan</p>
                    </div>
                </a>
                @endif
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-history text-blue-500 mr-2"></i>
                Aktivitas Terbaru
            </h3>
            <div class="space-y-4">
                @forelse($recent_letters ?? [] as $letter)
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-200">
                    <div class="h-8 w-8 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-{{ $letter->letter_type === 'incoming' ? 'inbox' : 'paper-plane' }} text-blue-600 dark:text-blue-400 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $letter->subject }}</p>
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
</div>
@endsection