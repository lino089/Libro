@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 w-full gap-2">
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Total Buku</h3>
            <div class="font-bold text-4xl">10</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Total Pengguna</h3>
            <div class="font-bold text-4xl">15</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Menunggu Persetujuan</h3>
            <div class="font-bold text-4xl">12</div>
        </div>
        <div class="bg-white border border-slate-200 shadow-xs rounded-lg p-4">
            <h3 class="font-semibold text-xl">Buku dipinjam</h3>
            <div class="font-bold text-4xl">0</div>
        </div>
    </div>
    <br>
    <div class="w-full">
        <h2 class="mb-2 font-semibold text-xl text-slate-700">Semua Peminjam</h2>
        <div class="bg-white p-4 rounded-lg shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left tracking-wider">
                    <thead>
                        <tr class="text-slate-500 uppercase ">
                            <th>Nama</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection