<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Tambahkan semua kolom yang bisa diisi
    protected $fillable = ['title', 'author_id', 'genre_id', 'published_year', 'price'];

    // Relasi ke Author (penulis)
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Relasi ke Genre (kategori buku)
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    // Relasi ke Transaction (setiap buku bisa muncul di banyak transaksi)
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
