@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Surat</h1>
                <p class="text-gray-600 mt-2">{{ $letter->letter_number }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('letters.show', $letter) }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('letters.update', $letter) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Letter Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Surat</label>
                        <select name="letter_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="incoming" {{ $letter->letter_type === 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                            <option value="outgoing" {{ $letter->letter_type === 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                        </select>
                        @error('letter_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Perihal</label>
                        <input type="text" name="subject" value="{{ old('subject', $letter->subject) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('subject') border-red-500 @enderror" 
                               placeholder="Masukkan perihal surat" required>
                        @error('subject')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($letter->letter_type === 'incoming')
                    <!-- Manual Letter Number for Incoming -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat</label>
                        <input type="text" name="letter_number" value="{{ old('letter_number', $letter->letter_number) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('letter_number') border-red-500 @enderror" 
                               placeholder="Isi nomor surat secara manual">
                        @error('letter_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <!-- Sender/Recipient -->
                    @if($letter->letter_type === 'incoming')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pengirim</label>
                        <input type="text" name="sender" value="{{ old('sender', $letter->sender) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('sender') border-red-500 @enderror" 
                               placeholder="Masukkan nama pengirim">
                        @error('sender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @else
                    <!-- Recipient (automatically set from assigned user) -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>Penerima
                        </label>
                        <p class="text-sm text-gray-600 mb-3">Penerima akan otomatis diisi berdasarkan user yang ditugaskan.</p>

                        <div class="text-sm">
                            <span class="font-medium">Catatan:</span>
                            Nama penerima akan diisi otomatis sesuai dengan user yang dipilih pada field "Ditugaskan Kepada".
                            @if($letter->status === 'draft')
                                Saat surat ini disimpan, nama penerima akan diperbarui sesuai dengan user yang dipilih pada field "Ditugaskan Kepada".
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Date Fields -->
                    @if($letter->letter_type === 'incoming')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terima</label>
                        <input type="date" name="date_received" value="{{ old('date_received', $letter->date_received?->format('Y-m-d')) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('date_received') border-red-500 @enderror">
                        @error('date_received')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @else
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kirim</label>
                        <input type="date" name="date_sent" value="{{ old('date_sent', $letter->date_sent?->format('Y-m-d')) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('date_sent') border-red-500 @enderror">
                        @error('date_sent')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="draft" {{ $letter->status === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="pending" {{ $letter->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $letter->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $letter->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="completed" {{ $letter->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="low" {{ $letter->priority === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $letter->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $letter->priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ $letter->priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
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
                            <option value="{{ $user->id }}" {{ old('assigned_to', $letter->assigned_to) == $user->id ? 'selected' : '' }}>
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
                                  placeholder="Masukkan isi surat" required>{{ old('content', $letter->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current File -->
                    @if($letter->file_path)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">File Saat Ini</label>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-file text-gray-500 mr-2"></i>
                                <span class="text-sm text-gray-700">{{ basename($letter->file_path) }}</span>
                            </div>
                            <a href="{{ route('letters.download', $letter) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>
                                Download
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- File Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Lampiran</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gray-400 transition-colors duration-200">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Upload file baru</span>
                                        <input id="file" name="file" type="file" accept=".pdf,.doc,.docx" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PDF, DOC, DOCX (max 2MB)</p>
                            </div>
                        </div>
                        @error('file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Attachment Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Lampiran (opsional)</label>
                        <input type="url" name="attachment_link" value="{{ old('attachment_link', $letter->attachment_link) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('attachment_link') border-red-500 @enderror" 
                               placeholder="https://drive.google.com/...">
                        <p class="mt-1 text-xs text-gray-500">Isi jika ingin melampirkan link (Google Drive, dll).</p>
                        @error('attachment_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('letters.show', $letter) }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </a>

                @if($letter->status === 'draft')
                    <!-- Send Draft Button -->
                    <form action="{{ route('letters.send', $letter) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin mengirim surat ini? Setelah dikirim, surat akan muncul di kotak masuk penerima dan tidak dapat diedit.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Surat
                        </button>
                    </form>

                    <!-- Update Draft Button (needs to submit to the same form with different parameters) -->
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update Draft
                    </button>
                @else
                    <!-- Regular Update Button -->
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update Surat
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection

