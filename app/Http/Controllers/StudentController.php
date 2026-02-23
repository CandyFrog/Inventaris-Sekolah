<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Item;

class StudentController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->latest()->get();
        return view('student.dashboard', compact('items'));
    }

    public function history()
    {
        $borrowings = auth()->user()->borrowings()->with('item')->latest()->get();
        return view('student.history', compact('borrowings'));
    }

    public function returnItem(\App\Models\Borrowing $borrowing)
    {
        // Ensure the borrowing belongs to the logged-in user and is currently approved
        if ($borrowing->user_id !== auth()->id() || $borrowing->status !== 'approved') {
            return back()->with('error', 'Tindakan tidak valid.');
        }

        $borrowing->update(['status' => 'returning']);

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Menunggu konfirmasi admin.');
    }
}
