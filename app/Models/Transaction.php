<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi secara massal
     */
    protected $fillable = [
        'order_number',
        'user_id',       // diganti dari customer_id → user_id agar konsisten dengan tabel users
        'book_id',
        'total_amount',
    ];

    /**
     * Relasi ke User (Customer)
     * Setiap transaksi dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Book
     * Setiap transaksi terkait dengan satu buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
