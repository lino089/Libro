@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="w-full">
        <h1 class="mb-2 font-bold text-xl">Daftar Semua Buku</h1>
        <div class="bg-white p-4 rounded-lg shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse tracking-wider">
                    <thead>
                        <tr class="text-slate-500 uppercase">
                            <th>isbn</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection