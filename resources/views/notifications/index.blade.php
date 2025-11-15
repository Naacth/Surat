@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-8 animate-fade-in">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Pemberitahuan</h1>
        <div class="flex items-center space-x-3">
            @php
                $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
            @endphp
            <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                @method('PATCH')
                <button class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 hover:text-blue-800 transition">
                    <i class="fas fa-check-double mr-2"></i> Tandai semua telah dibaca
                </button>
            </form>
            <button onclick="deleteAllNotifications()" class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-800 transition">
                <i class="fas fa-trash mr-2"></i> Hapus semua
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-200 divide-y">
        @forelse($notifications as $n)
        <div class="flex items-start space-x-3">
            <a href="{{ $n->type === 'letter' ? '/letters/' . data_get($n->data,'id') : ($n->type === 'disposition' ? '/dispositions/' . data_get($n->data,'id') : ($n->type === 'chat' ? '/chat/' . data_get($n->data,'chat_id') . '/message/' . data_get($n->data,'message_id') : '#')) }}"
               class="flex-1 block p-4 hover:bg-gray-50 transition {{ $n->read_at ? '' : 'bg-blue-50/50' }}">
                <div class="flex items-start space-x-3">
                    @php($thumb = data_get($n->data,'thumbnail_url'))
                    @if($thumb)
                        <div class="h-12 w-16 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="{{ $thumb }}" class="h-full w-full object-cover" alt="">
                        </div>
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas {{ $n->type === 'disposition' ? 'fa-share-alt' : ($n->type === 'letter' ? 'fa-envelope-open-text' : ($n->type === 'chat' ? 'fa-comments' : 'fa-bell')) }} text-base"></i>
                        </div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $n->title }}</p>
                            <span class="text-[11px] px-2 py-0.5 rounded-full capitalize
                                {{ $n->type === 'disposition' ? 'bg-green-100 text-green-700' :
                                   ($n->type === 'letter' ? 'bg-indigo-100 text-indigo-700' :
                                   ($n->type === 'chat' ? 'bg-purple-100 text-purple-700' :
                                   'bg-gray-100 text-gray-700')) }}">
                                {{ $n->type === 'chat' ? 'Pesan' : $n->type }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">{{ $n->message }}</p>
                        <p class="text-[11px] text-gray-500 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </a>
            <div class="flex-shrink-0">
                <button onclick="deleteNotification({{ $n->id }}, this)" class="mt-4 text-gray-400 hover:text-red-600 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="p-10 text-center text-gray-500">
            <i class="fas fa-bell-slash text-2xl mb-2"></i>
            <p>Tidak ada notifikasi</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>

<script>
function deleteNotification(notificationId, element) {
    if (!confirm('Apakah Anda yakin ingin menghapus notifikasi ini?')) {
        return;
    }

    fetch(`/notifications/${notificationId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            element.closest('.flex.items-start').remove();
        } else {
            alert('Gagal menghapus notifikasi: ' + (data.message || 'Tidak diketahui'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menghapus notifikasi: ' + error.message);
    });
}

function deleteAllNotifications() {
    if (!confirm('Apakah Anda yakin ingin menghapus semua notifikasi?')) {
        return;
    }

    fetch('/notifications', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal menghapus semua notifikasi: ' + (data.message || 'Tidak diketahui'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menghapus semua notifikasi: ' + error.message);
    });
}
</script>
@endsection
