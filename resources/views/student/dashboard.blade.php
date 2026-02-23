<x-app-layout>
    <!-- Hero Section -->
    <div class="relative pt-20 pb-24 overflow-hidden text-center">
        <!-- Vintage Decor -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-full opacity-10 pointer-events-none bg-gradient-to-b from-[#8FBC8F] to-transparent rounded-full blur-3xl"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4">
            <h2 class="font-serif text-[#556B2F] text-lg tracking-[0.2em] uppercase mb-4 animate-fade-in-up">Selamat Datang di</h2>
            <h1 class="font-serif text-5xl md:text-7xl font-bold text-[#2F4F4F] mb-6 leading-tight animate-fade-in-up delay-100">
                Arsip Peminjaman
            </h1>
            <p class="font-serif text-xl italic text-gray-600 mb-10 max-w-2xl mx-auto animate-fade-in-up delay-200">
                "Sebuah koleksi peralatan untuk menunjang kreativitas dan pembelajaran."
            </p>

            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto relative group animate-fade-in-up delay-300">
                <input type="text" class="input-vintage pl-12 rounded-full shadow-lg" placeholder="Cari peralatan yang Anda butuhkan...">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-[#8FBC8F]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Catalog Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-32">
        
        <!-- Divider -->
        <div class="flex items-center justify-center mb-16">
            <div class="h-px bg-[#8FBC8F] w-24 opacity-50"></div>
            <span class="mx-4 text-[#556B2F] text-2xl">❧</span>
            <div class="h-px bg-[#8FBC8F] w-24 opacity-50"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach ($items as $item)
            <div class="vintage-card group">
                <!-- Image Frame -->
                <div class="relative h-64 bg-[#FAF9F6] border-b border-[#8FBC8F]/20 overflow-hidden">
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover sepia-[0.3] group-hover:sepia-0 transition-all duration-700 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-[#F4E4BC]/30 text-[#8FBC8F] text-6xl opacity-50 font-serif">
                            <span>⚜</span>
                        </div>
                    @endif
                    
                    <!-- Category Badge as Stamp -->
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 border border-[#8FBC8F] text-xs font-serif font-bold tracking-widest text-[#556B2F] shadow-sm rotate-3">
                        {{ $item->category->nama_kategori ?? 'UMUM' }}
                    </div>
                </div>
                
                <div class="p-8">
                    <h3 class="font-serif text-2xl font-bold text-[#2F4F4F] mb-1 group-hover:text-[#556B2F] transition-colors">{{ $item->nama_barang }}</h3>
                    <div class="w-12 h-0.5 bg-[#8FBC8F]/50 mb-4"></div>
                    
                    <div class="flex justify-between items-center text-sm text-gray-600 font-serif italic mb-6">
                        <span>Merk: {{ $item->merk }}</span>
                        <span class="{{ $item->stok > 0 ? 'text-green-700' : 'text-red-700' }}">
                            {{ $item->stok > 0 ? 'Tersedia: ' . $item->stok : 'Tidak Tersedia' }}
                        </span>
                    </div>

                    @auth
                        <form action="{{ route('borrowings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="hidden" name="jumlah" value="1">
                            
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-[#8FBC8F] uppercase tracking-widest mb-1">Tanggal Pengembalian</label>
                                <input type="date" name="tgl_kembali" class="input-vintage text-sm py-2 @error('tgl_kembali') border-red-500 @enderror" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                @error('tgl_kembali')
                                    <p class="text-red-500 text-xs italic mt-1 font-serif">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" 
                                class="w-full btn-sage disabled:opacity-50 disabled:cursor-not-allowed"
                                {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                {{ $item->stok > 0 ? 'Ajukan Peminjaman' : 'Stok Kosong' }}
                            </button>
                        </form>
                    @else
                        <div class="text-center p-4 border border-dashed border-[#8FBC8F] rounded-lg bg-[#FAF9F6]">
                            <p class="font-serif text-sm text-[#556B2F] italic mb-3">Login untuk meminjam pusaka ini.</p>
                            <a href="{{ route('login') }}" class="inline-block text-xs font-bold uppercase tracking-widest text-[#2F4F4F] border-b border-[#2F4F4F] hover:text-[#556B2F] hover:border-[#556B2F] transition">
                                Masuk Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
