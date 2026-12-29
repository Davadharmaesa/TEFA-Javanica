<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananStokLog extends Model
{
    use HasFactory;

    protected $table = 'pesanan_stok_logs';

    protected $fillable = [
        'pesanan_keluar_id',
        'roasting_batch_id',
        'roasted_bean_stock_id',
        'gram_diambil',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananKeluar::class, 'pesanan_keluar_id');
    }

    public function roastingBatch()
    {
        return $this->belongsTo(RoastingBatch::class, 'roasting_batch_id');
    }

    public function roastedBeanStock()
    {
        return $this->belongsTo(RoastedBeanStock::class, 'roasted_bean_stock_id');
    }
}
