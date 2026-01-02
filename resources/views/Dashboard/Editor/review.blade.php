@extends('layouts.dashboard', ['title' => 'Tugas Saya'])

@section('dashboard_content')
<div class="p-8 bg-gray-50 min-h-screen">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-5xl font-extrabold text-blue-500 tracking-tight">Tugas Saya</h1>
        <div class="bg-gray-200 px-6 py-2 rounded-lg font-bold text-gray-600 shadow-sm">
            Total Berita Menunggu Sunting: {{ $beritaAntrian->total() }}
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="flex flex-wrap gap-4 mb-8 items-center">
        <div class="relative flex-1 min-w-[300px]">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text" placeholder="Cari tugas review..." class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
        </div>
        
        <div class="flex gap-4">
            <select class="border border-gray-300 rounded-xl px-4 py-3 bg-white font-semibold text-gray-700 shadow-sm outline-none focus:ring-2 focus:ring-blue-500">
                <option>Semua Kategori</option>
            </select>
            <select class="border border-gray-300 rounded-xl px-4 py-3 bg-white font-semibold text-gray-700 shadow-sm outline-none focus:ring-2 focus:ring-blue-500">
                <option>Urutkan: Terbaru</option>
            </select>
        </div>
    </div>

    {{-- Tabel Utama --}}
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-800 uppercase tracking-wider border-r">ID</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-800 uppercase tracking-wider border-r">Judul Berita</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-800 uppercase tracking-wider border-r">Kategori</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-800 uppercase tracking-wider border-r">Penulis</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-800 uppercase tracking-wider border-r">Masuk Pada</th>
                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-800 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($beritaAntrian as $item)
                <tr class="hover:bg-blue-50 transition-colors duration-200">
                    <td class="px-6 py-5 text-sm font-medium text-gray-600 border-r">
                        B{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-6 py-5 text-sm font-bold text-blue-500 border-r">
                        <a href="{{ route('dashboard.edit_task', $item->id) }}" class="underline decoration-2 underline-offset-4 hover:text-blue-700">
                            {{ Str::limit($item->title, 45) }}
                        </a>
                    </td>
                    <td class="px-6 py-5 text-sm text-gray-700 border-r">
                        {{ $item->category ?? 'Umum' }}
                    </td>
                    <td class="px-6 py-5 text-sm text-gray-700 border-r">
                        {{ $item->user->name ?? 'Wartawan' }}
                    </td>
                    <td class="px-6 py-5 text-sm text-gray-700 border-r">
                        {{ $item->created_at->format('d M Y, H:i') }} WIB
                    </td>
                    <td class="px-6 py-5 text-center">
                        <a href="{{ route('dashboard.edit_task', $item->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full text-xs font-black shadow-md transition-transform transform hover:scale-105 inline-block">
                            Periksa
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-20 text-center text-gray-400 font-medium italic">
                        Belum ada berita yang perlu direview.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection