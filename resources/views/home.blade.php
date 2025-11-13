@extends('layouts.public')

@section('title', 'Beranda - Web Sekolah')

@section('content')
    <!-- Hero Section with Text and Side Images -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="relative">
                <!-- Main Content with Side Images -->
                <div class="flex flex-col lg:flex-row">
                    <!-- Left Column - Text Content -->
                    <div class="w-full lg:w-2/3 pr-0 lg:pr-16">
            
            <!-- Main Title with typing animation -->
            <div class="mb-6">
                <!-- Greeting with fade and slide -->
                <h1 x-show="mounted"
                    x-transition:enter="transition ease-out duration-700 delay-100"
                    x-transition:enter-start="opacity-0 transform -translate-y-8"
                    x-transition:enter="transition ease-out duration-800 delay-300"
                    x-transition:enter-start="opacity-0 transform scale-50"
                    x-transition:enter="transition ease-out duration-800 delay-300"
                    x-transition:enter-start="opacity-0 transform scale-50"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    <div class="space-y-3">
                        <div class="text-blue-600 text-xl font-medium tracking-wider" 
                             style="font-family: 'Poppins', sans-serif;">
                            Selamat Datang di
                        </div>
                        <div class="h-1 w-16 bg-gradient-to-r from-blue-500 to-indigo-500 mb-3"></div>
                        <div class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight"
                             style="font-family: 'Poppins', sans-serif; 
                                    background: linear-gradient(135deg, #1e40af 0%, #4c1d95 100%);
                                    -webkit-background-clip: text;
                                    -webkit-text-fill-color: transparent;
                                    text-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                            {{ $profile->nama_sekolah ?? 'SMK NEGERI 4 KOTA BOGOR' }}
                        </div>
                    </div>
                </h1>

                <!-- Description -->
                <p x-show="mounted"
                   x-transition:enter="transition ease-out duration-700 delay-500"
                   x-transition:enter-start="opacity-0 translate-y-4"
                   x-transition:enter-end="opacity-100 translate-y-0"
                   class="text-lg text-gray-600 mb-8 max-w-lg">
                    <em>{{ $profile->deskripsi ?? 'Menampilkan dokumentasi kegiatan sekolah dengan cara modern dan visual.' }}</em>
                </p>
                
                <!-- CTA Buttons -->
                <div x-show="mounted"
                     x-transition:enter="transition ease-out duration-700 delay-700"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="flex flex-col sm:flex-row gap-4 mb-12">
                    <a href="{{ route('galeries.index') }}" 
                       class="group inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-full font-bold text-base shadow-lg hover:shadow-blue-500/40 transform hover:-translate-y-1 hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Lihat Galeri
                    </a>
                    <a href="{{ route('contact.index') }}" 
                       class="group inline-flex items-center justify-center gap-2 bg-transparent border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-full font-bold text-base hover:bg-blue-50 transition-all duration-300 transform hover:-translate-y-1 hover:scale-105">
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 max-w-md">
                    <div class="group bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl font-black text-blue-600 mb-1 group-hover:scale-110 transition-transform duration-300">1000+</div>
                        <div class="text-gray-600 font-medium text-sm">Siswa Aktif</div>
                    </div>
                    <div class="group bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl font-black text-green-600 mb-1 group-hover:scale-110 transition-transform duration-300">50+</div>
                        <div class="text-gray-600 font-medium text-sm">Tenaga Pendidik</div>
                    </div>
                    <div class="group bg-white rounded-xl p-4 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <div class="text-3xl font-black text-purple-600 mb-1 group-hover:scale-110 transition-transform duration-300">100+</div>
                        <div class="text-gray-600 font-medium text-sm">Prestasi</div>
                    </div>
                </div>
            </div>

                    </div>
                </div>
                
                <!-- Right Side Images - Fixed to the right of the title -->
                <div class="hidden lg:block absolute right-0 top-0 w-1/3 pl-8" x-data="{ mounted: false }" x-init="$nextTick(() => { mounted = true })">
                    <div class="grid grid-cols-2 gap-4 sticky top-8">
                    <!-- Left Column - Single Tall Image -->
                        <!-- Large Top Image -->
                        <div class="col-span-2">
                            <div x-show="mounted"
                                x-transition:enter="transition ease-out duration-700 delay-300"
                                x-transition:enter-start="opacity-0 -translate-x-8"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="w-full aspect-square rounded-2xl overflow-hidden shadow-lg transform hover:scale-[1.02] transition-all duration-500 mb-4">
                                <img src="{{ asset('asset/images/lapangan.jpeg') }}" 
                                    alt="Lapangan Basket"
                                    class="w-full h-full object-cover object-center">
                            </div>
                        </div>
                        
                        <!-- Two Small Images Below -->
                        <div class="col-span-1">
                            <div x-show="mounted"
                                x-transition:enter="transition ease-out duration-700 delay-500"
                                x-transition:enter-start="opacity-0 translate-x-8"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                class="w-full aspect-square rounded-2xl overflow-hidden shadow-lg transform hover:scale-[1.02] transition-all duration-500">
                                <img src="{{ asset('asset/images/kedai.jpg') }}" 
                                    alt="Kantin Sekolah"
                                    class="w-full h-full object-cover object-center">
                            </div>
                        </div>
                        <div class="col-span-1">
                            <div x-show="mounted"
                                x-transition:enter="transition ease-out duration-700 delay-700"
                                x-transition:enter-start="opacity-0 translate-y-8"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="w-full aspect-square rounded-2xl overflow-hidden shadow-lg transform hover:scale-[1.02] transition-all duration-500">
                                <img src="{{ asset('asset/images/birthday.jpeg') }}" 
                                    alt="Kegiatan Siswa"
                                    class="w-full h-full object-cover object-center">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute -left-8 top-1/3 w-32 h-32 bg-blue-100 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float"></div>
                <div class="absolute -right-8 top-1/3 w-24 h-24 bg-indigo-100 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float-delay"></div>
            </div>
        </div>
    </div>
</div>

<!-- Sambutan Kepala Sekolah -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Photo Section -->
                <div class="lg:col-span-1 bg-gradient-to-br from-blue-600 to-indigo-700 p-0 flex flex-col text-white relative overflow-hidden">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                    
                    <!-- Photo Full Height -->
                    <div class="relative w-full flex-1">
                        <img src="{{ asset('asset/images/kepala sekolah.jpeg') }}" 
                             alt="Kepala Sekolah" 
                             class="w-full h-full object-cover object-center">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-blue-900/40 to-transparent"></div>
                        
                        <!-- Info Overlay on Photo -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-8">
                            <div class="mb-3">
                                <div class="inline-flex items-center gap-2 bg-yellow-400 text-gray-900 px-4 py-2 rounded-full shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                    </svg>
                                    <span class="font-bold text-sm">Kepala Sekolah</span>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-bold mb-2 drop-shadow-lg">Drs. Mulya Mulprihartono, M.Si</h3>
                            <div class="h-1 w-20 bg-yellow-400 rounded-full mb-4 shadow-lg"></div>
                            <div class="bg-white/20 backdrop-blur-md rounded-lg px-4 py-3 inline-block border border-white/30 shadow-xl">
                                <p class="text-xs text-blue-100 mb-1">Periode Jabatan</p>
                                <p class="font-bold text-lg">2020 - Sekarang</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Section -->
                <div class="lg:col-span-2 p-8 lg:p-12">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-blue-600 rounded-lg p-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900">Sambutan Kepala Sekolah</h2>
                    </div>

                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            <span class="text-5xl font-serif text-blue-600 float-left mr-2 leading-none">"</span>
                            Assalamu'alaikum Warahmatullahi Wabarakatuh,
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Puji syukur kita panjatkan kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website resmi sekolah kami. Melalui platform digital ini, kami berkomitmen untuk memberikan informasi terkini mengenai kegiatan, prestasi, dan perkembangan sekolah kepada seluruh stakeholder.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-4 text-justify">
                            Kami senantiasa berupaya memberikan pendidikan berkualitas yang tidak hanya fokus pada aspek akademis, tetapi juga pembentukan karakter dan pengembangan potensi siswa secara holistik. Dengan dukungan tenaga pendidik yang profesional dan fasilitas yang memadai, kami optimis dapat mencetak generasi yang cerdas, berakhlak mulia, dan siap menghadapi tantangan masa depan.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-6 text-justify">
                            Mari kita bersama-sama membangun ekosistem pendidikan yang kondusif demi kemajuan generasi bangsa.
                        </p>
                        
                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-gray-900 font-bold text-lg">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
                            <p class="text-gray-600 italic mt-2">Kepala Sekolah</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visi & Misi Section -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl shadow-lg mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Visi & <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Misi</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Pandangan dan tujuan kami dalam membentuk generasi yang unggul dan berkarakter
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Visi Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Visi</h2>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border-l-4 border-blue-600">
                    <p class="text-gray-700 leading-relaxed text-lg font-medium">
                        "Menjadi lembaga pendidikan yang unggul, berkarakter, dan berwawasan global dalam mencetak generasi yang kompeten, kreatif, dan berakhlak mulia."
                    </p>
                </div>
            </div>

            <!-- Misi Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Misi</h2>
                </div>
                <div class="space-y-4">
                    <div class="flex gap-3 items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center text-white font-bold shadow-md group-hover:scale-110 transition-transform">
                            1
                        </div>
                        <p class="text-gray-700 leading-relaxed pt-1">
                            Menyelenggarakan pendidikan berkualitas dengan kurikulum yang relevan dan inovatif
                        </p>
                    </div>
                    <div class="flex gap-3 items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center text-white font-bold shadow-md group-hover:scale-110 transition-transform">
                            2
                        </div>
                        <p class="text-gray-700 leading-relaxed pt-1">
                            Membentuk karakter siswa yang berakhlak mulia, mandiri, dan bertanggung jawab
                        </p>
                    </div>
                    <div class="flex gap-3 items-start group">
                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center text-white font-bold shadow-md group-hover:scale-110 transition-transform">
                            3
                        </div>
                        <p class="text-gray-700 leading-relaxed pt-1">
                            Mengembangkan potensi siswa melalui kegiatan akademik dan non-akademik
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Program Keahlian Section -->
<div class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 py-20 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute top-0 right-0 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    <div class="absolute bottom-0 left-1/2 w-72 h-72 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-16" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div x-show="show" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2.5 rounded-full mb-6 shadow-lg">
                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span class="font-bold text-sm tracking-wide">PROGRAM KEAHLIAN</span>
            </div>
            
            <h2 x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-150"
                x-transition:enter-start="opacity-0 transform -translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                Jurusan di <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">SMK Negeri 4 Bogor</span>
            </h2>
            
            <p x-show="show"
               x-transition:enter="transition ease-out duration-700 delay-300"
               x-transition:enter-start="opacity-0 transform -translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0"
               class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Pilih jurusan yang sesuai dengan minat dan bakatmu untuk masa depan yang cerah
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- PPLG -->
            <div x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 400)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform translate-y-8"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer">
                <!-- Gradient Border Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-400 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"></div>
                <div class="absolute inset-[2px] bg-white rounded-3xl"></div>
                
                <!-- Content -->
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-600 p-8 flex items-center justify-center h-56 relative overflow-hidden">
                        <div class="absolute inset-0 bg-grid-white/10"></div>
                        <img src="{{ asset('asset/images/Logo PPLG.png') }}" 
                             alt="Logo PPLG" 
                             class="h-36 w-auto object-contain relative z-10 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 drop-shadow-2xl">
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300">PPLG</h3>
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                <svg class="w-5 h-5 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm text-blue-600 font-bold uppercase tracking-wide">Pengembangan Perangkat Lunak dan Gim</p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Mempelajari pemrograman, pengembangan aplikasi, web development, dan game development
                        </p>
                    </div>
                </div>
            </div>

            <!-- TJKT -->
            <div x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 550)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform translate-y-8"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-green-400 to-emerald-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"></div>
                <div class="absolute inset-[2px] bg-white rounded-3xl"></div>
                
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-green-500 via-green-600 to-emerald-600 p-8 flex items-center justify-center h-56 relative overflow-hidden">
                        <div class="absolute inset-0 bg-grid-white/10"></div>
                        <img src="{{ asset('asset/images/Logo TJKT.png') }}" 
                             alt="Logo TJKT" 
                             class="h-36 w-auto object-contain relative z-10 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 drop-shadow-2xl">
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-green-600 transition-colors duration-300">TJKT</h3>
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center group-hover:bg-green-600 transition-colors duration-300">
                                <svg class="w-5 h-5 text-green-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm text-green-600 font-bold uppercase tracking-wide">Teknik Jaringan Komputer dan Telekomunikasi</p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Mempelajari instalasi jaringan, konfigurasi server, keamanan jaringan, dan telekomunikasi
                        </p>
                    </div>
                </div>
            </div>

            <!-- TPFL -->
            <div x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 700)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform translate-y-8"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-400 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"></div>
                <div class="absolute inset-[2px] bg-white rounded-3xl"></div>
                
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-purple-500 via-purple-600 to-pink-600 p-8 flex items-center justify-center h-56 relative overflow-hidden">
                        <div class="absolute inset-0 bg-grid-white/10"></div>
                        <img src="{{ asset('asset/images/Logo TPFL.png') }}" 
                             alt="Logo TPFL" 
                             class="h-36 w-auto object-contain relative z-10 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 drop-shadow-2xl">
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-purple-600 transition-colors duration-300">TPFL</h3>
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center group-hover:bg-purple-600 transition-colors duration-300">
                                <svg class="w-5 h-5 text-purple-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm text-purple-600 font-bold uppercase tracking-wide">Teknik Pengelasan dan Fabrikasi Logam</p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Mempelajari teknik pengelasan, fabrikasi logam, dan konstruksi baja
                        </p>
                    </div>
                </div>
            </div>

            <!-- TO -->
            <div x-data="{ show: false }" 
                 x-init="setTimeout(() => show = true, 850)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform translate-y-8"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"></div>
                <div class="absolute inset-[2px] bg-white rounded-3xl"></div>
                
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-orange-500 via-orange-600 to-red-600 p-8 flex items-center justify-center h-56 relative overflow-hidden">
                        <div class="absolute inset-0 bg-grid-white/10"></div>
                        <img src="{{ asset('asset/images/logo TO.png') }}" 
                             alt="Logo TO" 
                             class="h-36 w-auto object-contain relative z-10 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 drop-shadow-2xl">
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors duration-300">TO</h3>
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center group-hover:bg-orange-600 transition-colors duration-300">
                                <svg class="w-5 h-5 text-orange-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="text-sm text-orange-600 font-bold uppercase tracking-wide">Teknik Otomotif</p>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Mempelajari perawatan dan perbaikan kendaraan, sistem mesin, dan teknologi otomotif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .bg-grid-white\/10 {
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
</style>

