<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    protected $fillable = ['nama_paket', 'deskripsi', 'harga', 'jenis'];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}
