{{-- resources/views/components/berita_card.blade.php --}}

@props(['title', 'category', 'time', 'imageUrl', 'slug'])

<a href="{{ route('berita.show', ['slug' => $slug]) }}" class="
    flex items-start               {{-- Wajib untuk split layout --}}
    bg-white               
    rounded-lg 
    p-4                    
    mb-3                   
    shadow-lg              
    hover:shadow-2xl       
    transition duration-300 
    border border-gray-100 
">
    
    {{-- Gambar di Kiri (Thumbnail) --}}
    <img 
        src="{{ asset($imageUrl) }}" 
        alt="Thumbnail Berita" 
        class="w-24 h-20 object-cover rounded-md flex-shrink-0 mr-4"
    >
    
    {{-- Teks Konten di Kanan --}}
    <div>
        <h3 class="text-md font-extrabold leading-snug line-clamp-2 text-gray-900 hover:text-blue-600">
            {{ $title }}
        </h3>
        
        {{-- Kategori dan Waktu --}}
        <p class="text-xs mt-1">
            <span class="font-extrabold text-blue-600">
                {{ $category ?? 'News' }}
            </span>
            <span class="text-gray-500"> • {{ $time }}</span>
        </p>
    </div>
</a>