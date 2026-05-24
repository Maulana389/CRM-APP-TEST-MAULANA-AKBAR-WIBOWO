<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    use HasFactory;

    /**
     * Kolom-kolom yang diizinkan untuk diisi secara massal (termasuk lewat Import CSV)
     */
    protected $fillable = [
        'lead_id',
        'sales_id',
        'product_name',
        'revenue',
        'payment_method',
        'payment_type',
        'transaction_date',
    ];

    /**
     * Relasi ke tabel Leads
     * Setiap transaksi Deal pasti dimiliki oleh 1 Klien (Lead)
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * Relasi ke tabel Users (Sebagai Sales/Agent)
     * Kita menggunakan parameter kedua 'sales_id' karena nama kolomnya
     * bukan user_id bawaan Laravel.
     */
    public function sales()
    {
        return $this->belongsTo(User::class, 'sales_id');
    }
}
