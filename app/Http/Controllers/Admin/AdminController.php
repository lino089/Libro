<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Image\Transformations\Cover;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    public function dashboard()
    {

        $totalBuku = Book::count();
        $totalPengguna = User::where('role', 'user')->count();
        $pending = Peminjaman::where('status', 'pending')->count();
        $bukuDipinjam = Peminjaman::where('status', 'confirmed')->count();

        $peminjaman = Peminjaman::latest()->get();

        return view('admin.dashboard', compact('totalBuku', 'totalPengguna', 'pending', 'bukuDipinjam', 'peminjaman'));
    }

    public function kelolaBuku()
    {
        $books = Book::latest()->get();

        return view('admin.kelola_buku', compact('books'));
    }

    public function updateBuku(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'requiried|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'genre' => 'required|string|max:50'
            // 'cover' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $book->update($validated);

        return redirect()->route('admin.kelola-buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function createBuku(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|string|max:20|unique:books,isbn',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'genre' => 'required|string|max:50'
            // 'cover' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        Book::create($validated);

        return redirect()->route('admin.kelola-buku')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function kelolaPeminjaman()
    {
        $peminjam = Peminjaman::with(['user', 'book'])->latest()->get();

        return view('admin.kelola_peminjaman', compact('peminjam'));
    }

    public function konfirmasiPeminjaman(Peminjaman $peminjaman){
        if($peminjaman->status !== 'pending'){
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        if($peminjaman->book->stok < 1){
            return back()->with('error', 'Stok buku habis, tidak bisa dikonfirmasi.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->book->decrement('stok');
            $peminjaman->update(['status' => 'comfirmed']);
        });

        return back()->with('success', 'Peminjaman berhasil dikonfirmasi.');
    }

    public function tolakPeminjaman(Peminjaman $peminjaman){
        if($peminjaman->status !== 'pending'){
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $peminjaman->update(['status' => 'reject']);

        return back()->with('success', 'Peminjaman telah ditolak.');
    }

    public function kelolaPengguna()
    {
        $user = User::where('role', 'user')->latest()->get();

        return view('admin.kelola_pengguna', compact('user'));
    }

    public function toggleStatusPengguna(User $user){
        $user->is_active = !$user->is_active;
        $user->save();

        $pesan = $user->is_active
            ? 'Akun pengguna berhasil diaktifkan kembali.'
            : 'Akun Pengguna berhasil dinonaktifkan';
        
        return back()->with('success', $pesan);
    }

    public function profil()
    {
        return view('admin.profil');
    }
}
