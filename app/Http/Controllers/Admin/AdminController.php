<?php

namespace App\Http\Controllers\Admin;

use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;


class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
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
