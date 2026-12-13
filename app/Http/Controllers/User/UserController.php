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
        return view('user.peminjaman');
    }

    public function profil()
    {
        return view('user.profil');
    }
}
