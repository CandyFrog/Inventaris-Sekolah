<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2
                    class="font-serif text-3xl font-bold text-[#2F4F4F] tracking-wide border-b-2 border-[#8FBC8F]/50 pb-2">
                    Daftar Peminjaman
                </h2>
            </div>

            <div class="vintage-card bg-[#FAF9F6] p-1 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-[#2F4F4F] text-[#FAF9F6]">
                            <tr>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Peminjam</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Barang</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Jumlah</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider">Status</th>
                                <th class="px-6 py-4 font-serif italic font-normal tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#8FBC8F]/20">
                            @foreach ($borrowings as $borrowing)
                                <tr class="hover:bg-[#F4E4BC]/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-[#2F4F4F]">{{ $borrowing->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $borrowing->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-serif text-[#2F4F4F]">
                                        {{ $borrowing->item->nama_barang }}
                                    </td>
                                    <td class="px-6 py-4 font-serif text-[#2F4F4F]">{{ $borrowing->jumlah }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="text-[#2F4F4F]"><span class="font-bold">Pinjam:</span>
                                            {{ $borrowing->tgl_pinjam }}</div>
                                        <div class="text-[#2F4F4F]"><span class="font-bold">Kembali:</span>
                                            {{ $borrowing->tgl_kembali }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($borrowing->status == 'pending')
                                            <span
                                                class="px-3 py-1 bg-yellow-100 text-yellow-800 border border-yellow-200 rounded-full text-xs font-bold uppercase tracking-wide">Menunggu</span>
                                        @elseif($borrowing->status == 'approved')
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-800 border border-green-200 rounded-full text-xs font-bold uppercase tracking-wide">Disetujui</span>
                                        @elseif($borrowing->status == 'rejected')
                                            <span
                                                class="px-3 py-1 bg-red-100 text-red-800 border border-red-200 rounded-full text-xs font-bold uppercase tracking-wide">Ditolak</span>
                                        @elseif($borrowing->status == 'returning')
                                            <span
                                                class="px-3 py-1 bg-blue-100 text-blue-800 border border-blue-200 rounded-full text-xs font-bold uppercase tracking-wide">Pengajuan
                                                Kembali</span>
                                        @elseif($borrowing->status == 'returned')
                                            <span
                                                class="px-3 py-1 bg-gray-100 text-gray-800 border border-gray-200 rounded-full text-xs font-bold uppercase tracking-wide">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center gap-2">
                                            @if($borrowing->status == 'pending')
                                                <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit"
                                                        class="w-8 h-8 flex items-center justify-center bg-white text-green-600 border border-green-600 rounded hover:bg-green-50 transition-colors shadow-sm font-bold text-lg"
                                                        title="Setujui">
                                                        ✓
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit"
                                                        class="w-8 h-8 flex items-center justify-center bg-white text-red-600 border border-red-600 rounded hover:bg-red-50 transition-colors shadow-sm font-bold text-lg"
                                                        title="Tolak">
                                                        ✕
                                                    </button>
                                                </form>
                                            @elseif($borrowing->status == 'approved')
                                                <span class="text-xs text-gray-500 italic mt-2">Dipinjam</span>
                                                <!-- Admin can force return if needed, but mainly waits for user -->
                                                <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="returned">
                                                    <button type="submit"
                                                        class="ml-2 px-2 py-1 bg-white text-red-600 border border-red-600 text-[10px] rounded hover:bg-red-50 transition-colors uppercase tracking-wider font-bold"
                                                        title="Paksa Kembali">
                                                        Return
                                                    </button>
                                                </form>
                                            @elseif($borrowing->status == 'returning')
                                                <form action="{{ route('admin.borrowings.update', $borrowing) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                            @elseif($borrowing->status == 'returning')
                                                    <form action="{{ route('admin.borrowings.update', $borrowing) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="returned">
                                                        <button type="submit"
                                                            class="px-3 py-1 bg-white text-blue-600 border border-blue-600 text-xs rounded hover:bg-blue-50 transition-colors uppercase font-bold tracking-wider shadow-sm">
                                                            Konfirmasi Kembali
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400 text-xs italic">Selesai</span>
                                                @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($borrowings->isEmpty())
                    <div class="p-12 text-center">
                        <div class="text-[#8FBC8F] text-5xl mb-4">✎</div>
                        <p class="font-serif text-[#556B2F] italic text-lg">Belum ada permintaan peminjaman.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>