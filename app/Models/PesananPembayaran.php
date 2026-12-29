<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananPembayaran extends Model
{
    protected $table = 'pesanan_pembayaran';

    protected $fillable = [
        'pesanan_keluar_id',
        'nominal',
        'tanggal_bayar',
        'jenis_pembayaran',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananKeluar::class, 'pesanan_keluar_id');
    }
}
