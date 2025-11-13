@extends('layouts.admin')

@section('title', 'Kelola Foto - ' . $galery->judul)
@section('page-title', 'Kelola Foto: ' . $galery->judul)

@section('content')
<div class="mb-6 bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Upload Foto Baru</h2>
    <form action="{{ route('admin.fotos.store') }}" method="POST" enctype="multipart/form-data" class="flex gap-4">
        @csrf
        <input type="hidden" name="galery_id" value="{{ $galery->id }}">
        
        <div class="flex-1">
            <input type="text" name="judul_foto" placeholder="Judul Foto" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('judul_foto') border-red-500 @enderror">
            @error('judul_foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex-1">
            <input type="file" name="foto" accept="image/*" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('foto') border-red-500 @enderror">
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Upload
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse($galery->fotos as $foto)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <img src="{{ asset('storage/' . $foto->path) }}" 
                 alt="{{ $foto->judul_foto }}" 
                 class="w-full h-48 object-cover">
            <div class="p-4">
                <p class="text-sm font-medium text-gray-900 mb-2">{{ $foto->judul_foto }}</p>
                <form action="{{ route('admin.fotos.destroy', $foto) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-4 text-center py-12 bg-white rounded-lg shadow">
            <p class="text-gray-500">Belum ada foto. Upload foto pertama Anda!</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    <a href="{{ route('admin.galeries.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg inline-block">
        Kembali ke Daftar Galeri
    </a>
</div>
@endsection
