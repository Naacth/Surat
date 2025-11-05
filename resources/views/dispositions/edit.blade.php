@extends('layouts.app')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Disposisi</h1>
                <p class="text-gray-600 mt-2">Surat: {{ $disposition->letter->subject }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @php
                    $dashboardRoute = auth()->user()->role === 'pimpinan' ? route('leader.dashboard') : route('dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('dispositions.show', $disposition) }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('dispositions.update', $disposition) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Letter Info (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Surat</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm font-medium text-gray-900">{{ $disposition->letter->letter_number }}</p>
                            <p class="text-sm text-gray-600">{{ $disposition->letter->subject }}</p>
                        </div>
                    </div>

                    <!-- From User (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dari</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm font-medium text-gray-900">{{ $disposition->fromUser->name }}</p>
                            <p class="text-sm text-gray-600">{{ $disposition->fromUser->division }}</p>
                        </div>
                    </div>

                    <!-- To User (Read Only) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kepada</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm font-medium text-gray-900">{{ $disposition->toUser->name }}</p>
                            <p class="text-sm text-gray-600">{{ $disposition->toUser->division }}</p>
                        </div>
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritas</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                            <option value="low" {{ $disposition->priority === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $disposition->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $disposition->priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ $disposition->priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('priority')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Jatuh Tempo</label>
                        <input type="datetime-local" name="due_date" value="{{ old('due_date', $disposition->due_date->format('Y-m-d\TH:i')) }}" 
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
                                  placeholder="Masukkan catatan atau instruksi untuk user yang ditugaskan" required>{{ old('note', $disposition->note) }}</textarea>
                        @error('note')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Saat Ini</label>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $disposition->status === 'completed' ? 'bg-green-100 text-green-800' : ($disposition->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : ($disposition->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $disposition->status)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Preview Disposisi</h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Dari:</strong> {{ $disposition->fromUser->name }}</p>
                            <p><strong>Kepada:</strong> {{ $disposition->toUser->name }}</p>
                            <p><strong>Prioritas:</strong> <span id="preview-priority">{{ ucfirst($disposition->priority) }}</span></p>
                            <p><strong>Jatuh Tempo:</strong> <span id="preview-due-date">{{ $disposition->due_date->format('d/m/Y H:i') }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('dispositions.show', $disposition) }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Batal
                </a>
                <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Update Disposisi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const prioritySelect = document.querySelector('select[name="priority"]');
    const dueDateInput = document.querySelector('input[name="due_date"]');
    
    const previewPriority = document.getElementById('preview-priority');
    const previewDueDate = document.getElementById('preview-due-date');

    function updatePreview() {
        const selectedPriority = prioritySelect.options[prioritySelect.selectedIndex];
        const dueDate = dueDateInput.value;
        
        previewPriority.textContent = selectedPriority.text;
        previewDueDate.textContent = dueDate ? new Date(dueDate).toLocaleDateString('id-ID') + ' ' + new Date(dueDate).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'}) : '-';
    }

    prioritySelect.addEventListener('change', updatePreview);
    dueDateInput.addEventListener('change', updatePreview);
    
    // Initialize preview
    updatePreview();
});
</script>
@endsection

