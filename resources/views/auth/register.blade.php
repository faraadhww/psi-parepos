@extends('layouts.auth') {{-- Menggunakan layout tanpa navbar --}}

@section('content')
    <div class="login-split flex min-h-screen">
        
        {{-- BLOK KIRI: Gradasi Biru (Informasi) --}}
        <div class="hidden lg:flex w-1/2 items-center justify-center 
                    bg-gradient-to-br from-blue-700 to-blue-400 p-12 text-white relative">
            <div class="max-w-md space-y-6">
                {{-- Logo di Kiri Atas (Link ke Landing Page) --}}
                <div class="absolute top-8 left-8">
                    <a href="{{ route('landing') }}">
                        <img class="h-10 w-auto filter brightness-150" src="{{ asset('image/parepos.jpeg') }}" alt="PARE POS Logo">
                    </a>
                </div>
                
                <h1 class="text-6xl font-extrabold mt-16">
                    Hello, <br>welcome!
                </h1>
                <p class="text-lg opacity-80">
                    Daftar sekarang untuk mulai mengunggah konten berita Anda.
                </p>
            </div>
        </div>

        {{-- BLOK KANAN: Formulir Sign Up --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-sm space-y-6">
                
                <div class="space-y-2">
                    <h2 class="text-3xl font-extrabold text-blue-600">
                        Signup
                    </h2>
                    <p class="text-gray-600">
                        Join us! Create your new account.
                    </p>
                    
                    {{-- Display Global Error Message --}}
                    @if($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3" role="alert">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- FORMULIR UTAMA --}}
                <form class="space-y-4" action="#" method="POST">
                    @csrf
                    
                    {{-- Input Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700">Name</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="name" name="name" type="text" placeholder="Masukkan nama Anda" required
                                   value="{{ old('name') }}"
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>
                    
                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="email" name="email" type="email" placeholder="Masukkan email Anda" required
                                   value="{{ old('email') }}"
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                    </div>

                    {{-- Input Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Confirm Password</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi" required
                                   class="block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            {{-- Icon Mata (Placeholder) --}}
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM19 12s-3 6-7 6-7-6-7-6 3-6 7-6 7 6 7 6z" /></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Signup --}}
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-md text-base font-medium text-white 
                                       bg-gradient-to-r from-blue-600 to-blue-400 hover:opacity-90">
                            Sign Up
                        </button>
                    </div>

                    <div class="relative flex items-center mt-4">
                        <div class="flex-grow border-t border-gray-300"></div>
                        <span class="flex-shrink mx-4 text-sm text-gray-500">
                            Atau Daftar dengan
                        </span>
                        <div class="flex-grow border-t border-gray-300"></div>
                    </div>
                    
                    {{-- Daftar dengan Google --}}
                    <div>
                        <button type="button"
                                class="w-full flex justify-center items-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" class="h-5 w-5 mr-2" alt="Google Logo">
                            Daftar dengan Google
                        </button>
                    </div>

                    {{-- Have an account? Login --}}
                    <div class="text-center pt-4">
                        <p class="text-sm text-gray-600">
                            Have an account? 
                            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                                Login
                            </a>
                        </p>
                    </div>
                    
                    {{-- Copyright --}}
                <div class="absolute bottom-8 right-8 text-xs text-gray-400 hidden lg:block">
                 © 2025 Parepos
                </div>

                </form>
            </div>
        </div>
    </div>
@endsection