<!-- Latest Posts Section -->
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div x-show="show" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2.5 rounded-full mb-6 shadow-lg">
                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                <span class="font-bold text-sm tracking-wide">BERITA TERBARU</span>
            </div>
            
            <h2 x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-150"
                x-transition:enter-start="opacity-0 transform -translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                Informasi & <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Berita Sekolah</span>
            </h2>
            
            <p x-show="show"
               x-transition:enter="transition ease-out duration-700 delay-300"
               x-transition:enter-start="opacity-0 transform -translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0"
               class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed mb-8">
                Update terkini seputar kegiatan, prestasi, dan informasi penting sekolah
            </p>

            <a x-show="show"
               x-transition:enter="transition ease-out duration-700 delay-400"
               x-transition:enter-start="opacity-0 transform translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0"
               href="{{ route('posts.index') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3.5 rounded-full font-bold hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Lihat Semua Berita
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestPosts as $index => $post)
                <div x-data="{ show: false }" 
                     x-init="setTimeout(() => show = true, {{ 500 + ($index * 150) }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-8"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    
                    <!-- Icon Header -->
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-6 relative overflow-hidden">
                        <div class="absolute inset-0 bg-grid-white/10"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="text-right">
                                <div class="text-white/80 text-xs font-medium">{{ $post->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 space-y-4">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2 leading-tight">
                            <a href="{{ route('posts.show', $post) }}">
                                {{ $post->judul }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                            {{ Str::limit(strip_tags($post->isi), 120) }}
                        </p>

                        <a href="{{ route('posts.show', $post) }}" 
                           class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-300 group/link">
                            <span>Baca Selengkapnya</span>
                            <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                    <!-- Bottom Accent -->
                    <div class="h-1 bg-gradient-to-r from-blue-500 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                </div>
            @empty
                <div class="col-span-3">
                    <div class="text-center py-16 bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl border-2 border-dashed border-gray-300">
                        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Berita</h3>
                        <p class="text-gray-500">Berita terbaru akan ditampilkan di sini</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Latest Galeries Section -->
<div class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 py-20 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="text-center mb-16" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div x-show="show" 
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2.5 rounded-full mb-6 shadow-lg">
                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="font-bold text-sm tracking-wide">GALERI FOTO</span>
            </div>
            
            <h2 x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-150"
                x-transition:enter-start="opacity-0 transform -translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                Dokumentasi <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Kegiatan Sekolah</span>
            </h2>
            
            <p x-show="show"
               x-transition:enter="transition ease-out duration-700 delay-300"
               x-transition:enter-start="opacity-0 transform -translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0"
               class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed mb-8">
                Momen berharga dan kegiatan sekolah yang terdokumentasi dengan baik
            </p>

            <a x-show="show"
               x-transition:enter="transition ease-out duration-700 delay-400"
               x-transition:enter-start="opacity-0 transform translate-y-4"
               x-transition:enter-end="opacity-100 transform translate-y-0"
               href="{{ route('galeries.index') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3.5 rounded-full font-bold hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Lihat Semua Galeri
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($latestGaleries as $index => $galery)
                <div x-data="{ show: false }" 
                     x-init="setTimeout(() => show = true, {{ 500 + ($index * 150) }})"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 transform translate-y-8"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     class="w-full">
                    <a href="{{ route('galeries.show', $galery) }}" class="group block h-full">
                        <div class="relative bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 h-full flex flex-col">
                            <!-- Image Container -->
                            <div class="relative overflow-hidden aspect-square bg-gray-100">
                                @if($galery->fotos->count() > 0)
                                    <div class="relative w-full h-full">
                                        <!-- Loading Indicator -->
                                        <div class="absolute inset-0 flex items-center justify-center bg-gray-100">
                                            <div class="animate-pulse flex space-x-2">
                                                <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                                                <div class="w-3 h-3 bg-gray-300 rounded-full" style="animation-delay: 0.2s"></div>
                                                <div class="w-3 h-3 bg-gray-300 rounded-full" style="animation-delay: 0.4s"></div>
                                            </div>
                                        </div>
                                        <!-- Actual Image with Lazy Loading -->
                                        <img src="{{ asset('storage/' . $galery->fotos->first()->path) }}" 
                                             alt="{{ $galery->judul }} - Galeri {{ $galery->judul }}" 
                                             loading="lazy"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                             onload="this.previousElementSibling.style.display='none';">
                                    </div>
                                @else
                                    <div class="w-full h-full aspect-square flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                    <div class="text-white">
                                        <h3 class="font-bold text-lg">{{ $galery->judul }}</h3>
                                        <p class="text-sm opacity-90">{{ $galery->fotos->count() }} Foto</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Content -->
                            <div class="p-4 flex-grow flex flex-col">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-1">
                                    {{ $galery->judul }}
                                </h3>
                                @if($galery->deskripsi)
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2 flex-grow">
                                        {{ $galery->deskripsi }}
                                    </p>
                                @endif
                                <div class="flex items-center justify-between text-sm text-gray-500 pt-2 border-t border-gray-100">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $galery->created_at->format('d M Y') }}
                                    </span>
                                    <span class="inline-flex items-center bg-blue-50 text-blue-600 px-2 py-1 rounded-full text-xs">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        {{ $galery->views }}
                                    </span>
                                </div>
                            </div>

                            <!-- Bottom Accent -->
                            <div class="h-1 bg-gradient-to-r from-blue-500 to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-20 bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-lg">
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full mb-6">
                            <svg class="w-12 h-12 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Galeri</h3>
                        <p class="text-gray-600">Galeri foto kegiatan sekolah akan ditampilkan di sini</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
