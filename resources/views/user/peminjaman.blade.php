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
                <tbody>
                    @forelse ($peminjaman as $pinjam)
                        <tr>
                            <td class="px-4 py-3">{{ $pinjam->book->judul }}</td>
                            <td class="px-4 py-3">{{ $pinjam->tgl_pinjam }}</td>
                            <td class="px-4 py-3">{{ $pinjam->tgl_kembali }}</td>
                            <td class="px-4 py-3">{{ $pinjam->status }}</td>
                            <td class="px-4 py-3">
                                <form action="">
                                    @if ($pinjam->status === 'pending')
                                        <form action="{{ route('user.peminjaman.batalkan') }}" method="post"
                                            onsubmit="return confirm('Yakin ingin membatalkan peminjaman ini?)">
                                            @csrf
                                            @method('delete')
                                            <button type="submit"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg cursor-pointer">Batalkan</button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500 font font-semibold">
                                Belum Ada data peminjaman saat ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection