@extends('superadmin.layout')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profil Perusahaan</h1>
                <p class="text-gray-600 mt-2">Atur profil perusahaan Anda</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('superadmin.dashboard') }}" class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 py-3 rounded-lg hover:from-purple-600 hover:to-pink-700 shadow-md hover:shadow-lg transition-all duration-200 flex items-center font-medium">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('superadmin.companies.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Company Profile Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @forelse($companies as $company)
        <div class="p-6">
            <div class="flex items-center mb-6">
                @if($company->logo_path)
                    <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" class="h-16 w-16 object-contain mr-4">
                @else
                    <div class="bg-gray-200 border-2 border-dashed rounded-xl w-16 h-16 mr-4"></div>
                @endif
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $company->name }}</h2>
                    <p class="text-gray-600">{{ $company->email }} | {{ $company->phone }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Alamat</h3>
                    <p class="text-gray-600">{{ $company->address }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Status</h3>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                        {{ $company->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $company->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('superadmin.companies.edit', $company->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit Profil
                </a>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada profil perusahaan</h3>
            <p class="text-gray-500 mb-4">Silakan buat profil perusahaan pertama Anda</p>
            <a href="{{ route('superadmin.companies.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Buat Profil Perusahaan
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection