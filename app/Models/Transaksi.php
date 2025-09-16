<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'barang_id',
        'jumlah_pinjam',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_transaksi', // pending, accepted, declined
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
