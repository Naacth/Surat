@extends('admin.layout')

@section('title', 'Data Master')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Master</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Kelola data master sistem</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Sub Menu Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Jenis Surat -->
        <a href="{{ route('admin.data-master.jenis-surat') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-200 group">
            <div class="flex items-center mb-4">
                <div class="h-12 w-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-envelope text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jenis Surat</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Surat Masuk, Surat Keluar, Disposisi</p>
                </div>
            </div>
            <div class="flex items-center text-indigo-600 dark:text-indigo-400 group-hover:translate-x-2 transition-transform duration-200">
                <span class="text-sm font-medium">Lihat Detail</span>
                <i class="fas fa-chevron-right ml-2"></i>
            </div>
        </a>

        <!-- Data Perusahaan -->
        <a href="{{ route('admin.data-master.data-perusahaan') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-200 group">
            <div class="flex items-center mb-4">
                <div class="h-12 w-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-building text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Data Perusahaan</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Informasi perusahaan</p>
                </div>
            </div>
            <div class="flex items-center text-indigo-600 dark:text-indigo-400 group-hover:translate-x-2 transition-transform duration-200">
                <span class="text-sm font-medium">Lihat Detail</span>
                <i class="fas fa-chevron-right ml-2"></i>
            </div>
        </a>

        <!-- Data Divisi -->
        <a href="{{ route('admin.data-master.data-divisi') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-200 group">
            <div class="flex items-center mb-4">
                <div class="h-12 w-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-sitemap text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Data Divisi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Divisi dan pengguna</p>
                </div>
            </div>
            <div class="flex items-center text-indigo-600 dark:text-indigo-400 group-hover:translate-x-2 transition-transform duration-200">
                <span class="text-sm font-medium">Lihat Detail</span>
                <i class="fas fa-chevron-right ml-2"></i>
            </div>
        </a>

        <!-- Data Jabatan -->
        <a href="{{ route('admin.data-master.data-jabatan') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-200 group">
            <div class="flex items-center mb-4">
                <div class="h-12 w-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-lg flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-200">
                    <i class="fas fa-briefcase text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Data Jabatan</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jabatan dan posisi</p>
                </div>
            </div>
            <div class="flex items-center text-indigo-600 dark:text-indigo-400 group-hover:translate-x-2 transition-transform duration-200">
                <span class="text-sm font-medium">Lihat Detail</span>
                <i class="fas fa-chevron-right ml-2"></i>
            </div>
        </a>
    </div>
</div>
@endsection

