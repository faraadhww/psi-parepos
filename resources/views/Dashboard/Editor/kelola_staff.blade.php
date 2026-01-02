@extends('layouts.dashboard', ['title' => 'Kelola Staf'])

@section('dashboard_content')
<div class="p-10 bg-white min-h-screen font-sans text-[#333333]">
    <div class="max-w-5xl mx-auto mb-6">
        <a href="{{ route('dashboard.staff') }}" class="flex items-center text-[#0087ca] no-underline font-bold text-sm hover:underline transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Manajemen Staf
        </a>
    </div>

    <div class="max-w-5xl mx-auto border border-[#e0e0e0] rounded-xl p-10 shadow-sm bg-white relative">
        <form action="{{ route('dashboard.staff.update', $user->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="mb-10">
                <h2 class="text-[#0087ca] text-xl font-bold mb-6">Data Pribadi & Akun</h2>
                <div class="grid grid-cols-2 gap-x-12 gap-y-6">
                    
                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                            placeholder="Masukkan nama ..." 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder-gray-400 text-sm bg-white shadow-sm">
                    </div>

                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                            placeholder="Masukkan email ..." 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder-gray-400 text-sm bg-white shadow-sm">
                    </div>

                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">ID Staf (Username) <span class="text-red-500">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                            placeholder="Masukkan username ..." 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder-gray-400 text-sm bg-white shadow-sm">
                    </div>

                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">Password Baru <span class="text-xs font-normal text-gray-400">(Kosongkan jika tidak diganti)</span></label>
                        <input type="password" name="password" placeholder="********" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder-gray-400 text-sm bg-white shadow-sm">
                    </div>
                </div>
            </div>

            <div class="mb-12">
                <h2 class="text-[#0087ca] text-xl font-bold mb-6">Hak Akses</h2>
                <div class="max-w-md space-y-6">
                    
                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">Peran (Role)</label>
                        <div class="relative">
                            <select name="role_id" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm bg-white appearance-none cursor-pointer">
                                <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Wartawan</option>
                                <option value="3" {{ $user->role_id == 3 ? 'selected' : '' }}>Editor</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block font-bold text-sm text-gray-700">Status Akun</label>
                        <div class="relative">
                            <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm bg-white appearance-none cursor-pointer">
                                <option value="Aktif" {{ $user->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ $user->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-100">
                <button type="submit" class="bg-[#2986cc] hover:bg-[#1e6aa3] text-white font-bold py-2.5 px-8 rounded-lg text-sm transition shadow-md active:scale-95">
                    Simpan Perubahan
                </button>
                <a href="{{ route('dashboard.staff') }}" class="bg-[#70777d] hover:bg-[#5a6167] text-white font-bold py-2.5 px-10 rounded-lg text-sm transition shadow-md no-underline flex items-center justify-center active:scale-95">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection