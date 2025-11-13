@extends('layouts.public')

@section('title', $galery->judul . ' - Galeri')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b-2 border-indigo-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
        <nav class="flex items-center gap-3 text-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-blue-600 hover:text-blue-800 font-bold transition-all duration-300 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Beranda
            </a>
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('galeries.index') }}" class="flex items-center gap-2 text-blue-600 hover:text-blue-800 font-bold transition-all duration-300 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Galeri
            </a>
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-700 font-semibold">{{ Str::limit($galery->judul, 50) }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Gallery Header -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-3xl shadow-2xl p-10 mb-12">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white rounded-full opacity-10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white rounded-full opacity-10 blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="flex flex-wrap items-center gap-4 mb-6">
                <span class="bg-white bg-opacity-20 backdrop-blur-lg text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-xl flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    {{ $galery->kategori->judul }}
                </span>
                <span class="bg-white bg-opacity-20 backdrop-blur-lg text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-xl flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $galery->fotos->count() }} Foto
                </span>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-black text-white mb-5 tracking-tight">{{ $galery->judul }}</h1>
            
            <div class="flex flex-wrap items-center gap-4 mb-6">
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-lg px-5 py-3 rounded-2xl shadow-xl">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-white">{{ $galery->user->name }}</span>
                </div>
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-lg px-5 py-3 rounded-2xl shadow-xl">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-white">{{ $galery->created_at->format('d F Y') }}</span>
                </div>
            </div>
            
            <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl p-6 border border-white border-opacity-20">
                <h3 class="text-xl font-bold text-white mb-3 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Deskripsi Kegiatan
                </h3>
                <p class="text-lg text-blue-50 leading-relaxed">{{ $galery->deskripsi }}</p>
            </div>
        </div>
    </div>

    <!-- Instagram-Style Photo Slider -->
    @if($galery->fotos->count() > 0)
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-12">
        <!-- Slider Container -->
        <div class="relative bg-black">
            <div id="photoSlider" class="relative overflow-hidden" style="height: 600px;">
                @foreach($galery->fotos as $index => $foto)
                <div class="slider-item absolute inset-0 transition-all duration-500 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-index="{{ $index }}">
                    <img src="{{ asset('storage/' . $foto->path) }}" 
                         alt="{{ $foto->judul_foto }}" 
                         class="w-full h-full object-contain">
                </div>
                @endforeach
            </div>
            
            <!-- Navigation Arrows -->
            @if($galery->fotos->count() > 1)
            <button onclick="previousSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white bg-opacity-80 backdrop-blur-lg hover:bg-opacity-100 rounded-full flex items-center justify-center shadow-2xl transition-all duration-300 z-20 group">
                <svg class="w-6 h-6 text-gray-800 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white bg-opacity-80 backdrop-blur-lg hover:bg-opacity-100 rounded-full flex items-center justify-center shadow-2xl transition-all duration-300 z-20 group">
                <svg class="w-6 h-6 text-gray-800 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
            @endif
            
            <!-- Slide Indicators -->
            @if($galery->fotos->count() > 1)
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                @foreach($galery->fotos as $index => $foto)
                <button onclick="goToSlide({{ $index }})" class="slide-indicator w-2 h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-white w-8' : 'bg-white bg-opacity-50' }}" data-index="{{ $index }}"></button>
                @endforeach
            </div>
            @endif
        </div>
        
        <!-- Photo Info -->
        <div class="p-6 bg-gradient-to-br from-gray-50 to-white">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <h3 id="photoTitle" class="text-2xl font-black text-gray-900 mb-2">{{ $galery->fotos->first()->judul_foto }}</h3>
                    <p id="photoCounter" class="text-gray-600 font-semibold">Foto 1 dari {{ $galery->fotos->count() }}</p>
                </div>
                <button onclick="openFullscreen()" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-3 rounded-xl font-bold hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                    </svg>
                    Fullscreen
                </button>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-24 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl shadow-xl border-2 border-dashed border-indigo-200 mb-12">
        <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full mx-auto mb-6 flex items-center justify-center shadow-2xl">
            <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <h3 class="text-3xl font-black text-gray-900 mb-3">Belum Ada Foto</h3>
        <p class="text-gray-600 text-lg">Foto-foto akan segera ditampilkan di sini</p>
    </div>
    @endif
    
    <!-- Thumbnail Grid -->
    @if($galery->fotos->count() > 1)
    <div class="mb-12">
        <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Semua Foto
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($galery->fotos as $index => $foto)
            <div onclick="goToSlide({{ $index }})" class="thumbnail-item group relative bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 cursor-pointer transform hover:-translate-y-1 hover:scale-105 {{ $index === 0 ? 'ring-4 ring-blue-500' : '' }}" data-index="{{ $index }}">
                <div class="aspect-square overflow-hidden relative">
                    <img src="{{ asset('storage/' . $foto->path) }}" 
                         alt="{{ $foto->judul_foto }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                        <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Back Button -->
    <div class="mt-16 text-center">
        <a href="{{ route('galeries.index') }}" 
           class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-10 py-4 rounded-2xl font-black text-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-2xl hover:shadow-blue-500/50 transform hover:-translate-y-1 hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Galeri
        </a>
    </div>
</div>

