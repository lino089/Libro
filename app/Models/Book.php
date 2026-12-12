<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'genre',
        'cover'
    ];

    public function peminjaman(): HasMany
    {
        return $this->HasMany(Peminjaman::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'peminjamen')
            ->withPivot(['tgl_pinjam', 'tgl_kembali'])
            ->withTimestamps();
    }
}
