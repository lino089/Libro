<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Peminjaman extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'tgl_pinjam',
        'tgl_kembali',
        'status'
    ];

    protected function casts(): array{
        return [
            'tgl_pinjam' => 'date',
            'tgl_kembali' => 'date'
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
