@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 w-full gap-6">
        <div class="bg-white border border-slate-200 shadow-xs p-4 rounded-lg">
            <h3 class="font-semibold text-2xl">Buku Dipinjam</h3>
            <div class="font-bold text-4xl">{{ $totalBukuDipinjam }}</div>
            <div class="text-base font-light">Semua buku yang sedang anda pinjam</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs p-4 rounded-lg">
            <h3 class="font-semibold text-2xl">Menunggu Persejutuan</h3>
            <div class="font-bold text-4xl">{{ $pending }}</div>
            <div class="text-base font-light">Peminjaman yang masih menunggu persetujuan</div>
        </div>
    </div>
    <br>
    <div class="grid grid-cols-1 w-full gap-3">
        <h1 class="text-xl font-semibold">Daftar Buku Dipinjam</h1>
        <div class="bg-white border border-slate-200 rounded-lg p-2 px-8 shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr
                            class="flex justify-between uppercase font-semibold text-[14px] text-slate-600 border-b border-slate-300 py-2">
                            <th class="px-4 py-1">Judul</th>
                            <th class="px-4 py-1">Tanggal Pinjam</th>
                            <th class="px-4 py-1">Tanggal Kembali</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($bukuDipinjam as $buku)
                            <tr>
                                <td class="px-4 py-1">{{ $buku->book->judul }}</td>
                                <td class="px-4 py-1">{{ $buku->tgl_pinjam }}</td>
                                <td class="px-4 py-1">{{ $buku->tgl_kembali }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500 font font-semibold">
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