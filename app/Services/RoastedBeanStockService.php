<?php

namespace App\Services;

use App\Models\PesananKeluar;
use App\Models\RoastedBean;
use App\Models\RoastedBeanStock;
use App\Models\RoastingBatch;

class RoastedBeanStockService
{
    /**
     * Deduct physical stock from both FIFO ledgers and return the exact allocations.
     * The master stock also records any reserved amount beyond physical inventory.
     */
    public function deduct(RoastedBean $roastedBean, int $grams): array
    {
        $movements = [];
        $remaining = $grams;

        $batches = RoastingBatch::where('roasted_bean_id', $roastedBean->id)
            ->where('status_batch', 'completed')
            ->where(function ($query) {
                $query->where('sisa_stok', '>', 0)
                    ->orWhere('berat_matang_bersih', '>', 0);
            })
            ->orderBy('tanggal_roasting')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $available = $batch->sisa_stok !== null
                ? (int) $batch->sisa_stok
                : (int) round($batch->berat_matang_bersih * 1000);
            if ($available <= 0) {
                $available = (int) round($batch->berat_matang_bersih * 1000);
            }

            $taken = min(max(0, $available), $remaining);
            if ($taken === 0) {
                continue;
            }

            $newStock = $available - $taken;
            $batch->sisa_stok = $newStock;
            $batch->berat_matang_bersih = round($newStock / 1000, 4);
            $batch->save();
            $movements[] = [
                'roasting_batch_id' => $batch->id,
                'roasted_bean_stock_id' => null,
                'jumlah_gram' => $taken,
            ];
            $remaining -= $taken;
        }

        $remaining = $grams;
        $stocks = RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)
            ->where('stok_gram', '>', 0)
            ->orderBy('tanggal_roasting')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($stocks as $stock) {
            if ($remaining <= 0) {
                break;
            }

            $taken = min((int) $stock->stok_gram, $remaining);
            if ($taken <= 0) {
                continue;
            }

            $stock->stok_gram -= $taken;
            $stock->save();
            $movements[] = [
                'roasting_batch_id' => null,
                'roasted_bean_stock_id' => $stock->id,
                'jumlah_gram' => $taken,
            ];
            $remaining -= $taken;
        }

        $roastedBean->total_stok = (int) $roastedBean->total_stok - $grams;
        $roastedBean->save();

        if ($movements === []) {
            $movements[] = [
                'roasting_batch_id' => null,
                'roasted_bean_stock_id' => null,
                'jumlah_gram' => 0,
            ];
        }

        return $movements;
    }

    /**
     * Reverse the full master reservation but restore only recorded physical allocations.
     */
    public function restore(PesananKeluar $order, int $grams): void
    {
        $roastedBean = RoastedBean::lockForUpdate()->find($order->roasted_bean_id);
        if ($roastedBean) {
            $roastedBean->total_stok = (int) $roastedBean->total_stok + $grams;
            $roastedBean->save();
        }

        foreach ($order->stockMovements()->lockForUpdate()->get() as $movement) {
            if ($movement->roasted_bean_stock_id) {
                $stock = RoastedBeanStock::lockForUpdate()->find($movement->roasted_bean_stock_id);
                if ($stock) {
                    $stock->stok_gram += (int) $movement->jumlah_gram;
                    $stock->save();
                }
            }

            if ($movement->roasting_batch_id) {
                $batch = RoastingBatch::lockForUpdate()->find($movement->roasting_batch_id);
                if ($batch) {
                    $current = $batch->sisa_stok !== null
                        ? (int) $batch->sisa_stok
                        : (int) round($batch->berat_matang_bersih * 1000);
                    $restored = $current + (int) $movement->jumlah_gram;
                    $batch->sisa_stok = $restored;
                    $batch->berat_matang_bersih = round($restored / 1000, 4);
                    $batch->save();
                }
            }
        }

        $order->stockMovements()->delete();
    }
}
