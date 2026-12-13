@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="w-full">
        <h1 class="mb-2 font-bold text-xl">Daftar Semua Pengguna</h1>
        <div class="bg-white p-4 rounded-lg shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse tracking-wider text-left">
                    <thead>
                        <tr class="text-slate-500 uppercase px-4">
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user as $us)
                            <tr>
                                <td>{{ $us->name }}</td>
                                <td>{{ $us->email }}</td>
                                <td>{{ $us->no_telp }}</td>
                                <td>{{ $us->alamat }}</td>
                                <td>
                                    <button
                                        class="{{ $us->is_active ? 'bg-red-600' : 'bg-blue-600'}} px-2 py-0.5 rounded-lg text-white cursor-pointer"
                                        onclick="openModal(this)"
                                        data-url="{{ route('admin.pengguna.toggle-status', $us->id) }}"
                                        data-active="{{ $us->is_active ? '1' : '0' }}">{{ $us->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </td>

                        @empty
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
        onclick="if(event.target === this) closeModal('modal')">
        <div class=" bg-white rounded-xl shadow-lg w-sm p-3 max-w-md flex flex-col items-center overflow-hidden my-auto">
            <h2 id="modal-title" class="mb-5 font-semibold">Nonaktifkan pengguna?</h2>
            <div class="flex gap-3 w-full items items-center">
                <button type="button" onclick="closeModal('modal')"
                    class="bg-slate-200 rounded-lg border border-slate-300 py-1 w-full cursor-pointer">Batal</button>
                <form id="toggle-form" action="" method="post" class="w-full">
                    @csrf
                    @method('patch')
                    <button type="submit" id="modal-submit-btn" class="bg-red-600 text-white font-semibold rounded-lg py-1 w-full cursor-pointer">Setuju</button>
                </form>

            </div>
        </div>
    </div>
    <script>
        function openModal(btn) {
            document.getElementById('toggle-form').action = btn.dataset.url;
            const isActive = btn.dataset.active === '1';

            document.getElementById('modal-title').textContent = isActive
                ? 'Nonaktifkan pengguna?'
                : 'Aktifkan kembali pengguna?';

            const modal = document.getElementById('modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModal('modal');
            }
        });
    </script>
@endsection