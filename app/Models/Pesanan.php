<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'paket_layanan_id',
        'tgl_masuk',
        'tgl_selesai',
        'total_berat',
        'jumlah_item',
        'status',
        'total_bayar',
        'keterangan'
    ];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
    public function paket()
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_layanan_id');
    }
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
