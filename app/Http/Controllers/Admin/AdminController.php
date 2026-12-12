<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Book;


class AdminController extends Controller
{
    public function dashboard(){
        $user_id = Auth::id();

        $totalBuku = Book::count();
        $totalPengguna = User::where('role', 'user')->count();
        $pending = Peminjaman::where('status', 'pending')->count();
        $bukuDipinjam = Peminjaman::where('status', 'confirmed')->count();

        $peminjaman = Peminjaman::latest()->get();

        return view('admin.dashboard', compact('totalBuku', 'totalPengguna', 'pending', 'bukuDipinjam', 'peminjaman'));
    }

    public function kelolaBuku(){
        return view('admin.kelola_buku');
    }

    public function kelolaPeminjaman(){
        return view('admin.kelola_peminjaman');
    }

    public function kelolaPengguna(){
        return view('admin.kelola_pengguna');
    }

    public function profil(){
        return view('admin.profil');
    }
}
