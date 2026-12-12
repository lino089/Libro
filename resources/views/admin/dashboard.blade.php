@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 w-full gap-2">
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Total Buku</h3>
            <div class="font-bold text-4xl">{{ $totalBuku }}</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Total Pengguna</h3>
            <div class="font-bold text-4xl">{{ $totalPengguna }}</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Menunggu Persetujuan</h3>
            <div class="font-bold text-4xl">{{ $pending }}</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Buku dipinjam</h3>
            <div class="font-bold text-4xl">{{ $bukuDipinjam }}</div>
        </div>
    </div>
    <br>
    <div class="w-full">
        <h2 class="mb-2 font-semibold text-xl text-slate-700">Semua Peminjam</h2>
        <div class="bg-white p-4 rounded-xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse tracking-wider">
                    <thead>
                        <tr class="text-slate-500 uppercase border-b border-slate-200">
                            <th class="py-2">Nama</th>
                            <th class="py-2">Buku</th>
                            <th class="py-2">Tanggal Pinjam</th>
                            <th class="py-2">Tanggal Kembali</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman as $p)
                            <tr>
                                <td>{{ $p->user->name }}</td>
                                <td>{{ $p->book->judul }}</td>
                                <td>{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y, H:i') : '-' }}</td>
                                <td>{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y, H:i') : '-' }}</td>
                                <td>
                                    @if ($p->status === 'confirmed')
                                        <span>Dipinjam</span>
                                    @elseif ($p->status === 'pending')
                                        <span>Butuh Konfirmasi</span>
                                    @else
                                        <span>Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500 font font-semibold">
                                    Belum Peminjaman saat ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection