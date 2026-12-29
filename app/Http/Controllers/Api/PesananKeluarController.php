<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PesananKeluar;
use App\Models\RoastedBeanStock;
use App\Services\RoastedBeanStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PesananKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanan = PesananKeluar::with('roastedBean')->orderBy('id', 'desc')->get();
        return response()->json($pesanan);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'roasted_bean_id' => 'required|exists:roasted_bean,id',
            'nama_pesanan' => 'required|string|max:255',
            'jumlah_gram_pesanan' => 'required|integer|min:1',
            'harga_jual_pesanan' => 'required|integer|min:0',
            'status_pembayaran' => 'nullable|string|in:lunas,dp,belum_bayar',
            'status_pengiriman' => 'nullable|string',
            'metode_pembayaran' => 'nullable|string|in:lunas,dp,belum_bayar',
            'nominal_dp' => 'nullable|integer|min:0',
            'tanggal_bayar_dp' => 'nullable|date',
            'batas_waktu_pembayaran' => 'nullable|date',
            'status_pengambilan' => 'nullable|string',
        ]);

        $total = (int) $validated['harga_jual_pesanan'] * (int) $validated['jumlah_gram_pesanan'];
        $method = $validated['metode_pembayaran']
            ?? $validated['status_pembayaran']
            ?? 'lunas';
        $requestedStatus = $validated['status_pembayaran'] ?? $method;
        $nominalDp = (int) ($validated['nominal_dp'] ?? 0);

        if (isset($validated['metode_pembayaran'], $validated['status_pembayaran'])
            && $validated['metode_pembayaran'] !== $validated['status_pembayaran']) {
            return response()->json([
                'message' => 'Metode dan status pembayaran harus konsisten.',
            ], 422);
        }

        if ($method === 'dp' && ($nominalDp <= 0 || $nominalDp > $total)) {
            return response()->json([
                'message' => 'Nominal DP harus lebih dari Rp0 dan tidak boleh melebihi total pesanan.',
            ], 422);
        }
        if ($method !== 'dp' && $nominalDp > 0) {
            return response()->json([
                'message' => 'Nominal DP hanya boleh diisi jika metode pembayaran adalah DP.',
            ], 422);
        }

        try {
            DB::beginTransaction();
            $roastedBean = \App\Models\RoastedBean::lockForUpdate()->findOrFail($validated['roasted_bean_id']);
            $requestedGram = (int) $validated['jumlah_gram_pesanan'];

            $physicalStock = (int) RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)
                ->sum('stok_gram');
            if ((int) $roastedBean->total_stok < $requestedGram || $physicalStock < $requestedGram) {
                DB::rollBack();
                $availableKg = rtrim(rtrim(number_format(
                    min((int) $roastedBean->total_stok, $physicalStock) / 1000,
                    3,
                    '.',
                    ''
                ), '0'), '.');
                return response()->json([
                    'message' => 'Stok Roasted Bean di gudang tidak mencukupi (Tersedia: '
                        . $availableKg
                        . ' kg).',
                ], 400);
            }

            $stockMovements = app(RoastedBeanStockService::class)->deduct($roastedBean, $requestedGram);
            $statusPembayaran = $method === 'lunas'
                ? 'lunas'
                : ($method === 'dp' && $nominalDp === $total ? 'lunas' : $requestedStatus);
            $metode = $statusPembayaran === 'lunas' ? 'lunas' : $method;
            $paid = $method === 'lunas' ? $total : $nominalDp;
            $sisa = $total - $paid;

            // Create pesanan keluar record
            $pesanan = PesananKeluar::create([
                'user_id' => Auth::id(),
                'roasted_bean_id' => $roastedBean->id,
                'nama_pesanan' => $validated['nama_pesanan'],
                'jumlah_gram_pesanan' => $validated['jumlah_gram_pesanan'],
                'harga_jual_pesanan' => $validated['harga_jual_pesanan'],
                'tanggal_pesanan' => now()->toDateString(),
                'total_pembayaran' => $total,
                'status_pembayaran' => $statusPembayaran,
                'status_pengiriman' => $validated['status_pengiriman'] ?? 'selesai',
                'metode_pembayaran' => $metode,
                'nominal_dp' => $paid,
                'sisa_pembayaran' => $sisa,
                'tanggal_bayar_dp' => $validated['tanggal_bayar_dp'] ?? null,
                'batas_waktu_pembayaran' => $validated['batas_waktu_pembayaran'] ?? null,
                'status_pengambilan' => $validated['status_pengambilan'] ?? 'Belum Diambil',
            ]);
            foreach ($stockMovements as $movement) {
                $pesanan->stockMovements()->create($movement);
            }
            if ($paid > 0) {
                $pesanan->payments()->create([
                    'nominal' => $paid,
                    'tanggal_bayar' => $validated['tanggal_bayar_dp'] ?? now()->toDateString(),
                    'jenis_pembayaran' => $paid === $total ? 'lunas' : 'dp',
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Transaksi penjualan berhasil dicatat dengan pemotongan stok FIFO.',
                'data' => $pesanan
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pesanan = PesananKeluar::with('roastedBean')->findOrFail($id);
        return response()->json($pesanan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status_pengiriman' => 'sometimes|required|string|max:100',
            'status_pengambilan' => 'sometimes|required|string|in:Belum Diambil,Sudah Diambil',
        ]);
        if ($validated === []) {
            return response()->json([
                'message' => 'Endpoint hanya menerima perubahan status pesanan. Data harga, pembayaran, dan jumlah stok tidak dapat diubah melalui endpoint ini.',
            ], 422);
        }

        $pesanan = PesananKeluar::findOrFail($id);
        $pesanan->fill($validated);
        $pesanan->save();
        return response()->json($pesanan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {
            $pesanan = PesananKeluar::lockForUpdate()->findOrFail($id);
            $paid = $pesanan->payments()->sum('nominal');
            if ($paid === 0) {
                $paid = strtolower((string) $pesanan->status_pembayaran) === 'lunas'
                    ? (int) $pesanan->total_pembayaran
                    : min((int) $pesanan->nominal_dp, (int) $pesanan->total_pembayaran);
            }
            if ($paid > 0 && Auth::user()?->role !== 'PIC') {
                return response()->json([
                    'message' => 'Pesanan yang sudah menerima pembayaran hanya dapat dihapus oleh PIC.',
                ], 403);
            }
            if (!$pesanan->packaging_id && !$pesanan->stockMovements()->exists()) {
                return response()->json([
                    'message' => 'Pesanan curah ini tidak memiliki catatan alokasi FIFO. Pesanan tidak dihapus agar stok tidak salah; lakukan rekonsiliasi terlebih dahulu.',
                ], 409);
            }

            if ($pesanan->packaging_id) {
                $finishedGood = \App\Models\FinishedGood::where('roasted_bean_id', $pesanan->roasted_bean_id)
                    ->where('packaging_id', $pesanan->packaging_id)
                    ->lockForUpdate()
                    ->first();
                if ($finishedGood) {
                    $finishedGood->stok_pcs += (int) $pesanan->jumlah_pcs;
                    $finishedGood->save();
                }
            } else {
                app(RoastedBeanStockService::class)->restore($pesanan, (int) $pesanan->jumlah_gram_pesanan);
            }

            $pesanan->delete();
            return response()->json(['message' => 'Pesanan berhasil dihapus dan stok dikembalikan.']);
        });
    }
}
