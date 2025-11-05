@extends('superadmin.layout')

@section('title', 'Pengaturan Website')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Pengaturan Website</h1>
                <p class="text-gray-600 mt-2">Konfigurasi nama situs dan notifikasi email</p>
            </div>
            <a href="{{ route('superadmin.dashboard') }}" class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 py-3 rounded-lg hover:from-purple-600 hover:to-pink-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Pengaturan Umum -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Pengaturan Umum</h2>
            
            <form action="{{ route('superadmin.settings.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Situs</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $site_name) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('site_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="email_notifications_enabled" id="email_notifications_enabled" value="1" {{ old('email_notifications_enabled', $email_notifications_enabled) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                    <label for="email_notifications_enabled" class="ml-2 block text-sm text-gray-900">Aktifkan Notifikasi Email</label>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <!-- Status Email Configuration -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Status Konfigurasi Email</h2>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <span class="text-sm font-medium text-gray-900">Status Konfigurasi</span>
                        <p class="text-xs text-gray-500">Server dan pengaturan email</p>
                    </div>
                    <span id="mail-config-status" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($mail_config_status['status'] === 'configured') bg-green-100 text-green-800 
                        @elseif($mail_config_status['status'] === 'log_only') bg-yellow-100 text-yellow-800 
                        @else bg-red-100 text-red-800 @endif">
                        @if($mail_config_status['status'] === 'configured') Siap 
                        @elseif($mail_config_status['status'] === 'log_only') Log Mode 
                        @else Perlu Konfigurasi @endif
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Driver:</span>
                        <span class="font-medium">{{ $mail_config_status['driver'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">From:</span>
                        <span class="font-medium">{{ $mail_config_status['from_address'] }}</span>
                    </div>
                    @if($mail_config_status['driver'] === 'smtp')
                    <div>
                        <span class="text-gray-600">Host:</span>
                        <span class="font-medium">{{ $mail_config_status['host'] }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Port:</span>
                        <span class="font-medium">{{ $mail_config_status['port'] }}</span>
                    </div>
                    @endif
                </div>

                @if($mail_config_status['status'] === 'not_configured')
                <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">Langkah Setup Email:</h4>
                    <ol class="text-xs text-blue-800 space-y-1 list-decimal list-inside">
                        <li>Buat file .env atau edit konfigurasi mail</li>
                        <li>Set MAIL_FROM_ADDRESS dengan email perusahaan</li>
                        <li>Konfigurasi SMTP (Gmail, Outlook, dll)</li>
                        <li>Lihat EMAIL_SETUP.md untuk panduan lengkap</li>
                    </ol>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Email Notification Management -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Kelola Notifikasi Email</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Kirim Email ke Pengguna Tertentu -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">Kirim Email ke Pengguna Tertentu</h3>
                
                <form id="send-single-email-form" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Pengguna</label>
                        <select name="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">-- Pilih Pengguna --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subjek Email</label>
                        <input type="text" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan subjek email" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Notifikasi</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="system">Sistem</option>
                            <option value="letter">Surat</option>
                            <option value="disposition">Disposisi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan isi pesan email" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-200">
                        Kirim Email
                    </button>
                </form>
            </div>

            <!-- Kirim Email Massal -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">Kirim Email Massal</h3>
                
                <form id="send-bulk-email-form" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subjek Email</label>
                        <input type="text" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan subjek email" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Notifikasi</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="system">Sistem</option>
                            <option value="letter">Surat</option>
                            <option value="disposition">Disposisi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan isi pesan email" required></textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="include_inactive" id="include_inactive" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                        <label for="include_inactive" class="ml-2 block text-sm text-gray-900">Termasuk pengguna tidak aktif</label>
                    </div>

                   <script>
                        document.getElementById('send-single-email-form').addEventListener('submit', async function(e) {
                            e.preventDefault();
                            
                            const formData = new FormData(this);
                            const submitBtn = this.querySelector('button[type="submit"]');
                            const originalText = submitBtn.textContent;
                            
                            submitBtn.disabled = true;
                            submitBtn.textContent = 'Mengirim...';
                            
                            try {
                                const response = await fetch('{{ route("superadmin.email.send-notification") }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    }
                                });
                                
                                const result = await response.json();
                                
                                if (result.success) {
                                    showNotification('success', result.message);
                                    this.reset();
                                } else {
                                    showNotification('error', result.message);
                                }
                            } catch (error) {
                                showNotification('error', 'Terjadi kesalahan: ' + error.message);
                            }
                            
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalText;
                        });

                        document.getElementById('send-bulk-email-form').addEventListener('submit', async function(e) {
                            e.preventDefault();
                            
                            const formData = new FormData(this);
                            const submitBtn = this.querySelector('button[type="submit"]');
                            const originalText = submitBtn.textContent;
                            
                            submitBtn.disabled = true;
                            submitBtn.textContent = 'Mengirim...';
                            
                            try {
                                const response = await fetch('{{ route("superadmin.email.send-bulk-notification") }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                    }
                                });
                                
                                const result = await response.json();
                                
                                if (result.success) {
                                    showNotification('success', result.message);
                                    this.reset();
                                } else {
                                    showNotification('error', result.message);
                                }
                            } catch (error) {
                                showNotification('error', 'Terjadi kesalahan: ' + error.message);
                            }
                            
                            submitBtn.disabled = false;
                            submitBtn.textContent = originalText;
                        });

                        function showNotification(type, message) {
                            const notification = document.createElement('div');
                            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
                                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
                            }`;
                            notification.textContent = message;
                            
                            document.body.appendChild(notification);
                            
                            setTimeout(() => {
                                notification.remove();
                            }, 5000);
                        }
                        
                        // Load email stats
                        async function loadEmailStats() {
                            try {
                                const response = await fetch('{{ route("superadmin.email.stats") }}');
                                const data = await response.json();
                                
                                document.getElementById('mail-config-status').textContent = 
                                    data.mail_config.status === 'configured' ? 'Siap' :
                                    data.mail_config.status === 'log_only' ? 'Log Mode' : 'Perlu Konfigurasi';
                            } catch (error) {
                                console.error('Failed to load email stats:', error);
                            }
                        }
                        
                        // Load stats on page load
                        loadEmailStats();
                    </script>

                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Kirim Email Massal
                    </button>
                </form>
            </div>
        </div>

        <!-- Email Statistics -->
        <div class="mt-8 p-6 bg-gray-50 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Email Notifikasi</h3>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600">{{ $users->count() }}</div>
                    <div class="text-sm text-gray-600">Total Pengguna dengan Email</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">{{ $users->where('email_notifications', true)->count() }}</div>
                    <div class="text-sm text-gray-600">Notifikasi Email Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600">{{ $users->where('is_active', true)->count() }}</div>
                    <div class="text-sm text-gray-600">Pengguna Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-orange-600">{{ $users->where('email_notifications', true)->where('is_active', true)->count() }}</div>
                    <div class="text-sm text-gray-600">Aktif + Email Notice</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection