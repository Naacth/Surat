@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl p-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Data File</h1>
                    <p class="text-purple-100 text-lg">Kelola semua file lampiran surat</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('leader.dashboard') }}" class="bg-white/30 hover:bg-white/40 text-white px-6 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 flex items-center font-medium border-2 border-white/50">
                        <i class="fas fa-home mr-2"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Jenis File -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <form method="GET" action="{{ route('leader.data-file') }}" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori Berdasarkan Jenis File</label>
                <select name="file_type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="all" {{ request('file_type') == 'all' ? 'selected' : '' }}>Semua Jenis File</option>
                    <option value="word" {{ request('file_type') == 'word' ? 'selected' : '' }}>Word (.doc/.docx)</option>
                    <option value="excel" {{ request('file_type') == 'excel' ? 'selected' : '' }}>Excel (.xls/.xlsx)</option>
                    <option value="pdf" {{ request('file_type') == 'pdf' ? 'selected' : '' }}>PDF (.pdf)</option>
                    <option value="image" {{ request('file_type') == 'image' ? 'selected' : '' }}>Gambar (.jpg/.png)</option>
                    <option value="link" {{ request('file_type') == 'link' ? 'selected' : '' }}>Link (Tautan Online)</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Files Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Surat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jenis File</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">File</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Link</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Pembuat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($letters as $letter)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $letter->subject }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $letter->letter_number }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $fileExt = $letter->file_path ? strtolower(pathinfo($letter->file_path, PATHINFO_EXTENSION)) : null;
                                $fileType = 'link';
                                $fileIcon = 'fa-link';
                                $fileColor = 'indigo';
                                
                                if ($fileExt) {
                                    if (in_array($fileExt, ['doc', 'docx'])) {
                                        $fileType = 'Word';
                                        $fileIcon = 'fa-file-word';
                                        $fileColor = 'blue';
                                    } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                                        $fileType = 'Excel';
                                        $fileIcon = 'fa-file-excel';
                                        $fileColor = 'green';
                                    } elseif ($fileExt == 'pdf') {
                                        $fileType = 'PDF';
                                        $fileIcon = 'fa-file-pdf';
                                        $fileColor = 'red';
                                    } elseif (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                                        $fileType = 'Gambar';
                                        $fileIcon = 'fa-file-image';
                                        $fileColor = 'purple';
                                    }
                                } elseif ($letter->attachment_link) {
                                    $fileType = 'Link';
                                    $fileIcon = 'fa-link';
                                    $fileColor = 'indigo';
                                }
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-{{ $fileColor }}-100 text-{{ $fileColor }}-800 dark:bg-{{ $fileColor }}-900/30 dark:text-{{ $fileColor }}-300">
                                <i class="fas {{ $fileIcon }} mr-1"></i>
                                {{ $fileType }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($letter->file_path)
                                <div class="flex items-center text-sm text-gray-900 dark:text-white">
                                    <i class="fas {{ $fileIcon }} text-{{ $fileColor }}-500 mr-2"></i>
                                    {{ basename($letter->file_path) }}
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($letter->attachment_link)
                                <a href="{{ $letter->attachment_link }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm">
                                    <i class="fas fa-link mr-1"></i>Buka Link
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            {{ $letter->creator->name ?? 'Unknown' }}
                            <div class="text-xs text-gray-400">{{ $letter->creator->division ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-3">
                                <a href="{{ route('letters.show', $letter) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($letter->file_path)
                                <a href="{{ route('letters.download', $letter) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-file text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                            <p class="text-gray-500 dark:text-gray-400">Belum ada file</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($letters->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $letters->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

