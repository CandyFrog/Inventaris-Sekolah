<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-bold text-[#2F4F4F] mb-8 pb-2 border-b-2 border-[#8FBC8F]/50">
                Dashboard Admin
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card: Manajemen Pusaka (Items) -->
                <a href="{{ route('admin.items.index') }}"
                    class="group block vintage-card bg-[#FAF9F6] p-6 hover:shadow-lg transition-transform hover:-translate-y-1">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-[#2F4F4F] text-[#FAF9F6] flex items-center justify-center rounded-full text-2xl group-hover:bg-[#556B2F] transition-colors">
                            ❖
                        </div>
                        <span class="text-[#8FBC8F] text-sm font-serif italic">Inventory</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold text-[#2F4F4F] group-hover:text-[#556B2F] transition-colors">
                        Manajemen Pusaka</h3>
                    <p class="mt-2 text-gray-600 font-serif text-sm">Kelola daftar barang, stok, dan kategori inventaris
                        sekolah.</p>
                </a>

                <!-- Placeholder Card: Peminjaman (Borrowings) -->
                <a href="{{ route('admin.borrowings.index') }}"
                    class="group block vintage-card bg-[#FAF9F6] p-6 hover:shadow-lg transition-transform hover:-translate-y-1">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-[#2F4F4F] text-[#FAF9F6] flex items-center justify-center rounded-full text-2xl group-hover:bg-[#556B2F] transition-colors">
                            ✎
                        </div>
                        <span class="text-[#8FBC8F] text-sm font-serif italic">Manajemen</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold text-[#2F4F4F] group-hover:text-[#556B2F] transition-colors">
                        Peminjaman</h3>
                    <p class="mt-2 text-gray-600 font-serif text-sm">Kelola persetujuan dan pengembalian barang
                        inventaris sekolah.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>