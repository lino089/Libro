@extends('layouts.admin')

@section('title', 'dashboard')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="font-bold text-2xl">Daftar Buku</h1>
        <button type="button" onclick="openCreateModal(this)"
            class="bg-blue-600 py-1 px-2 text-white font-semibold rounded-lg hover:bg-blue-400 duration-200 transition-all ease-in-out hover:shadow-md">+
            Tambah Buku</button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 w-full gap-3">
        @forelse ($books as $book)
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-4 flex flex-col gap-1">
                <div
                    class="relative bg-slate-300 h-48 mb-2 overflow-hidden rounded-lg flex flex-col items-center justify-center text-slate-400 border border-dashed border-slate-300">
                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : '' }}" alt="Cover {{ $book->judul }}"
                        class="w-full h-full object-cover">
                </div>
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-[18px]">{{ $book->judul }}</h3>
                    <span class="text-base bg-amber-200 px-1 rounded-full text-amber-800">{{ $book->genre }}</span>
                </div>
                <p class="mb-1">Stok : <span>{{ $book->stok }}</span></p>
                <div class="grid grid-cols-2 w-full gap-2">
                    <button type="button" onclick="openDetailModal(this)" data-isbn="{{ $book->isbn }}"
                        data-judul="{{ $book->judul }}" data-penulis="{{ $book->penulis }}"
                        data-penerbit="{{ $book->penerbit }}" data-tahun="{{ $book->tahun_terbit }}"
                        data-stok="{{ $book->stok }}" data-genre="{{ $book->genre }}"
                        class="border border-slate-300 p-1 text-center rounded-lg hover:bg-slate-100 hover:shadow-lg transition-all duration-200 ease-in-out">Lihat
                        Detail</button>
                    <button type="button" onclick="openEditModal(this)" data-url="{{ route('admin.buku.update', $book->id) }}"
                        data-isbn="{{ $book->isbn }}" data-judul="{{ $book->judul }}" data-penulis="{{ $book->penulis }}"
                        data-penerbit="{{ $book->penerbit }}" data-tahun="{{ $book->tahun_terbit }}"
                        data-stok="{{ $book->stok }}" data-genre="{{ $book->genre }}"
                        class="bg-blue-600 p-1 text-center rounded-lg text-white font-semibold hover:bg-blue-400 hover:font-bold hover:shadow-lg transition-all duration-200 ease-in-out">Edit
                    </button>
                </div>
            </div>

        @empty
            <p class="col-span-full text-center text-slate-500 py-8">Belum ada data</p>
        @endforelse
    </div>

    <div id="create-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
        onclick="if(event.target === this) closeModal('create-modal')">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-3 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden my-auto">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3 shrink-0">
                <h2 class=" text-xl font-bold text-slate-900">Tambah Buku</h2>
                <button type="button" onclick="closeModal('create-modal')"
                    class="text-slate-400 hover:text-slate-600 text-2xl leading-none cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('admin.buku.create') }}" id="create-form" method="post" enctype="multipart/form-data" class="space-y-4 text-sm overflow-y-auto flex-1 p-2">
                @csrf

                <div>
                    <label class="block text-slate-600 font-medium">ISBN</label>
                    <input type="text" name="isbn" id="create-isbn" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Judul Buku</label>
                    <input type="text" name="judul" id="create-judul" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penulis</label>
                    <input type="text" name="penulis" id="create-penulis" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penerbit</label>
                    <input type="text" name="penerbit" id="create-penerbit" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="create-tahun" min="1900" max="{{ date('Y') }}" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Genre</label>
                    <input type="text" name="genre" id="create-genre" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Stok</label>
                    <input type="number" name="stok" id="create-stok" min="0" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-6 flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('create-modal')"
                        class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="detail-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
        onclick="if(event.target === this) closeModal('detail-modal')">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden my-auto">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3 shrink-0">
                <h2 class="text-xl font-bold text-slate-800">Detail Buku</h2>
                <button type="button" onclick="closeModal('detail-modal')"
                    class="text-slate-400 hover:text-slate-600 text-2xl leading-none cursor-pointer">&times;</button>
            </div>

            <div class="space-y-3 text-sm overflow-y-auto flex-1 p-2">
                <div>
                    <label class="block text-slate-600 font-medium">ISBN</label>
                    <input type="text" name="isbn" readonly id="detail-isbn" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Judul Buku</label>
                    <input type="text" name="judul" readonly id="detail-judul" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penulis</label>
                    <input type="text" name="penulis" readonly id="detail-penulis" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penerbit</label>
                    <input type="text" name="penerbit" readonly id="detail-penerbit" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" readonly id="detail-tahun" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Genre</label>
                    <input type="text" name="genre" readonly id="detail-genre" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Stok</label>
                    <input type="text" name="stok" readonly id="detail-stok" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" onclick="closeModal('detail-modal')"
                        class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium cursor-pointer">Tutup</button>
                </div>


            </div>
        </div>
    </div>

    <div id="edit-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
        onclick="if(event.target === this) closeModal('edit-modal')">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden my-auto">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3 shrink-0">
                <h2 class="text-xl font-bold text-slate-800">Edit Buku</h2>
                <button type="button" onclick="closeModal('edit-modal')"
                    class="text-slate-400 hover:text-slate-600 text-2xl leading-none cursor-pointer">&times;</button>
            </div>
            <form action="" id="edit-form" method="post" enctype="multipart/form-data" class="space-y-3 text-sm overflow-y-auto flex-1 p-2">
                @csrf
                @method('put')

                <div>
                    <label class="block text-slate-600 font-medium">ISBN</label>
                    <input type="text" name="isbn" id="edit-isbn" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Judul Buku</label>
                    <input type="text" name="judul" id="edit-judul" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penulis</label>
                    <input type="text" name="penulis" id="edit-penulis" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Penerbit</label>
                    <input type="text" name="penerbit" id="edit-penerbit" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="edit-tahun" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Genre</label>
                    <input type="text" name="genre" id="edit-genre" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-slate-600 font-medium">Stok</label>
                    <input type="number" name="stok" id="edit-stok" required
                        class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mt-6 flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('edit-modal')"
                        class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-medium cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDetailModal(btn) {
            document.getElementById('detail-isbn').value = btn.dataset.isbn;
            document.getElementById('detail-judul').value = btn.dataset.judul;
            document.getElementById('detail-penulis').value = btn.dataset.penulis;
            document.getElementById('detail-penerbit').value = btn.dataset.penerbit;
            document.getElementById('detail-tahun').value = btn.dataset.tahun;
            document.getElementById('detail-stok').value = btn.dataset.stok;
            document.getElementById('detail-genre').value = btn.dataset.genre;

            const modal = document.getElementById('detail-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openEditModal(btn) {
            document.getElementById('edit-isbn').value = btn.dataset.isbn;
            document.getElementById('edit-judul').value = btn.dataset.judul;
            document.getElementById('edit-penulis').value = btn.dataset.penulis;
            document.getElementById('edit-penerbit').value = btn.dataset.penerbit;
            document.getElementById('edit-tahun').value = btn.dataset.tahun;
            document.getElementById('edit-stok').value = btn.dataset.stok;
            document.getElementById('edit-genre').value = btn.dataset.genre;

            const modal = document.getElementById('edit-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openCreateModal(btn) {
            // document.getElementById('create-isbn').value = btn.dataset.isbn;
            // document.getElementById('create-judul').value = btn.dataset.judul;
            // document.getElementById('create-penulis').value = btn.dataset.penulis;
            // document.getElementById('create-penerbit').value = btn.dataset.penerbit;
            // document.getElementById('create-tahun').value = btn.dataset.tahun;
            // document.getElementById('create-stok').value = btn.dataset.stok;
            // document.getElementById('create-genre').value = btn.dataset.genre;
            const modal = document.getElementById('create-modal');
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
                closeModal('detail-modal');
                closeModal('edit-modal');
                closeModal('create-modal');
            }
        });
    </script>
@endsection