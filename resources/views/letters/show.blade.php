@use('Illuminate\Support\Facades\Storage')
@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $letter->subject }}</h1>
                <p class="text-gray-600 mt-2">{{ $letter->letter_number }}</p>
            </div>
            <div class="flex items-center space-x-4">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                @if($isIncoming)
                    <a href="{{ route('incoming-letters') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Surat Masuk
                    </a>
                @elseif($isOutgoing)
                    <a href="{{ route('outgoing-letters') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Surat Keluar
                    </a>
                @else
                    <a href="{{ route('letters.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                @endif
                @can('update', $letter)
                @if($isOutgoing)  <!-- Hanya surat keluar yang bisa diedit -->
                <a href="{{ route('letters.edit', $letter) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                @endif
                @if($isOutgoing && $letter->status === 'draft')
                <form action="{{ route('letters.send', $letter) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin mengirim surat ini? Setelah dikirim, surat akan muncul di kotak masuk penerima dan tidak dapat diedit.');">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Surat
                    </button>
                </form>
                @endif
                @endcan
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Letter Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt text-blue-500 mr-2"></i>
                    Detail Surat
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat</label>
                        @if($isIncoming)
                            <p class="text-sm text-gray-900">Surat Masuk (Untuk Anda)</p>
                        @elseif($isOutgoing)
                            <p class="text-sm text-gray-900">Surat Keluar (Dari Anda)</p>
                        @else
                            <p class="text-sm text-gray-900">{{ $letter->letter_type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}</p>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $letter->status === 'completed' ? 'bg-green-100 text-green-800' : ($letter->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($letter->status) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $letter->priority === 'urgent' ? 'bg-red-100 text-red-800' : ($letter->priority === 'high' ? 'bg-orange-100 text-orange-800' : ($letter->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($letter->priority) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                        <p class="text-sm text-gray-900">{{ $letter->division ?? '-' }}</p>
                    </div>
                    
                    @if($letter->letter_type === 'incoming')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pengirim</label>
                        <p class="text-sm text-gray-900">{{ $letter->sender ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Terima</label>
                        <p class="text-sm text-gray-900">{{ $letter->date_received?->format('d/m/Y') ?? '-' }}</p>
                    </div>
                    @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penerima</label>
                        <p class="text-sm text-gray-900">{{ $letter->recipient ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kirim</label>
                        <p class="text-sm text-gray-900">{{ $letter->date_sent?->format('d/m/Y') ?? '-' }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Letter Content -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-align-left text-blue-500 mr-2"></i>
                    Isi Surat
                </h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $letter->content }}</p>
                </div>
                
                <!-- Tanda Tangan dan Cap Perusahaan -->
                @php
                    $company = $letter->company ?? auth()->user()->company ?? \App\Models\Company::where('is_active', true)->first();
                @endphp
                @if($company && ($company->signature_path || $company->stamp_path))
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex items-end justify-end space-x-8">
                        @if($company->signature_path && Storage::disk('public')->exists($company->signature_path))
                        <div class="text-center">
                            <p class="text-sm text-gray-600 mb-2">Tanda Tangan</p>
                            <img src="{{ asset('storage/' . $company->signature_path) }}" alt="Tanda Tangan" class="h-20 object-contain">
                        </div>
                        @endif
                        @if($company->stamp_path && Storage::disk('public')->exists($company->stamp_path))
                        <div class="text-center">
                            <p class="text-sm text-gray-600 mb-2">Cap/Stempel</p>
                            <img src="{{ asset('storage/' . $company->stamp_path) }}" alt="Cap/Stempel" class="h-20 object-contain">
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Dispositions -->
            @if($letter->dispositions->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-share-alt text-green-500 mr-2"></i>
                    Disposisi ({{ $letter->dispositions->count() }})
                </h3>
                
                <div class="space-y-4">
                    @foreach($letter->dispositions as $disposition)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="text-sm font-medium text-gray-900">{{ $disposition->fromUser->name }}</span>
                                <i class="fas fa-arrow-right text-gray-400"></i>
                                <span class="text-sm font-medium text-gray-900">{{ $disposition->toUser->name }}</span>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $disposition->status === 'completed' ? 'bg-green-100 text-green-800' : ($disposition->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : ($disposition->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $disposition->status)) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">{{ $disposition->note }}</p>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>Prioritas: {{ ucfirst($disposition->priority) }}</span>
                            <span>Jatuh Tempo: {{ $disposition->due_date->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Letter Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Informasi Surat
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat Oleh</label>
                        <p class="text-sm text-gray-900">{{ $letter->creator->name }}</p>
                        <p class="text-xs text-gray-500">{{ $letter->creator->division }}</p>
                    </div>
                    
                    @if($letter->assignee)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ditugaskan Kepada</label>
                        <p class="text-sm text-gray-900">{{ $letter->assignee->name }}</p>
                        <p class="text-xs text-gray-500">{{ $letter->assignee->division }}</p>
                    </div>
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat</label>
                        <p class="text-sm text-gray-900">{{ $letter->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Terakhir Diupdate</label>
                        <p class="text-sm text-gray-900">{{ $letter->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tools text-green-500 mr-2"></i>
                    Aksi
                </h3>
                
                <div class="space-y-3">
                    @if($isOutgoing || auth()->user()->isAdmin() || auth()->user()->isDirektur())
                    <a href="{{ route('dispositions.create') }}?letter={{ $letter->id }}" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-share-alt mr-2"></i>
                        Buat Disposisi
                    </a>
                    @endif
                    
                    @if($letter->file_path)
                    <a href="{{ route('letters.download', $letter) }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-download mr-2"></i>
                        Download File
                    </a>
                    @endif

                    @if($letter->attachment_link)
                    <a href="{{ $letter->attachment_link }}" target="_blank" rel="noopener" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-link mr-2"></i>
                        Buka Link Lampiran
                    </a>
                    @endif
                    
                    @can('delete', $letter)
                    <form action="{{ route('letters.destroy', $letter) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center justify-center">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus Surat
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

