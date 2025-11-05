@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Buat Surat Baru</h1>
                <p class="text-gray-600 mt-2">Isi form untuk membuat surat baru</p>
            </div>
            <div class="flex items-center space-x-3">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('letters.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('letters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Letter Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Surat</label>
                        <select name="letter_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">Pilih Jenis Surat</option>
                            <option value="incoming" {{ old('letter_type') === 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                            <option value="outgoing" {{ old('letter_type') === 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                        </select>
                        @error('letter_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Perihal</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('subject') border-red-500 @enderror" 
                               placeholder="Masukkan perihal surat" required>
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Manual Letter Number for Incoming -->
                    <div id="letter-number-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat</label>
                        <input type="text" name="letter_number" value="{{ old('letter_number') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('letter_number') border-red-500 @enderror" 
                               placeholder="Isi nomor surat secara manual">
                        @error('letter_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sender/Recipient -->
                    <div id="sender-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pengirim</label>
                        <input type="text" name="sender" value="{{ old('sender') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('sender') border-red-500 @enderror" 
                               placeholder="Masukkan nama pengirim">
                        @error('sender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="recipient-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penerima</label>
                        <input type="text" name="recipient" value="{{ old('recipient') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('recipient') border-red-500 @enderror" 
                               placeholder="Masukkan nama penerima">
                        @error('recipient')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date Fields -->
                    <div id="date-received-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terima</label>
                        <input type="date" name="date_received" value="{{ old('date_received') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('date_received') border-red-500 @enderror">
                        @error('date_received')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="date-sent-field" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kirim</label>
                        <input type="date" name="date_sent" value="{{ old('date_sent') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('date_sent') border-red-500 @enderror">
                        @error('date_sent')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('priority')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Assigned To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ditugaskan Kepada</label>
                        <select name="assigned_to" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih User</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->division }})
                            </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Content -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Isi Surat</label>
                        <textarea name="content" rows="8" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-500 @enderror" 
                                  placeholder="Masukkan isi surat" required>{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- File Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lampiran</label>
                        <div class="mt-1">
                            <input id="file" name="file" type="file" accept=".pdf,.doc,.docx" 
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-2 text-xs text-gray-500">PDF, DOC, DOCX (max 2MB)</p>
                        </div>
                        @error('file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Attachment Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Lampiran (opsional)</label>
                        <input type="url" name="attachment_link" value="{{ old('attachment_link') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('attachment_link') border-red-500 @enderror" 
                               placeholder="https://drive.google.com/...">
                        <p class="mt-1 text-xs text-gray-500">Isi jika ingin melampirkan link (Google Drive, dll).</p>
                        @error('attachment_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('letters.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Surat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const letterTypeSelect = document.querySelector('select[name="letter_type"]');
    const senderField = document.getElementById('sender-field');
    const recipientField = document.getElementById('recipient-field');
    const dateReceivedField = document.getElementById('date-received-field');
    const dateSentField = document.getElementById('date-sent-field');
    const letterNumberField = document.getElementById('letter-number-field');

    function toggleFields() {
        const letterType = letterTypeSelect.value;
        
        if (letterType === 'incoming') {
            senderField.style.display = 'block';
            recipientField.style.display = 'none';
            dateReceivedField.style.display = 'block';
            dateSentField.style.display = 'none';
            letterNumberField.style.display = 'block';
        } else if (letterType === 'outgoing') {
            senderField.style.display = 'none';
            recipientField.style.display = 'block';
            dateReceivedField.style.display = 'none';
            dateSentField.style.display = 'block';
            letterNumberField.style.display = 'none';
        } else {
            senderField.style.display = 'none';
            recipientField.style.display = 'none';
            dateReceivedField.style.display = 'none';
            dateSentField.style.display = 'none';
            letterNumberField.style.display = 'none';
        }
    }

    letterTypeSelect.addEventListener('change', toggleFields);
    
    // Initialize fields based on old input
    toggleFields();
});
</script>
@endsection
