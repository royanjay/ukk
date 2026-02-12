<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
  public function store(Book $book)
{
    // 🔴 Cek apakah user masih punya buku dengan judul yang sama dan belum selesai
    $sudahPinjamJudulSama = Peminjaman::where('user_id', auth()->id())
        ->whereNull('tanggal_kembali')
        ->whereHas('book', function ($query) use ($book) {
            $query->where('judul', $book->judul);
        })
        ->exists();

    if ($sudahPinjamJudulSama) {
        return back()->with('error', 'Anda sudah meminjam buku dengan judul yang sama dan belum dikembalikan.');
    }

    // 🔴 Cek stok
    if ($book->stok < 1) {
        return back()->with('error', 'Stok buku habis.');
    }

    // ✅ Simpan peminjaman
    Peminjaman::create([
        'user_id' => auth()->id(),
        'book_id' => $book->id,
        'tanggal_pinjam' => now(),
        'status' => 'dipinjam',
    ]);

    // Kurangi stok
    $book->decrement('stok');

    return back()->with('success', 'Buku berhasil dipinjam.');
}

    public function indexPengembalian()
    {
        $peminjamans = Peminjaman::where('user_id', auth()->id())
            ->whereNull('tanggal_kembali')
            ->with('book')
            ->get();

        return view('pengembalian.index', compact('peminjamans'));
    }

public function kembali(Peminjaman $peminjaman)
{
    $user = auth()->user();

    // User hanya boleh ajukan miliknya sendiri
    if ($peminjaman->user_id !== $user->id) {
        abort(403);
    }

    // Cegah double request
    if ($peminjaman->status !== 'dipinjam') {
        return back()->with('error', 'Pengembalian sudah diajukan atau sudah selesai');
    }

    $peminjaman->update([
        'status' => 'menunggu'
    ]);

    return back()->with('success', 'Permintaan pengembalian berhasil dikirim');
}

public function approve(Peminjaman $peminjaman)
{
    // Hanya admin
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    if ($peminjaman->status !== 'menunggu') {
        return back()->with('error', 'Tidak bisa diproses');
    }

    $peminjaman->update([
        'status' => 'dikembalikan',
        'tanggal_kembali' => now(),
    ]);

    // Tambah stok buku
    $peminjaman->book->increment('stok');

    return back()->with('success', 'Pengembalian berhasil disetujui');
}

public function kembalikan($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    if ($peminjaman->status !== 'dipinjam') {
        return back()->with('error', 'Buku tidak bisa dikembalikan.');
    }

    // Ubah status
    $peminjaman->status = 'dikembalikan';
    $peminjaman->tanggal_kembali = now();
    $peminjaman->save();

    // Tambah stok buku kembali
    $peminjaman->book->increment('stok');

    return back()->with('success', 'Buku berhasil dikembalikan.');
}




}
