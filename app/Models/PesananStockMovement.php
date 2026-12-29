<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananStockMovement extends Model
{
    protected $table = 'pesanan_stock_movements';

    protected $fillable = [
        'pesanan_keluar_id',
        'roasted_bean_stock_id',
        'roasting_batch_id',
        'jumlah_gram',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananKeluar::class, 'pesanan_keluar_id');
    }
}
