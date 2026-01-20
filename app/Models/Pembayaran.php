<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = ['pesanan_id', 'tgl_bayar', 'metode_bayar', 'jumlah_bayar', 'keterangan'];

    protected $casts = ['tgl_bayar' => 'datetime'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
