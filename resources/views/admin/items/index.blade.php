<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="font-serif text-3xl font-bold text-[#2F4F4F] tracking-wide border-b-2 border-[#8FBC8F]/50 pb-2">
                    Katalog Inventaris
                </h2>
                <a href="{{ route('admin.items.create') }}" class="btn-sage flex items-center gap-2 group">
                    <span class="text-xl group-hover:rotate-90 transition-transform duration-300">❖</span>
                    <span>Tambah Pusaka</span>
                </a>
            </div>

            <div class="vintage-card bg-[#FAF9F6] p-1 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-[#8FBC8F] text-[#FAF9F6]">
                            <tr>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Visual</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Nama Barang</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Kategori</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Stok</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#8FBC8F]/20">
                            @foreach ($items as $item)
                            <tr class="hover:bg-[#F4E4BC]/30 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="w-16 h-16 bg-[#FAF9F6] border border-[#8FBC8F]/30 p-1 shadow-sm rotate-1 group-hover:rotate-0 transition-transform">
                                        @if ($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover sepia-[0.5] group-hover:sepia-0 transition-all">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-[#8FBC8F]">⚜</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-serif font-bold text-[#2F4F4F] text-lg">{{ $item->nama_barang }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 border border-[#8FBC8F] text-[#556B2F] text-xs font-serif uppercase tracking-widest bg-[#FAF9F6]">
                                        {{ $item->category->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-serif text-[#2F4F4F]">{{ $item->stok }}</td>
                                <td class="px-6 py-4 text-center space-x-4">
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-[#556B2F] hover:text-[#2F4F4F] font-serif italic underline decoration-[#8FBC8F]">Ubah</a>
                                    <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700/70 hover:text-red-700 font-serif italic hover:underline" onclick="return confirm('Apakah Anda yakin ingin menghapus arsip ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($items->isEmpty())
                <div class="p-12 text-center">
                    <div class="text-[#8FBC8F] text-5xl mb-4">🕮</div>
                    <p class="font-serif text-[#556B2F] italic text-lg">Belum ada koleksi yang tercatat.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
