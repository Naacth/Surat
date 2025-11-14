@use('Illuminate\Support\Facades\Storage')
@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail Disposisi</h1>
                <p class="text-gray-600 mt-2">Surat: {{ $disposition->letter->subject }}</p>
            </div>
            <div class="flex items-center space-x-4">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('dispositions.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
                @can('update', $disposition)
                <a href="{{ route('dispositions.edit', $disposition) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Disposition Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-share-alt text-green-500 mr-2"></i>
                    Detail Disposisi
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari</label>
                        <p class="text-sm text-gray-900">{{ $disposition->fromUser->name }}</p>
                        <p class="text-xs text-gray-500">{{ $disposition->fromUser->division }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kepada</label>
                        <p class="text-sm text-gray-900">{{ $disposition->toUser->name }}</p>
                        <p class="text-xs text-gray-500">{{ $disposition->toUser->division }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $disposition->status === 'completed' ? 'bg-green-100 text-green-800' : ($disposition->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : ($disposition->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $disposition->status)) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $disposition->priority === 'urgent' ? 'bg-red-100 text-red-800' : ($disposition->priority === 'high' ? 'bg-orange-100 text-orange-800' : ($disposition->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($disposition->priority) }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jatuh Tempo</label>
                        <p class="text-sm text-gray-900">{{ $disposition->due_date->format('d/m/Y H:i') }}</p>
                    </div>
                    
                    @if($disposition->completed_at)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Selesai</label>
                        <p class="text-sm text-gray-900">{{ $disposition->completed_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Note -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-sticky-note text-green-500 mr-2"></i>
                    Catatan/Instruksi
                </h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $disposition->note }}</p>
                </div>
                
                <!-- Tanda Tangan dan Cap Perusahaan -->
                @php
                    $company = $disposition->letter->company ?? auth()->user()->company ?? \App\Models\Company::where('is_active', true)->first();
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

            <!-- Letter Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt text-blue-500 mr-2"></i>
                    Informasi Surat
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat</label>
                        <p class="text-sm text-gray-900">{{ $disposition->letter->letter_number }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat</label>
                        <p class="text-sm text-gray-900">{{ $disposition->letter->letter_type === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Perihal</label>
                        <p class="text-sm text-gray-900">{{ $disposition->letter->subject }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Surat</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $disposition->letter->status === 'completed' ? 'bg-green-100 text-green-800' : ($disposition->letter->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($disposition->letter->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('letters.show', $disposition->letter) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i>
                        Lihat Detail Surat
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Update -->
            @if($disposition->to_user_id === auth()->id())
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tasks text-green-500 mr-2"></i>
                    Update Status
                </h3>
                
                <div class="space-y-3">
                    @if($disposition->status === 'pending')
                    <button onclick="updateStatus('in_progress')" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-play mr-2"></i>
                        Mulai Kerjakan
                    </button>
                    @endif
                    
                    @if($disposition->status === 'in_progress')
                    <button onclick="updateStatus('completed')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-check mr-2"></i>
                        Tandai Selesai
                    </button>
                    @endif
                    
                    @if($disposition->status === 'pending' || $disposition->status === 'in_progress')
                    <button onclick="updateStatus('rejected')" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>
                        Tolak
                    </button>
                    @endif
                </div>
            </div>
            @endif

            <!-- Disposition Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-green-500 mr-2"></i>
                    Informasi Disposisi
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat</label>
                        <p class="text-sm text-gray-900">{{ $disposition->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Terakhir Diupdate</label>
                        <p class="text-sm text-gray-900">{{ $disposition->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sisa Waktu</label>
                        @php
                            $now = now();
                            $dueDate = $disposition->due_date;
                            $diff = $now->diffInDays($dueDate, false);
                        @endphp
                        @if($diff > 0)
                            <p class="text-sm text-green-600">{{ $diff }} hari lagi</p>
                        @elseif($diff == 0)
                            <p class="text-sm text-yellow-600">Hari ini</p>
                        @else
                            <p class="text-sm text-red-600">Terlambat {{ abs($diff) }} hari</p>
                        @endif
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
                    <a href="{{ route('letters.show', $disposition->letter) }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-file-alt mr-2"></i>
                        Lihat Surat
                    </a>
                    
                    @can('delete', $disposition)
                    <form action="{{ route('dispositions.destroy', $disposition) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus disposisi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center justify-center">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus Disposisi
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(status) {
    if (confirm('Apakah Anda yakin ingin mengubah status disposisi?')) {
        fetch(`/dispositions/{{ $disposition->id }}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
}
</script>
@endsection

