@extends('admin.layout')

@section('title', 'Arsip Surat Perbulan')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Arsip Surat Perbulan</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Lihat arsip surat yang dikelompokkan per bulan</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.data-surat') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-envelope mr-2"></i>
                    Manajemen Surat
                </a>
                <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filter by Month -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <form method="GET" action="{{ route('admin.arsip-surat') }}" class="flex items-end space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pilih Bulan</label>
                <select name="month" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white" onchange="this.form.submit()">
                    <option value="">Semua Bulan</option>
                    @foreach($availableMonths as $month)
                        <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                            {{ date('F Y', strtotime($month . '-01')) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    @if(request('month') && isset($monthlyLetters[$selectedMonth]))
        <!-- Selected Month Details -->
        @php($monthData = $monthlyLetters[$selectedMonth])
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $monthData['month_name'] }}</h2>
                <div class="flex items-center space-x-4">
                    <span class="bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300 px-4 py-2 rounded-lg font-semibold">
                        Total: {{ $monthData['total'] }} Surat
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-blue-600 dark:text-blue-400 font-medium">Surat Masuk</p>
                                <p class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ $monthData['incoming'] }}</p>
                            </div>
                            <i class="fas fa-inbox text-blue-500 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-green-600 dark:text-green-400 font-medium">Surat Keluar</p>
                                <p class="text-2xl font-bold text-green-900 dark:text-green-100">{{ $monthData['outgoing'] }}</p>
                            </div>
                            <i class="fas fa-paper-plane text-green-500 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-purple-600 dark:text-purple-400 font-medium">Selesai</p>
                                <p class="text-2xl font-bold text-purple-900 dark:text-purple-100">{{ $monthData['completed'] }}</p>
                            </div>
                            <i class="fas fa-check-circle text-purple-500 text-2xl"></i>
                        </div>
                    </div>
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-yellow-600 dark:text-yellow-400 font-medium">Pending</p>
                                <p class="text-2xl font-bold text-yellow-900 dark:text-yellow-100">{{ $monthData['pending'] }}</p>
                            </div>
                            <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                        </div>
                    </div>
            </div>

            <!-- Letters Table for Selected Month -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Surat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Pembuat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($monthData['letters'] as $letter)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $letter->subject }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $letter->letter_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $letter->letter_type === 'incoming' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' }}">
                                    {{ $letter->letter_type === 'incoming' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-white">{{ $letter->creator->name ?? 'Unknown' }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $letter->creator->division ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $letter->status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : ($letter->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                    {{ ucfirst($letter->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $letter->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('letters.show', $letter) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <i class="fas fa-inbox text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                                <p class="text-gray-500 dark:text-gray-400">Tidak ada surat pada bulan ini</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif(request('month'))
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-inbox text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Tidak ada surat pada bulan yang dipilih</p>
        </div>
    @else
        <!-- All Months Overview -->
        <div class="space-y-6">
            @forelse($monthlyLetters as $month => $monthData)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-600">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            {{ $monthData['month_name'] }}
                        </h3>
                        <a href="{{ route('admin.arsip-surat', ['month' => $month]) }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            <i class="fas fa-eye mr-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-blue-600 dark:text-blue-400 font-medium">Surat Masuk</p>
                                    <p class="text-xl font-bold text-blue-900 dark:text-blue-100">{{ $monthData['incoming'] }}</p>
                                </div>
                                <i class="fas fa-inbox text-blue-500"></i>
                            </div>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-green-600 dark:text-green-400 font-medium">Surat Keluar</p>
                                    <p class="text-xl font-bold text-green-900 dark:text-green-100">{{ $monthData['outgoing'] }}</p>
                                </div>
                                <i class="fas fa-paper-plane text-green-500"></i>
                            </div>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-purple-600 dark:text-purple-400 font-medium">Selesai</p>
                                    <p class="text-xl font-bold text-purple-900 dark:text-purple-100">{{ $monthData['completed'] }}</p>
                                </div>
                                <i class="fas fa-check-circle text-purple-500"></i>
                            </div>
                        </div>
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-yellow-600 dark:text-yellow-400 font-medium">Pending</p>
                                    <p class="text-xl font-bold text-yellow-900 dark:text-yellow-100">{{ $monthData['pending'] }}</p>
                                </div>
                                <i class="fas fa-clock text-yellow-500"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            Total: <strong class="text-gray-900 dark:text-white">{{ $monthData['total'] }}</strong> surat
                        </span>
                        <a href="{{ route('admin.arsip-surat', ['month' => $month]) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-medium">
                            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                <i class="fas fa-archive text-gray-300 dark:text-gray-500 text-4xl mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada arsip surat</p>
            </div>
            @endforelse
        </div>
    @endif
</div>
@endsection

