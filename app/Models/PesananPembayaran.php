<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananPembayaran extends Model
{
    use HasFactory;

    protected $table = 'pesanan_pembayaran';

    protected $fillable = [
        'pesanan_keluar_id',
        'nominal',
        'tanggal_bayar',
        'jenis',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananKeluar::class, 'pesanan_keluar_id');
    }
}
