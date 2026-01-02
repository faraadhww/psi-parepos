@extends('layouts.dashboard', ['title' => 'Arsip Keputusan'])

@section('dashboard_content')

    <h1 class="text-3xl font-extrabold text-blue-800 mb-6 pb-2 inline-block">
        Arsip Keputusan
    </h1>
    <p class="text-sm text-gray-600 mb-6">Total Keputusan Diselesaikan: {{ $archiveList->count() }}</p>

    {{-- Pencarian dan Filter (Sesuai Desain Anda) --}}
    <div class="flex justify-between items-center mb-6">
        <input type="text" placeholder="Search..." class="border p-2 rounded w-1/3">
        <select class="border p-2 rounded">
            <option>Filter Status Keputusan: Semua Status</option>
            <option>Lolos</option>
            <option>Ditolak</option>
            <option>Revisi</option>
        </select>
    </div>

    {{-- Tabel Arsip --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Berita</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Keputusan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Keputusan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($archiveList as $berita)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $berita->id }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-blue-600 hover:text-blue-800">
                             <a href="#">{{ Str::limit($berita->title, 50) }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $berita->category }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($berita->status == 'Diterbitkan') bg-green-100 text-green-800 
                                @elseif($berita->status == 'Ditolak') bg-red-100 text-red-800 
                             @else bg-yellow-100 text-yellow-800 
                             @endif">
                             {{ $berita->status }}
                            </span>
                            </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $berita->updated_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">Tidak ada arsip keputusan yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection