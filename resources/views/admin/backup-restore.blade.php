@extends('admin.layout')

@section('title', 'Backup & Restore Database')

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

    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Backup & Restore Database</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Kelola backup dan restore database sistem</p>
            </div>
            <div class="flex items-center space-x-3">
                <form action="{{ route('admin.backup-restore.create') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                        <i class="fas fa-database mr-2"></i>
                        Buat Backup
                    </button>
                </form>
                <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Backup List -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                <i class="fas fa-list mr-2 text-indigo-500"></i>
                Daftar Backup
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama File</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ukuran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($backups as $backup)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $backup['filename'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">{{ number_format($backup['size'] / 1024, 2) }} KB</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">{{ $backup['created_at'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.backup-restore.download', $backup['filename']) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="Download">
                                    <i class="fas fa-download"></i> Download
                                </a>
                                <form action="{{ route('admin.backup-restore.restore') }}" method="POST" class="inline" onsubmit="return confirm('PERINGATAN: Restore akan mengganti semua data database dengan data dari backup. Apakah Anda yakin?');">
                                    @csrf
                                    <input type="hidden" name="filename" value="{{ $backup['filename'] }}">
                                    <button type="submit" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300" title="Restore">
                                        <i class="fas fa-undo"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('admin.backup-restore.delete', $backup['filename']) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus backup ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" title="Hapus">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <i class="fas fa-database text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                            <p class="text-gray-500 dark:text-gray-400">Belum ada backup database</p>
                            <p class="text-sm text-gray-400 dark:text-gray-500 mt-2">Klik tombol "Buat Backup" untuk membuat backup pertama</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Box -->
    <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-6">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
            <div class="text-sm text-blue-800 dark:text-blue-300">
                <p class="font-semibold mb-2">Informasi Backup & Restore:</p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Backup otomatis disimpan di folder storage/app/backups</li>
                    <li>Disarankan untuk membuat backup secara berkala (mingguan/bulanan)</li>
                    <li>Restore akan mengganti semua data database dengan data dari backup yang dipilih</li>
                    <li>Pastikan untuk membuat backup sebelum melakukan restore</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

