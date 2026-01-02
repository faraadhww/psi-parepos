@extends('layouts.app')

@section('content')

{{-- Background abu-abu muda supaya area putih berita terlihat jelas --}}
<div class="bg-gray-50 min-h-screen py-10 flex justify-center"> 
    
    {{-- max-w-4xl membatasi lebar agar tidak terlalu lebar saat di monitor PC --}}
    {{-- mx-auto memastikan div ini berada di tengah --}}
    <div class="w-full max-w-4xl mx-auto px-4"> 
        
        {{-- Area Putih Konten Berita --}}
        <div class="bg-white p-8 md:p-12 rounded-2xl shadow-2xl ring-1 ring-gray-200"> 
            
            {{-- Breadcrumb --}}
            <div class="text-sm text-gray-500 mb-4">
                <a href="{{ route('landing') }}" class="hover:text-blue-600">Beranda</a> > 
                <span class="text-gray-700 font-semibold">{{ $berita->category ?? 'Daerah' }}</span>
            </div>

            {{-- Kategori Header --}}
            <span class="text-md font-bold text-red-600 block mb-1">
                {{ ($berita->category === 'Daerah') ? 'Kabupaten Maros' : $berita->category }}
            </span>
            
            {{-- Judul Berita --}}
            <h1 class="text-3xl md:text-5xl font-extrabold text-blue-900 mt-2 mb-6 leading-tight">
                {{ $berita->title }}
            </h1>

            {{-- Info Meta (Penulis & Tanggal) --}}
            <div class="text-sm text-gray-700 mb-8 flex items-center space-x-4 border-b pb-4">
                <span class="font-semibold">{{ $berita->author ?? 'Redaksi Parepos' }} - {{ $berita->category ?? 'Daerah' }}</span>
                
                <span class="text-gray-500"> 
                    | {{ $berita->published_at ? $berita->published_at->format('d F Y') : $berita->created_at->format('d F Y') }}
                </span>
                
                <div class="ml-auto flex space-x-3 text-gray-500">
                    <span class="font-semibold text-gray-700 uppercase">Bagikan</span>
                    <i class="fab fa-facebook-f hover:text-blue-600 cursor-pointer"></i>
                    <i class="fab fa-twitter hover:text-blue-400 cursor-pointer"></i>
                    <i class="fab fa-whatsapp hover:text-green-500 cursor-pointer"></i>
                </div>
            </div>

            {{-- Gambar Utama --}}
            <img 
                    src="{{ $berita->main_image_path ? asset('storage/' . $berita->main_image_path) : asset('image/default-news.jpg') }}" 
                    alt="{{ $berita->title }}" 
                    class="w-full h-[300px] md:h-[500px] object-cover rounded-2xl shadow-lg border-4 border-white"
                >

            {{-- Isi Konten Berita --}}
            <div class="text-gray-800 leading-relaxed text-lg space-y-6"> 
                <p class="font-bold text-gray-900 mb-4 italic">
                    MAROS, PAREPOS.FAJAR.CO.ID -
                </p>
                <div class="whitespace-pre-line">
                    {{ $berita->content }}
                </div>
                <p>
                    Aksi ini langsung mendapat pujian masyarakat dan diikuti dengan membantu personel kepolisian untuk turun langsung membersihkan sampah yang berserakan di depan Markas Kepolisian Resor (Mapolres) Maros Jalan Jenderal Ahmad Yani, Selasa 30 April 2024 dini hari.
                </p>
            </div>
            
            {{-- Tombol Komentar (Bottom) --}}
            <div class="mt-12 pt-6 border-t border-gray-100 flex justify-center">
                <button class="bg-blue-600 text-white px-8 py-2.5 rounded-full text-sm font-bold hover:bg-blue-700 shadow-md transition transform active:scale-95">
                    Tulis Komentar
                </button>
            </div>
        </div>
    </div>
</div>

@endsection