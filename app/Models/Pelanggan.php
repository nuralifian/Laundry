<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = ['nama', 'alamat', 'telepon', 'email', 'tgl_daftar', 'status_member'];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}