<!-- Lightbox Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black/98 z-50 flex items-center justify-center p-4 backdrop-blur-xl" onclick="closeModal(event)">
    <!-- Close Button -->
    <button onclick="closeModal(event)" class="absolute top-6 right-6 w-14 h-14 bg-white bg-opacity-10 backdrop-blur-lg hover:bg-opacity-20 text-white rounded-2xl transition-all duration-300 z-20 flex items-center justify-center shadow-2xl hover:scale-110 group">
        <svg class="w-7 h-7 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
    
    <!-- Previous Button -->
    <button onclick="previousImage(event)" class="absolute left-6 top-1/2 -translate-y-1/2 w-16 h-16 bg-white bg-opacity-10 backdrop-blur-lg hover:bg-opacity-20 text-white rounded-2xl transition-all duration-300 z-20 flex items-center justify-center shadow-2xl hover:scale-110 group">
        <svg class="w-8 h-8 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    
    <!-- Next Button -->
    <button onclick="nextImage(event)" class="absolute right-6 top-1/2 -translate-y-1/2 w-16 h-16 bg-white bg-opacity-10 backdrop-blur-lg hover:bg-opacity-20 text-white rounded-2xl transition-all duration-300 z-20 flex items-center justify-center shadow-2xl hover:scale-110 group">
        <svg class="w-8 h-8 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
    
    <div class="max-w-6xl w-full" onclick="event.stopPropagation()">
        <div class="bg-gradient-to-br from-gray-900 to-black rounded-3xl overflow-hidden shadow-2xl border border-white/10">
            <img id="modalImage" src="" alt="" class="w-full h-auto max-h-[70vh] object-contain bg-gradient-to-br from-gray-800 to-gray-900">
            <div class="p-8 bg-gradient-to-br from-gray-900 to-black border-t border-white/10">
                <p id="modalCaption" class="text-white text-2xl font-black mb-3"></p>
                <div class="flex items-center justify-between">
                    <p id="modalCounter" class="text-gray-400 text-sm font-semibold"></p>
                    <div class="flex items-center gap-2 text-gray-400 text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                        </svg>
                        <span>Gunakan ← → atau klik tombol untuk navigasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const photos = @json($galery->fotos->map(function($foto) {
    return [
        'path' => asset('storage/' . $foto->path),
        'title' => $foto->judul_foto
    ];
}));

let currentSlideIndex = 0;

// Slider Functions
function updateSlide() {
    const sliderItems = document.querySelectorAll('.slider-item');
    const indicators = document.querySelectorAll('.slide-indicator');
    const thumbnails = document.querySelectorAll('.thumbnail-item');
    
    sliderItems.forEach((item, index) => {
        if (index === currentSlideIndex) {
            item.classList.remove('opacity-0', 'z-0');
            item.classList.add('opacity-100', 'z-10');
        } else {
            item.classList.remove('opacity-100', 'z-10');
            item.classList.add('opacity-0', 'z-0');
        }
    });
    
    indicators.forEach((indicator, index) => {
        if (index === currentSlideIndex) {
            indicator.classList.remove('bg-opacity-50', 'w-2');
            indicator.classList.add('bg-white', 'w-8');
        } else {
            indicator.classList.remove('bg-white', 'w-8');
            indicator.classList.add('bg-opacity-50', 'w-2');
        }
    });
    
    thumbnails.forEach((thumb, index) => {
        if (index === currentSlideIndex) {
            thumb.classList.add('ring-4', 'ring-blue-500');
        } else {
            thumb.classList.remove('ring-4', 'ring-blue-500');
        }
    });
    
    // Update photo info
    if (photos.length > 0) {
        document.getElementById('photoTitle').textContent = photos[currentSlideIndex].title;
        document.getElementById('photoCounter').textContent = `Foto ${currentSlideIndex + 1} dari ${photos.length}`;
    }
}

function nextSlide() {
    currentSlideIndex = (currentSlideIndex + 1) % photos.length;
    updateSlide();
}

function previousSlide() {
    currentSlideIndex = (currentSlideIndex - 1 + photos.length) % photos.length;
    updateSlide();
}

function goToSlide(index) {
    currentSlideIndex = index;
    updateSlide();
    // Scroll to slider
    document.getElementById('photoSlider').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Fullscreen Modal
let currentIndex = 0;

function openFullscreen() {
    currentIndex = currentSlideIndex;
    showImage();
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal(event) {
    event.stopPropagation();
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function showImage() {
    if (photos.length > 0) {
        document.getElementById('modalImage').src = photos[currentIndex].path;
        document.getElementById('modalCaption').textContent = photos[currentIndex].title;
        document.getElementById('modalCounter').textContent = `Foto ${currentIndex + 1} dari ${photos.length}`;
    }
}

function previousImage(event) {
    event.stopPropagation();
    currentIndex = (currentIndex - 1 + photos.length) % photos.length;
    showImage();
}

function nextImage(event) {
    event.stopPropagation();
    currentIndex = (currentIndex + 1) % photos.length;
    showImage();
}


// Keyboard navigation
document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('imageModal');
    if (!modal.classList.contains('hidden')) {
        if (event.key === 'ArrowLeft') {
            previousImage(event);
        } else if (event.key === 'ArrowRight') {
            nextImage(event);
        } else if (event.key === 'Escape') {
            closeModal(event);
        }
    } else {
        // Slider keyboard navigation
        if (event.key === 'ArrowLeft') {
            previousSlide();
        } else if (event.key === 'ArrowRight') {
            nextSlide();
        }
    }
});

// Auto-play slider (optional)
let autoPlayInterval;
function startAutoPlay() {
    autoPlayInterval = setInterval(() => {
        nextSlide();
    }, 5000); // Change slide every 5 seconds
}

function stopAutoPlay() {
    clearInterval(autoPlayInterval);
}

// Uncomment to enable auto-play
// startAutoPlay();

// Pause auto-play on hover
const slider = document.getElementById('photoSlider');
if (slider) {
    slider.addEventListener('mouseenter', stopAutoPlay);
    slider.addEventListener('mouseleave', () => {
        // Uncomment to resume auto-play after hover
        // startAutoPlay();
    });
}
</script>
@endsection
