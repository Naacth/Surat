@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Buat Disposisi Baru</h1>
                <p class="text-gray-600 mt-2">Tugaskan surat kepada user lain</p>
            </div>
            <div class="flex items-center space-x-3">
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
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('dispositions.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Mode Selection -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>Mode Disposisi
                        </label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input type="radio" name="disposition_mode" value="with_letter" class="mr-2" checked onchange="toggleDispositionMode()">
                                <span class="text-sm">Dengan Surat yang Ada</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="disposition_mode" value="without_letter" class="mr-2" onchange="toggleDispositionMode()">
                                <span class="text-sm">Buat Surat Baru</span>
                            </label>
                        </div>
                    </div>

                    <!-- Letter Selection (shown when with_letter mode) -->
                    <div id="letter_selection_div">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Surat</label>
                        <select name="letter_id" id="letter_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            <option value="">Pilih Surat</option>
                            @foreach($letters as $letter)
                            <option value="{{ $letter->id }}" {{ old('letter_id') == $letter->id ? 'selected' : '' }}>
                                {{ $letter->letter_number }} - {{ $letter->subject }}
                            </option>
                            @endforeach
                        </select>
                        @error('letter_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Letter Fields (hidden by default) -->
                    <div id="new_letter_fields" style="display: none;">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Surat</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                @error('subject')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Isi Surat</label>
                                <textarea name="content" id="content" rows="4" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Assign To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tugaskan Kepada</label>
                        <select name="to_user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                            <option value="">Pilih User</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('to_user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->division }})
                            </option>
                            @endforeach
                        </select>
                        @error('to_user_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                            <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('priority')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Jatuh Tempo</label>
                        <input type="datetime-local" name="due_date" value="{{ old('due_date') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('due_date') border-red-500 @enderror" 
                               required>
                        @error('due_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Note -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan/Instruksi</label>
                        <textarea name="note" rows="8" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('note') border-red-500 @enderror" 
                                  placeholder="Masukkan catatan atau instruksi untuk user yang ditugaskan" required>{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preview -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Preview Disposisi</h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Dari:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Kepada:</strong> <span id="preview-to-user">-</span></p>
                            <p><strong>Prioritas:</strong> <span id="preview-priority">-</span></p>
                            <p><strong>Jatuh Tempo:</strong> <span id="preview-due-date">-</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('dispositions.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-share-alt mr-2"></i>
                    Buat Disposisi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleDispositionMode() {
    const mode = document.querySelector('input[name="disposition_mode"]:checked').value;
    const letterSelectionDiv = document.getElementById('letter_selection_div');
    const newLetterFields = document.getElementById('new_letter_fields');
    const letterIdSelect = document.getElementById('letter_id');
    const subjectInput = document.getElementById('subject');
    const contentInput = document.getElementById('content');
    
    if (mode === 'with_letter') {
        letterSelectionDiv.style.display = 'block';
        newLetterFields.style.display = 'none';
        letterIdSelect.required = true;
        subjectInput.required = false;
        contentInput.required = false;
    } else {
        letterSelectionDiv.style.display = 'none';
        newLetterFields.style.display = 'block';
        letterIdSelect.required = false;
        letterIdSelect.value = '';
        subjectInput.required = true;
        contentInput.required = true;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const toUserSelect = document.querySelector('select[name="to_user_id"]');
    const prioritySelect = document.querySelector('select[name="priority"]');
    const dueDateInput = document.querySelector('input[name="due_date"]');
    
    const previewToUser = document.getElementById('preview-to-user');
    const previewPriority = document.getElementById('preview-priority');
    const previewDueDate = document.getElementById('preview-due-date');

    function updatePreview() {
        const selectedUser = toUserSelect.options[toUserSelect.selectedIndex];
        const selectedPriority = prioritySelect.options[prioritySelect.selectedIndex];
        const dueDate = dueDateInput.value;
        
        previewToUser.textContent = selectedUser.text || '-';
        previewPriority.textContent = selectedPriority.text || '-';
        previewDueDate.textContent = dueDate ? new Date(dueDate).toLocaleDateString('id-ID') : '-';
    }

    toUserSelect.addEventListener('change', updatePreview);
    prioritySelect.addEventListener('change', updatePreview);
    dueDateInput.addEventListener('change', updatePreview);
    
    // Initialize preview
    updatePreview();
});
</script>
@endsection

