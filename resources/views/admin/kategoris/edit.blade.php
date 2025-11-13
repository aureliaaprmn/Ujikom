@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.kategoris.update', $kategori) }}" method="POST" class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        @csrf
        @method('PUT')

        <div class="mb-8">
            <label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $kategori->judul) }}" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all @error('judul') border-red-500 @enderror"
                   placeholder="Contoh: Pengumuman, Prestasi, Informasi, dll">
            @error('judul')
                <p class="text-red-500 text-sm mt-2 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
            <p class="text-gray-500 text-xs mt-2">* Kategori ini akan digunakan untuk mengelompokkan berita dan galeri</p>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-8 py-3 rounded-xl font-medium shadow-lg shadow-purple-500/50 transition-all duration-300 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Update
            </button>
            <a href="{{ route('admin.kategoris.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-3 rounded-xl font-medium transition-all duration-300 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
