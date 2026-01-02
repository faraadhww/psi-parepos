@extends('layouts.dashboard', ['title' => 'Detail Arsip'])

@section('dashboard_content')
<div class="min-h-screen bg-white font-sans text-[#333333]">
    <div class="max-w-[1100px] mx-auto pt-10 px-4">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('dashboard.archive') }}" class="flex items-center text-[#0087ca] no-underline font-semibold text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Arsip Publikasi
            </a>

            <div class="text-right">
                <p class="m-0 text-sm font-bold">Prioritas: <span class="font-normal text-gray-700">Headline</span></p>
                <p class="m-0 text-[11px] text-gray-500 mt-1">
                    Tanggal & Waktu Tayang: <span class="text-gray-700">20 Desember 2025, 08:00 WIB</span>
                </p>
            </div>
        </div>

        <div class="border border-[#e0e0e0] rounded-lg p-12 relative shadow-sm">
            
            <div class="text-center mb-10">
                <h2 class="text-2xl font-bold leading-tight max-w-[800px] mx-auto">
                    {{ $news->title }}
                </h2>
            </div>

            <div class="space-y-6 text-[13px] leading-relaxed max-w-[900px] mx-auto">
                <div>
                    <h4 class="font-bold m-0 mb-1">Wartawan</h4>
                    <p class="m-0 text-gray-600">
                        {{ $news->user->name ?? 'Budi Santoso' }}, Nama wartawan yang meloloskan berita disini/ Nama Validator disini
                    </p>
                </div>

                <div>
                    <h4 class="font-bold m-0 mb-1">Kategori:</h4>
                    <p class="m-0 text-gray-600">[{{ $news->category ?? 'Nama Kategori Di sini' }}]</p>
                </div>

                <div>
                    <h4 class="font-bold m-0 mb-1">Isi Berita:</h4>
                    <div class="text-gray-600 text-justify space-y-2">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>

                <div class="pt-2">
                    <h4 class="font-bold m-0 mb-4">Lampiran:</h4>
                    <div class="flex flex-wrap gap-4">
                        <div class="w-[145px] h-[145px] bg-[#f0f0f0] rounded-lg border border-[#dcdcdc] flex items-center justify-center overflow-hidden">
                            @if($news->main_image_path)
                                <img src="{{ asset('storage/' . $news->main_image_path) }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://via.placeholder.com/60x60?text=Image" class="opacity-20">
                            @endif
                        </div>
                        
                        <div class="w-[145px] h-[145px] bg-[#f0f0f0] rounded-lg border border-[#dcdcdc] flex items-center justify-center overflow-hidden">
                            <img src="https://via.placeholder.com/60x60?text=Image" class="opacity-20">
                        </div>
                        <div class="w-[145px] h-[145px] bg-[#f0f0f0] rounded-lg border border-[#dcdcdc] flex items-center justify-center overflow-hidden">
                            <img src="https://via.placeholder.com/60x60?text=Image" class="opacity-20">
                        </div>
                        <div class="w-[145px] h-[145px] bg-[#f0f0f0] rounded-lg border border-[#dcdcdc] flex items-center justify-center overflow-hidden">
                            <img src="https://via.placeholder.com/60x60?text=Image" class="opacity-20">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex justify-end">
                <form action="{{ route('dashboard.archive.unpublish', $news->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-[#ff0000] hover:bg-red-700 text-white font-bold py-2 px-10 rounded text-[12px] uppercase transition-all duration-200 shadow-sm border-none">
                        Tarik Berita
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-4 text-right">
            <span class="text-[10px] text-gray-400">© 2025 Parepos</span>
        </div>
    </div>
</div>
@endsection