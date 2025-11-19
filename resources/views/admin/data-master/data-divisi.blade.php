@extends('admin.layout')

@section('title', 'Data Divisi')

@section('content')
<div class="animate-fade-in">
    @if(session('success'))
        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 px-4 py-3 rounded-lg flex items-start animate-fade-in">
            <i class="fas fa-check-circle mr-2 mt-0.5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 px-4 py-3 rounded-lg flex items-start animate-fade-in">
            <i class="fas fa-exclamation-circle mr-2 mt-0.5"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif
    <!-- Header -   ->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Divisi</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Divisi dan pengguna per divisi</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.data-master.data-divisi.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Divisi
                </a>
                <a href="{{ route('admin.data-master') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
                <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Divisions Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($allDivisions as $division)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-purple-500 to-pink-600">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-sitemap mr-2"></i>
                        {{ $division->name ?? $division->division ?? 'Unknown' }}
                    </h3>
                    <div class="flex items-center space-x-2">
                        <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                            {{ isset($divisionUsers[$division->name ?? $division->division ?? '']) ? count($divisionUsers[$division->name ?? $division->division ?? '']) : 0 }} User
                        </span>
                        @php
                            $divisionId = $division->id ?? null;
                            $divisionName = $division->name ?? $division->division ?? 'Unknown';
                        @endphp
                        @if($divisionId)
                        <a href="{{ route('admin.data-master.data-divisi.edit', $divisionId) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-medium transition-all shadow-sm hover:shadow-md flex items-center" title="Edit Divisi">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.data-master.data-divisi.delete', $divisionId) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus divisi \"{{ $divisionName }}\"? Semua user yang menggunakan divisi ini tidak akan terpengaruh, namun divisi akan dihapus dari daftar.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-medium transition-all shadow-sm hover:shadow-md flex items-center" title="Hapus Divisi">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            <div class="px-6 py-4">
                @if(isset($division->description) && $division->description)
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $division->description }}</p>
                @endif
                <div class="space-y-3">
                    @foreach($divisionUsers[$division->name ?? $division->division ?? ''] ?? [] as $user)
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' : ($user->role === 'pimpinan' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @if(empty($divisionUsers[$division->name ?? $division->division ?? '']))
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Tidak ada user di divisi ini</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-sitemap text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Belum ada divisi</p>
        </div>
        @endforelse
    </div>
</div>
@endsection

