@extends('layouts.user')

@section('title', 'Daftar Buku')

@section('content')
    <h1 class="font-semibold text-2xl mb-3">Daftar Semua Peminjaman</h1>
    <div class="bg-white border border-slate-200 rounded-xl w-full">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="uppercase text-slate-400 text-[14px] px-4 text-left">
                        <th class="px-4 py-3">Judul Buku</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Tanggal Kembali</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection