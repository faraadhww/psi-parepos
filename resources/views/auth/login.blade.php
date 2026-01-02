@extends('layouts.auth') {{-- PASTIKAN MENGGUNAKAN LAYOUT INI --}}

@section('content')
    <div class="login-split flex min-h-screen">
        
        {{-- BLOK KIRI: Gradasi Biru (Informasi) --}}
        <div class="hidden lg:flex w-1/2 items-center justify-center 
                    bg-gradient-to-br from-blue-700 to-blue-400 p-12 text-white relative">
            <div class="max-w-md space-y-6">
                {{-- Logo di Kiri Atas (Link ke Landing Page) --}}
                <div class="absolute top-8 left-8">
                    <a href="{{ route('landing') }}">
                        {{-- Asumsi Anda sudah memiliki gambar parepos.jpeg di public/image --}}
                        <img class="h-10 w-auto filter brightness-150" src="{{ asset('image/logoparepos.jpg') }}" alt="PARE POS Logo">
                    </a>
                </div>
                
                <h1 class="text-6xl font-extrabold mt-16">
                    Hello, <br>welcome!
                </h1>
                <p class="text-lg opacity-80">
                    Login untuk mulai mengunggah konten berita Anda.
                </p>
            </div>
        </div>

        {{-- BLOK KANAN: Formulir Login --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-sm space-y-6">
                
                <div class="space-y-2">
                    <h2 class="text-3xl font-extrabold text-blue-600">
                        Login
                    </h2>
                    <p class="text-gray-600">
                        Welcome! Please login to your account.
                    </p>
                    
                    {{-- Display Error Pesan dari Route POST --}}
                    @if($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3" role="alert">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- FORMULIR UTAMA --}}
                <form class="space-y-4" action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    {{-- Input Email/Username --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">Email/User Name</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="email" name="email" type="text" placeholder="Masukkan Email/Username Anda" required
                                   value="{{ old('email') }}"
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi Anda" required
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            {{-- Icon Mata (Placeholder) --}}
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM19 12s-3 6-7 6-7-6-7-6 3-6 7-6 7 6 7 6z" /></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                   class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                Remember Me?
                            </label>
                        </div>
                        <div class="text-sm">
                            <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                                Forgot Password?
                            </a>
                        </div>
                    </div>

                    {{-- Tombol Login --}}
                    <div>
                        <button type="submit"
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-md text-base font-medium text-white 
                                       bg-gradient-to-r from-blue-700 to-blue-500 hover:opacity-90">
                            Login
                        </button>
                    </div>
                </form>
                
                {{-- New User / Sign Up --}}
                <div class="text-center pt-4">
                    <p class="text-sm text-gray-600">
                        New User? 
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            Sign Up
                        </a>
                    </p>
                </div>
                
                {{-- Copyright --}}
                <div class="absolute bottom-8 right-8 text-xs text-gray-400 hidden lg:block">
                 © 2025 Parepos
                </div>
            </div>
        </div>
    </div>
@endsection