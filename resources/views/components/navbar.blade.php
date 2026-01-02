<nav class="bg-white shadow-lg border-t-4 border-blue-600 sticky top-0 z-50">
    {{-- BLOK 1: TOP BAR (Logo, Search, CTA) --}}
    <div class="container mx-auto px-4 py-3 flex items-center justify-between bg-white z-20"> 
        
        <div class="flex items-center">
            <a href="{{ route('landing') }}" class="font-bold text-xl text-blue-600 flex items-center">
                 <span style="font-family: 'Times New Roman', Times, serif;" class="text-xl font-extrabold text-blue-800">PAREPOS</span>
                 <span class="text-xs font-normal text-red-500 ml-0.5">.co.id</span>
            </a>
        </div>

        <form action="{{ route('landing') }}" method="GET" class="hidden md:flex grow max-w-lg mx-8 p-0.5 
            rounded-full shadow-lg bg-linear-to-r from-blue-300 to-blue-200 overflow-hidden"> 
            
            <input type="text" name="q" placeholder="Cari Berita" class="
                px-4 py-1.5 w-full text-sm focus:outline-none bg-white placeholder-blue-400 text-gray-800 grow">
            
            <button type="submit" class="bg-blue-600 text-white font-semibold px-4 py-1.5
                hover:bg-blue-700 transition duration-150 shrink-0">
                Cari
            </button>
        </form>
        
        <a href="{{ route('login') }}" class="bg-linear-to-r from-blue-700 to-blue-400 text-white text-sm font-extrabold px-4 py-2 
            rounded-full shadow-xl hover:opacity-90 transition duration-150 hidden sm:block">
            UNGGAH BERITA ANDA
        </a>
    </div>

    {{-- BLOK 2: MENU KATEGORI DENGAN GRADIENT BIRU MUDA KE PUTIH (Rata Tengah) --}}
    <div class="
        bg-gradient-to-r from-blue-500 to-blue-300 
        shadow-lg
    ">
        <div class="container mx-auto px-4">
            <ul class="
                flex 
                justify-center      
                space-x-6 text-sm font-semibold 
                text-white          {{-- <--- INI WAJIB ADA --}}
                overflow-x-auto 
                whitespace-nowrap 
                py-3                 
            ">
                {{-- Kategori Aktif --}}
                <li class="py-1 px-1 border-b-2 border-white font-extrabold"><a href="#">BERANDA</a></li>
                
                {{-- Item Menu lainnya --}}
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">POPULER</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">NASIONAL</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">HUKUM & KRIMINAL</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">POLITIK</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">EKONOMI</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">OLAHRAGA</a></li>
                <li class="py-1 px-1 hover:text-gray-100"><a href="#">TEKNOLOGI</a></li>
                
                <li class="py-1 px-1 flex items-center hover:text-gray-100">
                    <a href="#">LAINNYA</a>
                    <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </li>
            </ul>
        </div>
    </div>
</nav>