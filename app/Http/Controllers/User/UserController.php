<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function daftarBuku(){
        return view('user.daftar-buku');
    }

    public function dashboard(){
        return view('user.dashboard');
    }

    public function peminjaman(){
        return view('user.peminjaman');
    }

    public function profil(){
        return view('user.profil');
    }
}
