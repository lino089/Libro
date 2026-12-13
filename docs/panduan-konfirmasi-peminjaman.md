# Panduan Mengaktifkan Konfirmasi & Penolakan Peminjaman (Modal)

Panduan ini berisi langkah-langkah memperbaiki dan menghubungkan tombol **Tolak** dan **Setujui** beserta modal konfirmasinya pada halaman `resources/views/admin/kelola_peminjaman.blade.php`.

---

## 1. Perbaiki Typo Status di `AdminController.php`

Pada `app/Http/Controllers/Admin/AdminController.php` di dalam method `konfirmasiPeminjaman()`, ubah `'comfirmed'` menjadi **`'confirmed'`**:

```php
DB::transaction(function () use ($peminjaman) {
    $peminjaman->book->decrement('stok');
    $peminjaman->update(['status' => 'confirmed']);
});
```

---

## 2. Hubungkan Tombol di Tabel `kelola_peminjaman.blade.php`

Pada `resources/views/admin/kelola_peminjaman.blade.php`, bungkus baris tabel dengan `<tr>...</tr>`, tampilkan tombol **Tolak** & **Setujui** hanya saat status masih `'pending'`, dan tambahkan `onclick` + `data-url`:

```blade
@forelse ($peminjam as $p)
    <tr class="border-b border-slate-100">
        <td>{{ $p->user->name }}</td>
        <td>{{ $p->book->judul }}</td>
        <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
        <td>{{ $p->tgl_kembali ? $p->tgl_kembali->format('d M Y') : '-' }}</td>
        <td>{{ $p->status }}</td>
        <td>
            @if ($p->status === 'pending')
                <div class="flex gap-2 justify-center">
                    <button type="button" onclick="openRejectModal(this)"
                        data-url="{{ route('admin.peminjaman.tolak', $p->id) }}"
                        class="px-2 py-1 bg-red-600 text-white text-xs rounded-lg cursor-pointer">Tolak</button>
                    <button type="button" onclick="openConfirmModal(this)"
                        data-url="{{ route('admin.peminjaman.konfirmasi', $p->id) }}"
                        class="px-2 py-1 bg-emerald-600 text-white text-xs rounded-lg cursor-pointer">Setujui</button>
                </div>
            @else
                <span class="text-slate-400 text-xs">Selesai</span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="py-6 text-center text-slate-500">Belum ada data peminjaman.</td>
    </tr>
@endforelse
```

---

## 3. Pasang `<form>` di Kedua Modal

Tambahkan `onclick="closeModal(...)"` pada tombol **Batal** dan bungkus tombol **Setuju** dengan `<form>` ber-method `PATCH`:

```blade
<!-- Confirm Modal -->
<div id="confirm-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
    onclick="if(event.target === this) closeModal('confirm-modal')">
    <div class="bg-white rounded-xl shadow-lg w-full p-4 max-w-sm flex flex-col gap-4 my-auto">
        <h2 class="font-semibold text-center">Setujui Peminjaman?</h2>
        <div class="flex gap-2">
            <button type="button" onclick="closeModal('confirm-modal')"
                class="w-full py-1.5 bg-slate-200 rounded-lg cursor-pointer">Batal</button>
            <form id="confirm-form" action="" method="POST" class="w-full">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="w-full py-1.5 bg-emerald-600 text-white font-semibold rounded-lg cursor-pointer">Setuju</button>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-modal" class="absolute inset-0 bg-black/50 hidden items-center justify-center z-50 p-4"
    onclick="if(event.target === this) closeModal('reject-modal')">
    <div class="bg-white rounded-xl shadow-lg w-full p-4 max-w-sm flex flex-col gap-4 my-auto">
        <h2 class="font-semibold text-center">Tolak Peminjaman?</h2>
        <div class="flex gap-2">
            <button type="button" onclick="closeModal('reject-modal')"
                class="w-full py-1.5 bg-slate-200 rounded-lg cursor-pointer">Batal</button>
            <form id="reject-form" action="" method="POST" class="w-full">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="w-full py-1.5 bg-red-600 text-white font-semibold rounded-lg cursor-pointer">Setuju</button>
            </form>
        </div>
    </div>
</div>
```

---

## 4. Perbaiki JavaScript Modal

Pastikan `openConfirmModal(btn)` dan `openRejectModal(btn)` menghapus class `hidden` dan menambah `flex` (sebelumnya terbalik), serta mengisi `action` form dari `btn.dataset.url`:

```html
<script>
    function openConfirmModal(btn) {
        document.getElementById('confirm-form').action = btn.dataset.url;
        const modal = document.getElementById('confirm-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openRejectModal(btn) {
        document.getElementById('reject-form').action = btn.dataset.url;
        const modal = document.getElementById('reject-modal');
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
            closeModal('confirm-modal');
            closeModal('reject-modal');
        }
    });
</script>
```
