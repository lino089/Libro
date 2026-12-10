@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
        <div class="w-full">
        <h1 class="mb-2 font-bold text-xl">Daftar Semua Pengguna</h1>
        <div class="bg-white p-4 rounded-lg shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse tracking-wider">
                    <thead>
                        <tr class="text-slate-500 uppercase flex justify-between px-4">
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection