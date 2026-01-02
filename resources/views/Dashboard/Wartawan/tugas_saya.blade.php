@extends('layouts.dashboard', ['title' => 'Tugas Saya'])

@section('dashboard_content')

    {{-- Header dan Total Tugas --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-blue-800 pb-1 inline-block drop-shadow-md">
            Tugas Saya
        </h1>
        {{-- Total Tugas Aktif Saya --}}
        <div class="text-right">
            <span class="text-lg font-bold text-gray-700">Total Tugas Aktif Saya: 
                <span class="text-red-600 ml-1">{{ $myTasks->count() }}</span>
            </span>
        </div>
    </div>

    {{-- Filter, Sortir, dan Search Bar (FORM GET) --}}
    <div class="bg-white p-4 rounded-xl shadow-md mb-6 border border-gray-200">
        {{-- Menggunakan GET method untuk filtering/sorting --}}
        <form method="GET" action="{{ route('dashboard.meliput') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
            
            {{-- Search Bar --}}
            <div class="md:col-span-1">
                <div class="relative">
                    <input type="text" name="search" placeholder="Search Judul Berita atau Pengirim..." 
                           class="w-full border-gray-300 rounded-md shadow-sm p-2 pl-10 text-base border focus:ring-blue-500 focus:border-blue-500"
                           value="{{ request('search') }}">
                    <button type="submit" class="hidden">Search</button>
                    <svg class="h-5 w-5 absolute top-1/2 left-3 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            {{-- Sortir Berdasarkan --}}
            <div class="md:col-span-1 flex items-center space-x-2">
                <label for="sort_by" class="text-sm font-semibold text-gray-700 whitespace-nowrap">Sortir:</label>
                <select name="sort" onchange="this.form.submit()"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-sm border focus:ring-blue-500 focus:border-blue-500">
                    <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Waktu Diambil Terbaru</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Waktu Diambil Terlama</option>
                </select>
            </div>

            {{-- Filter Kategori --}}
            <div class="md:col-span-1">
                <select name="category" onchange="this.form.submit()"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-sm border focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Filter Kategori: Semua Kategori</option>
                    <option value="Nasional" {{ request('category') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Daerah" {{ request('category') == 'Daerah' ? 'selected' : '' }}>Daerah</option>
                </select>
            </div>
        </form>
    </div>
    
    {{-- Tabel Daftar Tugas --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        
        <table class="min-w-full divide-y divide-gray-200 table-fixed">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/3">Judul Berita</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Pengirim</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Waktu Diambil</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($myTasks as $berita)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $berita->id ?? 'B000' }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900 break-words">
                             {{ Str::limit($berita->title, 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $berita->category ?? 'Ekonomi' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $berita->user->name ?? 'Risa H.' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-semibold">
                            {{ $berita->updated_at->diffForHumans() ?? '2 Jam Lalu' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('dashboard.editTask', $berita->id) }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1.5 px-4 rounded-md shadow-md transition text-xs">
                                Cek Berita
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-500">
                            Anda belum mengambil tugas apa pun. Cek di **Antrian Tugas Baru**.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection