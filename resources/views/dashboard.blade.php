<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Welcome Banner (Vintage Card Style) -->
            <div class="vintage-card p-10 mb-10 relative overflow-hidden bg-gradient-to-r from-[#8FBC8F] to-[#556B2F] border-none text text-[#FAF9F6]">
                <div class="relative z-10">
                    <h2 class="font-serif text-4xl font-bold mb-2 tracking-wide">Meja Kerja Administrator</h2>
                    <p class="font-serif italic text-[#FAF9F6]/80 text-lg">"Mengelola arsip dan inventaris dengan ketelitian dan keindahan."</p>
                </div>
                <!-- Decor -->
                <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-12 translate-y-12 rotate-[-20deg]">
                    <svg width="300" height="300" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Stat Card 1 -->
                <div class="vintage-card p-6 flex items-center justify-between group hover:border-[#556B2F]">
                    <div>
                        <p class="font-serif text-[#556B2F] italic mb-1">Total Koleksi</p>
                        <h3 class="font-serif text-5xl font-bold text-[#2F4F4F]">120</h3>
                    </div>
                    <div class="w-16 h-16 bg-[#F4E4BC]/40 rounded-full flex items-center justify-center text-[#556B2F] text-3xl group-hover:scale-110 transition-transform">
                        📦
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="vintage-card p-6 flex items-center justify-between group hover:border-[#556B2F]">
                    <div>
                        <p class="font-serif text-[#556B2F] italic mb-1">Sedang Dipinjam</p>
                        <h3 class="font-serif text-5xl font-bold text-[#2F4F4F]">5</h3>
                    </div>
                    <div class="w-16 h-16 bg-[#F4E4BC]/40 rounded-full flex items-center justify-center text-[#556B2F] text-3xl group-hover:scale-110 transition-transform">
                        ⏳
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="vintage-card p-6 flex items-center justify-between group hover:border-[#556B2F]">
                    <div>
                        <p class="font-serif text-[#556B2F] italic mb-1">Kategori Barang</p>
                        <h3 class="font-serif text-5xl font-bold text-[#2F4F4F]">8</h3>
                    </div>
                    <div class="w-16 h-16 bg-[#F4E4BC]/40 rounded-full flex items-center justify-center text-[#556B2F] text-3xl group-hover:scale-110 transition-transform">
                        🏷️
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Recent Activities -->
                <div class="vintage-card p-8 bg-[#FAF9F6]">
                    <div class="flex justify-between items-center mb-6 border-b border-[#8FBC8F]/30 pb-4">
                        <h3 class="font-serif text-xl font-bold text-[#2F4F4F]">Catatan Aktivitas</h3>
                        <button class="text-[#556B2F] font-serif italic hover:underline">Lihat Semua</button>
                    </div>
                    <div class="space-y-6">
                        <!-- Item -->
                        <div class="flex items-start gap-4 p-2 hover:bg-[#F4E4BC]/20 rounded-lg transition">
                            <div class="mt-1 w-2 h-2 rounded-full bg-[#8FBC8F]"></div>
                            <div>
                                <p class="font-serif font-bold text-[#2F4F4F] text-lg">Andi meminjam Proyektor</p>
                                <p class="font-serif text-sm text-gray-500 italic">2 menit yang lalu</p>
                            </div>
                        </div>
                        <!-- Item -->
                        <div class="flex items-start gap-4 p-2 hover:bg-[#F4E4BC]/20 rounded-lg transition">
                            <div class="mt-1 w-2 h-2 rounded-full bg-[#556B2F]"></div>
                            <div>
                                <p class="font-serif font-bold text-[#2F4F4F] text-lg">Siti mengembalikan Laptop</p>
                                <p class="font-serif text-sm text-gray-500 italic">1 jam yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shortcuts -->
                <div class="vintage-card p-8 bg-[#FAF9F6]">
                    <h3 class="font-serif text-xl font-bold text-[#2F4F4F] mb-6 border-b border-[#8FBC8F]/30 pb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 gap-6">
                        <a href="{{ route('admin.items.index') }}" class="p-6 bg-[#F4E4BC]/20 rounded-xl border border-[#8FBC8F]/30 hover:bg-[#8FBC8F] hover:text-white transition group text-center flex flex-col items-center justify-center gap-3">
                            <div class="text-4xl group-hover:-translate-y-1 transition-transform">📦</div>
                            <span class="font-serif font-bold tracking-wide">Kelola Barang</span>
                        </a>
                        <a href="#" class="p-6 bg-[#F4E4BC]/20 rounded-xl border border-[#8FBC8F]/30 hover:bg-[#8FBC8F] hover:text-white transition group text-center flex flex-col items-center justify-center gap-3">
                            <div class="text-4xl group-hover:-translate-y-1 transition-transform">📝</div>
                            <span class="font-serif font-bold tracking-wide">Persetujuan</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
