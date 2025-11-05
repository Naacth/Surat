@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
                <p class="text-gray-600 mt-2">Perbarui informasi profil Anda</p>
            </div>
            @php
                $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
            @endphp
            <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 max-w-3xl">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="flex items-center space-x-6">
                <div class="h-20 w-20 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                    @if(Auth::user()->avatar_path)
                        <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" alt="Avatar" class="h-full w-full object-cover">
                    @else
                        <i class="fas fa-user text-gray-400 text-3xl"></i>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Foto Profil</label>
                    <input type="file" name="avatar" accept="image/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">JPG/PNG, max 2MB</p>
                    @error('avatar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" value="{{ Auth::user()->email }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50" disabled>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="email_notifications" value="1" {{ old('email_notifications', Auth::user()->email_notifications) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label class="ml-2 block text-sm text-gray-700">
                    Aktifkan notifikasi email
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    
    <!-- Email Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 max-w-3xl mt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pengaturan Notifikasi Email</h2>
        
        <div class="space-y-6">
            <div>
                <h3 class="font-semibold text-gray-800 mb-4">Konfigurasi Email</h3>
                <p class="text-gray-600 mb-4">Notifikasi email dikelola oleh sistem dan Super Admin. Email Anda akan menerima notifikasi langsung dari sistem.</p>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email Anda</label>
                        <p class="text-gray-900">
                            {{ Auth::user()->email }}
                            ({{ Auth::user()->email_notifications ? 'Notifikasi Aktif' : 'Notifikasi Nonaktif' }})
                        </p>
                    </div>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h4 class="font-medium text-green-800 mb-2">Informasi Notifikasi Email:</h4>
                        <ul class="list-disc list-inside text-green-700 space-y-1 text-sm">
                            <li>Notifikasi email dikirim otomatis untuk surat baru</li>
                            <li>Notifikasi untuk disposisi dan tindakan yang diperlukan</li>
                            <li>Dashboard sistem tetap bisa diakses untuk informasi lengkap</li>
                            <li>Hubungi Super Admin jika email tidak masuk</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


