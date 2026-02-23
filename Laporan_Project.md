# Laporan Project Study Kasus: Inventaris Sekolah (Inventaris-IT)

## 1. Pendahuluan
Aplikasi ini adalah sistem manajemen inventaris sekolah berbasis web yang dibangun menggunakan Framework Laravel. Sistem ini dibuat untuk mempermudah proses pencatatan barang, peminjaman, dan pengembalian inventaris oleh siswa dan dikelola oleh admin.

### Teknologi yang Digunakan
- **Framework**: Laravel 11
- **Bahasa Pemrograman**: PHP
- **Database**: MySQL
- **Frontend**: Blade Templating (dengan Tailwind CSS/Bootstrap)

---

## 2. Fitur Utama
Aplikasi memiliki dua role pengguna: **Admin** dan **Siswa**.

### A. Fitur Admin
1.  **Dashboard**: Melihat ringkasan data (jumlah barang, peminjaman aktif, dll).
2.  **Manajemen Barang**: Menambah, mengedit, dan menghapus data barang inventaris.
3.  **Manajemen Kategori**: Mengelola kategori barang.
4.  **Manajemen Peminjaman**:
    -   Menyetujui atau menolak pengajuan peminjaman siswa.
    -   Memverifikasi pengembalian barang.
5.  **Laporan**: Melihat riwayat peminjaman.

### B. Fitur Siswa
1.  **Dashboard / Katalog Barang**: Melihat daftar barang yang tersedia untuk dipinjam.
2.  **Peminjaman Barang**: Mengajukan permohonan peminjaman barang.
3.  **Riwayat Peminjaman**: Melihat status peminjaman (Pending, Disetujui, Ditolak, Dikembalikan).
4.  **Pengembalian**: Mengajukan pengembalian barang yang sedang dipinjam.

---

## 3. Struktur Database
Berikut adalah tabel-tabel utama dalam database:

1.  **users**: Menyimpan data pengguna (Admin & Siswa).
    -   `id`, `name`, `email`, `password`, `role` ('admin'/'student').
2.  **categories**: Kategori barang.
    -   `id`, `name`.
3.  **items**: Data barang inventaris.
    -   `id`, `category_id`, `nama_barang`, `merk`, `stok`, `gambar`.
4.  **borrowings**: Data transaksi peminjaman.
    -   `id`, `user_id`, `item_id`, `jumlah`, `tgl_pinjam`, `tgl_kembali`, `status` ('pending', 'approved', 'returned', 'rejected', 'returning').

---

## 4. Alur & Dokumentasi Halaman

### a. Halaman Login & Register
Halaman pertama kali diakses pengguna untuk masuk ke dalam sistem. Siswa baru dapat mendaftar melalui halaman Register.

> **[TEMPEL SCREENSHOT HALAMAN LOGIN DI SINI]**
> *Keterangan: Halaman login menggunakan autentikasi bawaan Laravel Breeze.*

> **[TEMPEL SCREENSHOT HALAMAN REGISTER DI SINI]**

---

### b. Halaman Dashboard Admin
Admin dapat melihat ringkasan statistik inventaris.

> **[TEMPEL SCREENSHOT ADMIN DASHBOARD DI SINI]**
> *Keterangan: Menampilkan ringkasan status inventaris.*

---

### c. Halaman Manajemen Barang (Admin)
Admin dapat melihat daftar barang, menambah barang baru, serta mengedit atau menghapus barang.

> **[TEMPEL SCREENSHOT DAFTAR BARANG DI SINI]**
> *Keterangan: Tabel daftar barang dengan fitur pencarian dan filter.*

> **[TEMPEL SCREENSHOT FORM TAMBAH BARANG DI SINI]**
> *Keterangan: Form untuk input data barang termasuk upload gambar.*

---

### d. Halaman Manajemen Peminjaman (Admin)
Halaman ini sangat krusial dimana Admin memvalidasi permintaan peminjaman.
-   Jika status **Pending**, Admin bisa **Approve** (setujui) atau **Reject** (tolak).
-   Jika siswa mengembalikan barang, Admin melakukan konfirmasi akhir.

> **[TEMPEL SCREENSHOT DAFTAR PEMINJAMAN ADMIN DI SINI]**

---

### e. Halaman Utama / Katalog (Siswa)
Siswa melihat barang-barang yang tersedia. Jika stok habis, siswa tidak bisa meminjam.

> **[TEMPEL SCREENSHOT KATALOG BARANG SISWA DI SINI]**

---

### f. Form Peminjaman (Siswa)
Ketika siswa memilih barang, akan muncul form untuk menentukan jumlah dan tanggal pengembalian.

> **[TEMPEL SCREENSHOT MODAL/FORM PEMINJAMAN DI SINI]**

---

### g. Riwayat Peminjaman (Siswa)
Siswa dapat memantau status peminjaman mereka di sini.

> **[TEMPEL SCREENSHOT RIWAYAT PEMINJAMAN DI SINI]**

---

## 5. Implementasi Kode Penting

### 1. Routes (web.php)
Mengatur akses halaman berdasarkan role (Middleware).

```php
// web.php
Route::middleware(['auth'])->group(function () {
    // Redirect dashboard berdasarkan role
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('welcome');
    })->name('dashboard');

    // Route khusus Admin
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('items', App\Http\Controllers\ItemController::class);
        Route::get('/borrowings', [App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
        // ...
    });
});
```

### 2. Logic Peminjaman (BorrowingController)
Menangani logika saat siswa meminjam barang (cek stok) dan saat admin menyetujui (potong stok).

```php
// BorrowingController.php (Store)
public function store(Request $request)
{
    $item = Item::findOrFail($request->item_id);

    // Validasi Stok
    if ($item->stok < $request->jumlah) {
        return back()->with('error', 'Stok tidak mencukupi!');
    }

    Borrowing::create([
        'user_id' => Auth::id(),
        'item_id' => $item->id,
        'jumlah' => $request->jumlah,
        'tgl_pinjam' => now(),
        'tgl_kembali' => $request->tgl_kembali,
        'status' => 'pending', // Status awal pending
    ]);

    return back()->with('success', 'Permintaan peminjaman berhasil dikirim!');
}
```

### 3. Logic Update Status (BorrowingController)
Update status peminjaman oleh admin (Approved, Returned, dll) dan manajemen stok otomatis.

```php
// BorrowingController.php (Update)
public function update(Request $request, Borrowing $borrowing)
{
    $status = $request->status;
    $item = $borrowing->item;

    if ($status === 'approved' && $borrowing->status === 'pending') {
        // Kurangi stok saat disetujui
        $item->decrement('stok', $borrowing->jumlah);
    } elseif ($status === 'returned' && $borrowing->status === 'approved') {
        // Kembalikan stok saat dikembalikan
        $item->increment('stok', $borrowing->jumlah);
    }

    $borrowing->update(['status' => $status]);
    return back()->with('success', 'Status peminjaman berhasil diperbarui!');
}
```
