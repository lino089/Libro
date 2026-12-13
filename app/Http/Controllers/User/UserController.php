<?php

namespace App\Http\Controllers\User;

use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class UserController extends Controller
{
    public function daftarBuku()
    {
        return view('user.daftar_buku');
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
