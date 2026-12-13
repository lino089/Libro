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
                    <tbody>
                        @forelse ($peminjam as $p)
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->book->judul }}</td>
                            <td>{{ $p->tgl_pinjam }}</td>
                            <td>{{ $p->tgl_kembali }}</td>
                            <td>{{ $p->status }}</td>
                            <td>
                                <div class="flex">
                                    <button type="button">Tolak</button>
                                    <button type="button">Setujui</button>
                                </div>
                            </td>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="confirm-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4" onclick="if(event.target === this) closeModal('confirm-modal')">
        <div class=" bg-white rounded-xl shadow-lg w-full p-3 max-w-md flex flex-col overflow-hidden my-auto">
            <h2>Setujui Peminjaman?</h2>
            <div>
                <button type="button">Batal</button>
                <button type="button">Setuju</button>
            </div>
        </div>
    </div>

    <div id="reject-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4" onclick="if(event.target === this) closeModal('reject-modal')">
        <div class=" bg-white rounded-xl shadow-lg w-full p-3 max-w-md flex flex-col overflow-hidden my-auto">
            <h2>Tolak Peminjaman?</h2>
            <div>
                <button type="button">Batal</button>
                <button type="button">Setuju</button>
            </div>
        </div>
    </div>

    <script>
        function openConfirmModal(){
            const modal = document.getElementById('confirm-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openRejectModal(){
            const modal = document.getElementById('reject-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function closeModal(modalId){
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (e) {
            if(e.key === 'escape'){
                closeModal('confirm-modal');
                closeModal('reject-modal');
            }
        });
    </script>
@endsection