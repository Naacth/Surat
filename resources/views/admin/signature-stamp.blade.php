@use('Illuminate\Support\Facades\Storage')
@extends('admin.layout')

@section('content')

<div class="w-full px-4 py-6">
    <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl overflow-hidden border">

        {{-- Header --}}
        <div class="bg-blue-600 text-white px-6 py-4">
            <h2 class="text-xl font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 11-4 0v-1m4-8V7a2 2 0 10-4 0v1" />
                </svg>
                Pengaturan Tanda Tangan & Cap Perusahaan
            </h2>
        </div>

        <div class="p-6">

            {{-- SUCCESS --}}
            @if(session('success'))
            <div class="p-4 mb-4 rounded-lg bg-green-100 text-green-800 border border-green-300 flex items-start gap-3">
                <span class="font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-green-700 hover:text-green-900">
                    ✕
                </button>
            </div>
            @endif

            {{-- ERROR --}}
            @if($errors->any())
            <div class="p-4 mb-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
                <strong class="font-semibold">Terjadi Kesalahan:</strong>
                <ul class="list-disc pl-6 mt-1">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif


            {{-- FORM --}}
            <form action="{{ route('admin.signature-stamp.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- TANDA TANGAN --}}
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Tanda Tangan Perusahaan</label>

                    <label class="flex items-center gap-3 cursor-pointer bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 hover:bg-gray-200 transition">
                        <input type="file" name="signature" accept="image/*" class="hidden" id="signatureInput">
                        <span id="signatureLabel" class="text-gray-600">Pilih file tanda tangan...</span>
                    </label>

                    <p class="text-sm text-gray-500 mt-1">
                        Format: JPEG, PNG, JPG, GIF, WEBP • Maksimal 2MB
                    </p>

                    @if($company->signature_path && Storage::disk('public')->exists($company->signature_path))
                    <div class="mt-4">
                        <p class="font-medium text-gray-700 mb-1">Preview:</p>
                        <img src="{{ asset('storage/' . $company->signature_path) }}"
                             class="border rounded-lg shadow-md max-h-48">
                    </div>
                    @endif
                </div>

                {{-- CAP PERUSAHAAN --}}
                <div class="mb-6">
                    <label class="block font-semibold mb-2">Cap Perusahaan</label>

                    <label class="flex items-center gap-3 cursor-pointer bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 hover:bg-gray-200 transition">
                        <input type="file" name="stamp" accept="image/*" class="hidden" id="stampInput">
                        <span id="stampLabel" class="text-gray-600">Pilih file cap perusahaan...</span>
                    </label>

                    <p class="text-sm text-gray-500 mt-1">
                        Format: JPEG, PNG, JPG, GIF, WEBP • Maksimal 2MB
                    </p>

                    @if($company->stamp_path && Storage::disk('public')->exists($company->stamp_path))
                    <div class="mt-4">
                        <p class="font-medium text-gray-700 mb-1">Preview:</p>
                        <img src="{{ asset('storage/' . $company->stamp_path) }}"
                             class="border rounded-lg shadow-md max-h-48">
                    </div>
                    @endif
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('admin.data-master.data-perusahaan') }}"
                       class="px-5 py-2 rounded-lg border bg-gray-200 hover:bg-gray-300 transition">
                        Kembali
                    </a>

                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        Simpan Pengaturan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- JS FILE LABEL --}}
<script>
document.getElementById('signatureInput').addEventListener('change', function() {
    document.getElementById('signatureLabel').textContent = this.files[0].name;
});

document.getElementById('stampInput').addEventListener('change', function() {
    document.getElementById('stampLabel').textContent = this.files[0].name;
});
</script>

@endsection
