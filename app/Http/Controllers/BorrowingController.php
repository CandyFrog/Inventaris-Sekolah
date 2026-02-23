<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_kembali' => 'required|date|after:today',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($item->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        Borrowing::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'jumlah' => $request->jumlah,
            'tgl_pinjam' => now(),
            'tgl_kembali' => $request->tgl_kembali,
            'status' => 'pending',
        ]);

        // Optional: Decrement stock immediately or wait for approval
        // $item->decrement('stok', $request->jumlah);

        return back()->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    public function index()
    {
        // For Admin: List all borrowings, latest first
        $borrowings = Borrowing::with(['user', 'item'])->latest()->get();
        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,returned',
        ]);

        $status = $request->status;
        $item = $borrowing->item;

        // Logic for stock management
        if ($status === 'approved' && $borrowing->status === 'pending') {
            if ($item->stok < $borrowing->jumlah) {
                return back()->with('error', 'Stok tidak mencukupi untuk menyetujui peminjaman ini!');
            }
            $item->decrement('stok', $borrowing->jumlah);
        } elseif ($status === 'returned' && ($borrowing->status === 'approved' || $borrowing->status === 'pending')) {
            // If it was approved, we need to return the stock. 
            // If it was pending (and somehow marked returned directly?), ideally we shouldn't decrement, but usually return implies it was borrowed.
            // Let's assume 'returned' allows returning the item to stock.
            if ($borrowing->status === 'approved') {
                $item->increment('stok', $borrowing->jumlah);
            }
            // If it was pending, no stock was taken, so no need to increment.
        }

        $borrowing->update(['status' => $status]);

        return back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }
}
