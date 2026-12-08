<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function kelolaBuku(){
        return view('admin.kelola-buku');
    }

    public function kelolaPeminjaman(){
        return view('admin.kelola-peminjaman');
    }

    public function kelolaPengguna(){
        return view('admin.kelola-pengguna');
    }

    public function profil(){
        return view('admin.profil');
    }
}
