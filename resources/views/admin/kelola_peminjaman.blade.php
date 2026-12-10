@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="w-full">
        <h1 class="mb-2 font-bold text-xl">Daftar Semua Peminjaman</h1>
        <div class="bg-white p-4 rounded-lg shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse tracking-wider">
                    <thead>
                        <tr class="text-slate-500 uppercase ">
                            <th>Nama</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Konfirmasi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection