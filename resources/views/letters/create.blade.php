@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Buat Surat Keluar</h1>
                <p class="text-gray-600 mt-2">Isi form untuk membuat surat keluar (dengan nomor otomatis)</p>
            </div>
            <div class="flex items-center space-x-3">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('letters.type', ['type' => 'outgoing']) }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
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

            <!-- Hidden field to set letter_type as outgoing -->
            <input type="hidden" name="letter_type" value="outgoing">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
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

                    <!-- Recipient (automatically set from assigned user) -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>Penerima
                        </label>
                        <p class="text-sm text-gray-600 mb-3">Penerima akan otomatis diisi berdasarkan user yang ditugaskan.</p>

                        <div class="text-sm">
                            <span class="font-medium">Catatan:</span>
                            Nama penerima akan diisi otomatis sesuai dengan user yang dipilih pada field "Ditugaskan Kepada".
                        </div>
                    </div>

                    <!-- Date Sent -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kirim</label>
                        <input type="date" name="date_sent" value="{{ old('date_sent', date('Y-m-d')) }}"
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
                        <select name="assigned_to" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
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

            <!-- Submit Buttons -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('letters.type', ['type' => 'outgoing']) }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </a>


                <button type="submit" formaction="{{ route('letters.store') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center" name="submit_type" value="draft">
                    <i class="fas fa-save mr-2"></i>
                    Simpan sebagai Draft
                </button>

                <button type="submit" formaction="{{ route('letters.store') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center" name="submit_type" value="send">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Kirim Surat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
