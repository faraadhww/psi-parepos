@extends('layouts.dashboard', ['title' => 'Manajemen Staf'])

@section('dashboard_content')
<div class="p-8 bg-gray-50 min-h-screen">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-5xl font-extrabold text-blue-500 tracking-tight shadow-text">Manajemen Staf</h1>
        <div class="bg-gray-200 px-6 py-2 rounded-lg font-bold text-gray-700 shadow-sm">
            Total Pengguna Aktif: {{ $staffList->where('status', 'Aktif')->count() }}
        </div>
    </div>

    {{-- Filter & Action --}}
    <div class="flex flex-wrap gap-4 mb-6 items-center">
        <div class="relative flex-1 min-w-[300px]">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" placeholder="Search..." class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl leading-5 bg-white shadow-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        
        <div class="flex gap-4">
            <select class="border border-gray-300 rounded-xl px-4 py-3 bg-white font-semibold text-gray-700 shadow-sm outline-none focus:ring-2 focus:ring-blue-500">
                <option>Filter Peran: Semua Peran (Role)</option>
                <option>Wartawan</option>
            </select>
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                <span class="text-xl">+</span> TAMBAH STAF BARU
            </button>
        </div>
    </div>

    {{-- Sortir Bar --}}
    <div class="mb-6">
        <select class="border border-gray-300 rounded-xl px-4 py-2 bg-white font-semibold text-gray-700 shadow-sm outline-none">
            <option>Sortir Berdasarkan: Status Akun</option>
        </select>
    </div>

    {{-- Tabel Manajemen Staf --}}
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-200 border-b-2 border-gray-300">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-bold text-black uppercase border-r border-gray-300">ID Staf</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-black uppercase border-r border-gray-300">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-black uppercase border-r border-gray-300">Email</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-black uppercase border-r border-gray-300">Peran (Role)</th>
                    <th class="px-6 py-4 text-center text-sm font-bold text-black uppercase border-r border-gray-300">Status Akun</th>
                    <th class="px-6 py-4 text-center text-sm font-bold text-black uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($staffList as $staff)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700 border-r">ID{{ str_pad($staff->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800 border-r">{{ $staff->name }}</td>
                    <td class="px-6 py-4 text-sm text-blue-600 border-r italic">{{ $staff->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700 border-r">Wartawan</td>
                    <td class="px-6 py-4 text-center border-r">
                        @if($staff->status == 'Aktif')
                            <span class="bg-green-500 text-white px-6 py-1 rounded-md text-xs font-bold">Aktif</span>
                        @else
                            <span class="bg-red-600 text-white px-4 py-1 rounded-md text-xs font-bold">Ditangguhkan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('dashboard.staff.edit', $staff->id) }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-1.5 rounded-md text-xs font-bold shadow-sm transition-colors no-underline">
                            Kelola Staff
                        </a>
                    </td>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic">Data staf tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .shadow-text {
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
</style>
@endsection