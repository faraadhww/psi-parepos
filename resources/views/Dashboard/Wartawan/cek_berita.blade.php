@extends('layouts.dashboard', ['title' => 'Detail Tugas Saya'])

@section('dashboard_content')

    {{-- Header: Nomor Tugas & Waktu (Kanan Atas) --}}
    <div class="flex flex-col items-end mb-6">
        <span class="text-lg font-bold text-gray-800">
            Detail Keputusan: B{{ $news->id ?? '0121' }}
        </span>
        <span class="text-sm text-gray-500">
            Waktu Diambil: {{ $news->updated_at->format('d F Y, H:i') ?? '10 November 2025, 10:45' }} WIB
        </span>
    </div>

    {{-- Tombol Kembali --}}
    <div class="mb-6 max-w-5xl mx-auto">
        <a href="{{ route('dashboard.meliput') }}" class="text-blue-500 hover:text-blue-700 font-semibold flex items-center transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Tugas Saya
        </a>
    </div>

    {{-- Card Utama --}}
    <div class="max-w-5xl mx-auto bg-white p-10 rounded-xl shadow-sm border border-gray-100 mb-10">
        
        <h2 class="text-3xl font-extrabold text-gray-900 text-center mb-10 leading-tight">
            {{ $news->title ?? 'Judul Berita' }}
        </h2>
        
        {{-- Konten Berita --}}
        <div class="space-y-6 mb-10 text-gray-800 border-b pb-8">
            <div>
                <p class="font-bold text-lg">Pengirim:</p>
                <p class="text-gray-700">{{ $news->user->name ?? 'Nama Pengirim' }}</p>
            </div>

            <div>
                <p class="font-bold text-lg">Kategori:</p>
                <p class="text-gray-700">[{{ $news->category ?? 'Kategori' }}]</p>
            </div>

            <div>
                <p class="font-bold text-lg">Isi Berita:</p>
                <div class="text-gray-700 leading-relaxed text-justify prose max-w-none">
                    {!! nl2br(e($news->content)) ?? 'Isi berita...' !!}
                </div>
            </div>
        </div>

        {{-- Bagian Media (Lampiran & Unggah Berurutan Kebawah) --}}
        <div class="space-y-8">
            
            {{-- Bagian Lampiran --}}
            <div>
                <p class="font-bold text-lg mb-4">Lampiran:</p>
                <div class="flex flex-wrap gap-4">
                    @if ($news->main_image_path)
                        <div class="w-44 h-44 bg-gray-50 rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                            <img src="{{ asset('storage/' . $news->main_image_path) }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-44 h-44 bg-gray-100 rounded-xl flex items-center justify-center border-2 border-dashed border-gray-200">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Bagian Unggah Foto Liputan (Sekarang di Bawah Lampiran) --}}
            <div>
                <p class="font-bold text-lg mb-4">Unggah Foto Liputan:</p>
                <form id="formKirimEditor" action="{{ route('dashboard.wartawan.kirim_ke_editor', $news->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    
                    <div class="relative border-2 border-dashed border-blue-200 rounded-xl p-10 bg-blue-50/30 hover:bg-blue-50 transition text-center group cursor-pointer max-w-2xl">
                        <input type="file" name="foto_liputan" id="foto_liputan" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        
                        <div class="space-y-3">
                            <div class="mx-auto h-12 w-12 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                            </div>
                            <p class="text-sm text-gray-600">
                                Drag & drop gambar atau <span class="text-blue-600 font-bold">Pilih Gambar</span>
                            </p>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Maks. 5MB | Format: JPG, PNG</p>
                        </div>
                    </div>
                    
                    <div id="file-name-preview" class="mt-3 text-sm text-blue-600 font-medium hidden flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                        <span id="file-text"></span>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end space-x-4 mt-12 pt-8 border-t">
            <button type="button" onclick="document.getElementById('modalTolak').classList.remove('hidden')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-10 rounded-lg transition-all shadow-sm">
                Tolak Berita
            </button>
            <button type="submit" form="formKirimEditor" class="bg-[#3391cf] hover:bg-[#2879ad] text-white font-bold py-3 px-10 rounded-lg transition-all shadow-sm">
                Kirim Berita
            </button>
        </div>
    </div>

    <div id="modalTolak" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        
        <div class="relative bg-white rounded-xl shadow-lg max-w-lg w-full p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Alasan Penolakan</h3>
            
                <form action="/dashboard/tugas/tolak/{{ $news->id }}" method="POST">
                @csrf
                <textarea name="reason" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500" placeholder="Tuliskan alasan kenapa berita ini ditolak..." required></textarea>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="toggleModal('modalTolak')" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('foto_liputan');
            const previewContainer = document.getElementById('file-name-preview');
            const previewText = document.getElementById('file-text');

            fileInput.addEventListener('change', function() {
                if(this.files && this.files.length > 0) {
                    previewContainer.classList.remove('hidden');
                    previewText.textContent = this.files[0].name;
                }
            });
        });
    </script>

@endsection