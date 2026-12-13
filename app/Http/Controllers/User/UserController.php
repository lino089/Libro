<?php

namespace App\Http\Controllers\User;

use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Book;

class UserController extends Controller
{
    public function daftarBuku()
    {
        $books = Book::latest()->get();

        return view('user.daftar_buku', compact('books'));
    }

    public function dashboard()
    {
        $userId = Auth::id();

        $totalBukuDipinjam = Peminjaman::where('user_id', $userId)->where('status', 'confirmed')->count();
        $pending = Peminjaman::where('user_id', $userId)->where('status', 'pending')->count();
        $bukuDipinjam = Peminjaman::where('user_id', $userId)->where('status', 'pending')->latest()->get();

        return view('user.dashboard', compact('totalBukuDipinjam', 'pending', 'bukuDipinjam'));
    }

    public function peminjaman()
    {
        $userId = Auth::id();
        $peminjaman = Peminjaman::where('user_id', $userId)->latest()->get();

        return view('user.peminjaman', compact('peminjaman'));
    }

    public function pinjamBuku(Book $book){
        if($book->stok < 1){
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $sudahPinjam = Peminjaman::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if($sudahPinjam){
            return back()->with('error', 'Anda sudah mengajukan atau sedang meminjam buku ini');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'tgl_pinjam' => now()->toDateString(),
            'tgl_kembali' => now()->addDays(7)->toDateString(),
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim, menunggu konfirmasi admin.');
    }

    public function batalkanPeminjaman(Peminjaman $peminjaman)
    {
        if($peminjaman->user_id !== Auth::id()){
            abort(403, 'Akses ditolak.');
        }

        if($peminjaman->status !== 'pending'){
            return back()->with('error', 'peminjaman yang sudah diproses tidak dapat dibatalkan.');
        }

        $peminjaman->delete();

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function profil()
    {
        return view('user.profil');
    }
}
