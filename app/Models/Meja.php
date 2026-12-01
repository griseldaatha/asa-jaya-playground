<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    protected $table = 'meja';

    protected $fillable = [
        'nomor_meja',
        'qr_token',
        'qr_code_url',
        'is_active',
    ];

    /**
     * Accessor: URL lengkap untuk scan meja (digunakan di QR Code, tombol buka katalog, dan stiker cetak).
     * Selalu dibentuk dari host request yang sedang aktif.
     */
    public function getQrUrlAttribute(): string
    {
        return url('/meja/' . $this->qr_token);
    }

    /**
     * Relasi ke Transaksi
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'meja_id', 'id');
    }
}
