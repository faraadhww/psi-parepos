@extends('layouts.dashboard', ['title' => 'Pengaturan Akun'])

@section('dashboard_content')

    {{-- Judul Halaman --}}
    <h1 class="text-4xl font-extrabold text-blue-800 mb-6 border-b-4 border-blue-600 pb-2 inline-block drop-shadow-md">
        Pengaturan Akun
    </h1>

    {{-- Notifikasi (Placeholder untuk Success/Error) --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-md" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md shadow-md" role="alert">
            {{ session('error') }}
        </div>
    @endif
    
    {{-- Form 1: Informasi Profil Dasar --}}
    <div class="bg-white p-6 rounded-xl shadow-xl mb-8 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Informasi Profil</h2>
        
        {{-- ⚠️ Catatan: Anda perlu membuat route POST/PATCH untuk menangani update ini --}}
        <form action="#" method="POST" class="space-y-4">
            @csrf
            @method('PATCH') 

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ Auth::user()->name ?? 'Nama Pengguna' }}" required 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ Auth::user()->email ?? 'user@parepos.com' }}" required 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            {{-- Tombol Simpan --}}
            <div class="pt-4">
                <button type="submit" 
                        class="py-2 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    
    {{-- Form 2: Perbarui Password --}}
    <div class="bg-white p-6 rounded-xl shadow-xl border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2">Perbarui Password</h2>
        
        {{-- ⚠️ Catatan: Anda perlu membuat route POST/PATCH untuk menangani update password --}}
        <form action="#" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            {{-- Password Lama --}}
            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700">Password Lama</label>
                <input type="password" id="current_password" name="current_password" required 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" id="new_password" name="new_password" required 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Konfirmasi Password Baru --}}
            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" required 
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            {{-- Tombol Ubah Password --}}
            <div class="pt-4">
                <button type="submit" 
                        class="py-2 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 transition">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>

@endsection