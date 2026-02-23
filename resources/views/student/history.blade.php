<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl font-bold text-[#2F4F4F] mb-8 pb-2 border-b-2 border-[#8FBC8F]/50">
                Riwayat Peminjaman
            </h2>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-[#8FBC8F]/30">
                <div class="p-6 bg-[#FAF9F6]">
                    @if($borrowings->isEmpty())
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4 opacity-20">📜</div>
                            <p class="text-gray-500 font-serif italic">Belum ada riwayat peminjaman.</p>
                            <a href="{{ route('dashboard') }}" class="inline-block mt-4 text-[#556B2F] hover:text-[#2F4F4F] underline font-serif">
                                Mulai Minjam
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#8FBC8F]/30">
                                <thead class="bg-[#8FBC8F]/10">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-[#2F4F4F] uppercase tracking-wider font-serif">Barang</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-[#2F4F4F] uppercase tracking-wider font-serif">Tanggal Pinjam</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-[#2F4F4F] uppercase tracking-wider font-serif">Tenggat Kembali</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-[#2F4F4F] uppercase tracking-wider font-serif">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-[#2F4F4F] uppercase tracking-wider font-serif">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-[#E0E0E0]">
                                    @foreach($borrowings as $borrowing)
                                        <tr class="hover:bg-[#FAF9F6] transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($borrowing->item->gambar)
                                                        <img class="h-10 w-10 rounded-full object-cover mr-3 border border-[#8FBC8F]/30" src="{{ asset('storage/' . $borrowing->item->gambar) }}" alt="">
                                                    @else
                                                        <div class="h-10 w-10 rounded-full bg-[#8FBC8F]/20 flex items-center justify-center mr-3 text-[#556B2F]">📦</div>
                                                    @endif
                                                    <div class="text-sm font-bold text-[#2F4F4F] font-serif">{{ $borrowing->item->nama_barang }}</div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-serif">
                                                {{ \Carbon\Carbon::parse($borrowing->tgl_pinjam)->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-serif">
                                                {{ \Carbon\Carbon::parse($borrowing->tgl_kembali)->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $borrowing->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $borrowing->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $borrowing->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $borrowing->status === 'returned' ? 'bg-gray-100 text-gray-800' : '' }}
                                                    {{ $borrowing->status === 'returning' ? 'bg-blue-100 text-blue-800' : '' }}">
                                                    {{ ucfirst($borrowing->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                @if($borrowing->status === 'approved')
                                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-blue-600 hover:text-blue-900 font-serif underline hover:no-underline transition-all">
                                                            Kembalikan
                                                        </button>
                                                    </form>
                                                @elseif($borrowing->status === 'returning')
                                                    <span class="text-gray-400 italic text-xs">Menunggu Konfirmasi</span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
