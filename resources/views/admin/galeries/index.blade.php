@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.galeries.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Galeri
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($galeries as $galery)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($galery->fotos->count() > 0)
                <img src="{{ asset('storage/' . $galery->fotos->first()->path) }}" 
                     alt="{{ $galery->judul }}" 
                     class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
            @endif
            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $galery->judul }}</h3>
                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($galery->deskripsi, 80) }}</p>
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">{{ $galery->kategori->judul }}</span>
                    <span>{{ $galery->fotos->count() }} Foto</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.galeries.show', $galery) }}" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center px-3 py-2 rounded text-sm">
                        Kelola Foto
                    </a>
                    <a href="{{ route('admin.galeries.edit', $galery) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center px-3 py-2 rounded text-sm">
                        Edit
                    </a>
                    <form action="{{ route('admin.galeries.destroy', $galery) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded text-sm">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center py-12 bg-white rounded-lg shadow">
            <p class="text-gray-500">Belum ada galeri</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $galeries->links() }}
</div>
@endsection
