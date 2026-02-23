<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="vintage-card bg-[#FAF9F6] p-8 border-t-4 border-[#8FBC8F]">
                <div class="text-center mb-8 border-b border-[#8FBC8F]/30 pb-4">
                    <h2 class="font-serif text-3xl font-bold text-[#2F4F4F] tracking-wider mb-2">Tambah Pusaka Baru</h2>
                    <p class="font-serif italic text-[#556B2F]">"Menambahkan koleksi baru ke dalam arsip sekolah."</p>
                </div>

                <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- Nama Barang -->
                    <div>
                        <label class="block font-serif font-bold text-[#2F4F4F] mb-2 tracking-wide">Nama Barang</label>
                        <input type="text" name="nama_barang" class="input-vintage bg-[#FAF9F6] focus:bg-white" placeholder="Contoh: Mikroskop Binokuler" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kategori -->
                        <div>
                            <label class="block font-serif font-bold text-[#2F4F4F] mb-2 tracking-wide">Kategori</label>
                            <select name="category_id" class="input-vintage bg-[#FAF9F6] focus:bg-white cursor-pointer">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Merk -->
                        <div>
                            <label class="block font-serif font-bold text-[#2F4F4F] mb-2 tracking-wide">Merk / Brand</label>
                            <input type="text" name="merk" class="input-vintage bg-[#FAF9F6] focus:bg-white" placeholder="Contoh: Olympus" required>
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block font-serif font-bold text-[#2F4F4F] mb-2 tracking-wide">Jumlah Stok</label>
                        <input type="number" name="stok" class="input-vintage bg-[#FAF9F6] focus:bg-white md:w-1/2" placeholder="0" required>
                    </div>

                    <!-- Gambar -->
                    <div class="bg-[#F4E4BC]/20 p-6 rounded-xl border border-dashed border-[#8FBC8F]">
                        <label class="block font-serif font-bold text-[#2F4F4F] mb-2 tracking-wide">Foto Barang</label>
                        <input type="file" name="gambar" class="block w-full text-sm text-slate-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-[#8FBC8F] file:text-white
                            hover:file:bg-[#556B2F]
                            transition-all cursor-pointer font-serif italic
                        "/>
                        <p class="mt-2 text-xs text-[#556B2F] italic">* Format: JPG, PNG, JPEG. Maks 2MB.</p>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-[#8FBC8F]/30 gap-4">
                        <a href="{{ route('admin.items.index') }}" class="px-6 py-3 font-serif text-[#556B2F] hover:text-[#2F4F4F] hover:underline transition">
                            Batal
                        </a>
                        <button type="submit" class="btn-sage">
                            Simpan ke Arsip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
