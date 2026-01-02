<?php
    // File ini berfungsi sebagai layout dasar untuk semua halaman dashboard.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - PARE POS</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet"> 
    <style>
        .dashboard-split { min-height: 100vh; }
        .sidebar-gradient { 
            background-image: linear-gradient(to bottom right, #1d4ed8, #3b82f6); 
        } 
        .active-menu { 
            background-color: rgba(255, 255, 255, 0.2); 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15); 
            border-left: 5px solid white; 
            padding-left: 19px !important; 
        }
        .logo-times-new-roman { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 20px; 
            color: white; 
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    
    @php
        $currentRoute = request()->route() ? request()->route()->getName() : '';
        $user = Auth::user();
        // Asumsi Role ID: 1=User/Umum, 2=Wartawan, 3=Editor
        $roleId = $user ? ($user->role_id ?? 1) : 0; 
        $roleName = $user->role->name ?? 'Tamu';
        
        $reviewCount = 15; 
    @endphp
    
    <div class="dashboard-split flex">
        
        {{-- Sidebar (Kiri) --}}
        <aside class="w-64 sidebar-gradient text-white shadow-2xl p-6 flex-shrink-0 relative">
            
            {{-- Logo dan Info Pengguna --}}
            <div class="mb-8 flex items-end">
                <div class="cursor-default"> 
                    <span class="logo-times-new-roman font-extrabold">PAREPOS</span>
                    <span class="text-xs font-normal text-red-500 ml-0.5">.co.id</span> 
                </div>
            </div>
            <div class="text-center mb-6 p-3 rounded-lg bg-blue bg-opacity-10 border border-white border-opacity-20">
                <p class="text-sm font-bold">{{ $user->name ?? 'Pengguna' }}</p>
                <span class="text-xs font-semibold uppercase">{{ $roleName }}</span>
            </div>

        <nav class="space-y-2 text-base font-semibold">
            

            {{-- 1. MENU KHUSUS EDITOR (roleId >= 3) --}}
            @if($roleId >= 3) 
                <div class="mb-4 pt-2 text-xs font-bold uppercase text-gray-300">WorkFlow Editor</div>
                
                {{-- Semua Tugas (Review) --}}
                <a href="{{ route('dashboard.review') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition relative @if($currentRoute == 'dashboard.review') active-menu font-bold shadow-md @endif">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h3m-6 4h3"></path></svg>
                    <span>Semua Tugas</span>
                </a>
                
                {{-- Arsip Publikasi --}}
                <a href="{{ route('dashboard.archive') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition @if($currentRoute == 'dashboard.archive') active-menu font-bold shadow-md @endif"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg> <span>Arsip Publikasi</span> </a>
                
                {{-- Manajemen Staf --}}
                <a href="{{ route('dashboard.staff') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition @if($currentRoute == 'dashboard.staff') active-menu font-bold shadow-md @endif"> <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5m-3 2v-4M4 12c0-4.418 3.582-8 8-8s8 3.582 8 8-3.582 8-8 8-8-3.582-8-8zm16 0c0 4.418-3.582 8-8 8s-8-3.582-8-8 3.582-8 8-8 8 3.582 8 8z"></path></svg> <span>Manajemen Staf</span> </a>

                <div class="border-t border-white border-opacity-30 my-4"></div>
            @endif
            
            {{-- 2. MENU KHUSUS WARTAWAN (roleId == 2) --}}
            @if($roleId == 2)
                <div class="mb-4 pt-2 text-xs font-bold uppercase text-gray-300">WorkFlow Wartawan</div>
                
                {{-- Antrian Tugas Baru (Menggunakan $newTaskCount) --}}
                <a href="{{ route('dashboard.tugas_baru') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition relative @if($currentRoute == 'dashboard.tugas_baru') active-menu font-bold shadow-md @endif"> 
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h3m-6 4h3"></path></svg>
                    <span>Antrian Tugas Baru</span>
                    {{-- Badge New Task Count --}}
                    @if(isset($newTaskCount) && $newTaskCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $newTaskCount }}</span>
                    @endif
                </a>
                
                {{-- Tugas Saya (Route: dashboard.meliput, menggunakan $myTaskCount) --}}
                <a href="{{ route('dashboard.meliput') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition relative @if($currentRoute == 'dashboard.meliput') active-menu font-bold shadow-md @endif">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.832 18 7.5 18s3.332.477 4.5 1.253M12 6.253v13c1.168-.776 2.754-1.253 4.5-1.253s3.332.477 4.5 1.253v-13C19.832 6.477 18.168 6 16.5 6s-3.332.477-4.5 1.253"></path></svg>
                    <span>Tugas Saya</span>
                    {{-- Badge My Task Count --}}
                    @if(isset($myTaskCount) && $myTaskCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $myTaskCount }}</span>
                    @endif
                </a>

                {{-- Arsip Keputusan --}}
                <a href="{{ route('dashboard.arsip_keputusan') }}" 
                class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition {{ request()->routeIs('dashboard.arsip_keputusan') ? 'bg-blue-700 font-bold shadow-md' : '' }}">
                    
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>

                    <span>Arsip Keputusan</span>
                </a>
            @endif
            
            {{-- 3. MENU KHUSUS USER/UMUM (roleId == 1) --}}
            @if($roleId == 1)
                <div class="mb-4 pt-2 text-xs font-bold uppercase text-gray-300">Konten Pengguna</div>
                
                {{-- Upload Berita --}}
                <a href="{{ route('dashboard.upload') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition @if($currentRoute == 'dashboard.upload') active-menu font-bold shadow-md @endif"> 
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg> 
                    <span>Upload Berita</span> </a>
                
                {{-- Daftar Berita (Menggunakan $myDraftCount) --}}
                 <a href="{{ route('dashboard.user_news') }}" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition @if($currentRoute == 'dashboard.daftar') active-menu font-bold shadow-md @endif">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h3m-6 4h3"></path></svg> 
                    <span>Daftar Berita</span>
                    
                    {{-- Badge My Draft Count --}}
                    @if(isset($myDraftCount) && $myDraftCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $myDraftCount }}</span>
                    @endif
                </a>
                
                {{-- Draft Berita (Tidak ada badge, karena sudah dicakup oleh Daftar Berita) --}}
                <a href="{{ route('dashboard.draft') }}"
                class="flex items-center space-x-3 p-3 rounded-md transition 
                {{ request()->routeIs('dashboard.draft') ? 'bg-blue-600 shadow-md font-bold' : 'hover:bg-blue-600' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.586a2 2 0 012.828 0L19 7.172V10h-2V7.172l-5.586 5.586a2 2 0 01-2.828 0l-4-4a2 2 0 010-2.828z"></path>
                    </svg> 
                    <span>Draft Berita</span> 
                </a>
                
                {{-- Arsip Keputusan (Menggunakan route yang sama dengan Wartawan) --}}
               <a href="/dashboard/arsip" class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition @if($currentRoute == 'dashboard.arsip_keputusan') active-menu font-bold shadow-md @endif">

                <div class="border-t border-white border-opacity-30 my-4"></div>
            @endif
            
            {{-- PENGATURAN AKUN (Untuk Semua Role) --}}
            <a href="{{ route('dashboard.pengaturan') }}" 
            class="flex items-center space-x-3 p-3 rounded-md hover:bg-blue-600 transition
                        @if($currentRoute == 'dashboard.pengaturan') active-menu font-bold shadow-md @endif">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Pengaturan Akun</span>
            </a>
        </nav>
            
            {{-- Sign Out di Bawah --}}
            <div class="absolute bottom-8 left-0 w-full px-6">
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center py-2 rounded-md border border-white border-opacity-30 hover:bg-red-500 transition">
                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                     Sign out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;"> @csrf </form>
                </div>
            </aside>

        {{-- Konten Utama Dashboard --}}
        <main class="flex-grow bg-white p-8 overflow-y-auto **ml-64**">
            @yield('dashboard_content')
        </main>
        
    </div>
</body>
</html>