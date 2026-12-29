<?php

namespace Tests\Feature;

use App\Models\PesananKeluar;
use App\Models\RoastedBean;
use App\Models\RoastedBeanStock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugAuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_bug11_cross_month_installments_and_settlement_recorded_in_payment_month(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika Audit Cashflow',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1500,
        ]);

        RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 1500,
            'harga_roasting' => 100000,
            'tanggal_roasting' => '2026-10-01',
        ]);

        // Buat pre-order 10 Oktober Rp500.000 dengan DP Rp200.000
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Pelanggan Lintas Bulan',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1200,
            'harga_jual_pesanan' => 500000,
            'tanggal_pesanan' => '2026-10-10',
            'metode_pembayaran' => 'dp',
            'nominal_dp' => 200000,
            'tanggal_bayar_dp' => '2026-10-10',
            'batas_waktu_pembayaran' => '2026-12-31',
            'status_pengiriman' => 'Diproses',
        ])->assertRedirect();

        $order = PesananKeluar::where('nama_pesanan', 'Pelanggan Lintas Bulan')->firstOrFail();

        // Cicilan November Rp50.000
        $this->actingAs($pic)->post("/sales/{$order->id}/payment", [
            'nominal' => 50000,
            'tanggal_bayar' => '2026-11-02',
        ])->assertRedirect();

        // Pelunasan Desember Rp250.000
        $this->actingAs($pic)->post("/sales/{$order->id}/payment", [
            'nominal' => 250000,
            'tanggal_bayar' => '2026-12-05',
        ])->assertRedirect();

        $oct = $this->actingAs($pic)->get('/reports?start_date=2026-10-01&end_date=2026-10-31');
        $oct->assertStatus(200);
        $this->assertEquals(200000.0, $oct->viewData('penerimaanPelanggan'));

        $nov = $this->actingAs($pic)->get('/reports?start_date=2026-11-01&end_date=2026-11-30');
        $nov->assertStatus(200);
        $this->assertEquals(50000.0, $nov->viewData('penerimaanPelanggan'));

        $dec = $this->actingAs($pic)->get('/reports?start_date=2026-12-01&end_date=2026-12-31');
        $dec->assertStatus(200);
        $this->assertEquals(250000.0, $dec->viewData('penerimaanPelanggan'));
    }

    public function test_bug12_deficit_preorder_cancellation_does_not_create_phantom_physical_stock(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika Defisit Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 500,
        ]);

        $stock = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 80000,
            'tanggal_roasting' => '2026-09-01',
        ]);

        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Order Defisit 1200g',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1200,
            'harga_jual_pesanan' => 240000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertEquals(-700, $roastedBean->fresh()->total_stok);
        $this->assertEquals(0, $stock->fresh()->stok_gram);

        $order = PesananKeluar::where('nama_pesanan', 'Order Defisit 1200g')->firstOrFail();
        $this->actingAs($pic)->delete("/sales/{$order->id}")->assertRedirect();

        // Saldo master dan stok fisik wajib kembali tepat ke 500 g, bukan 1200 g
        $this->assertEquals(500, $roastedBean->fresh()->total_stok);
        $this->assertEquals(500, $stock->fresh()->stok_gram);
    }

    public function test_bug13_cancellation_restores_exact_fifo_batches_for_single_and_multi_batch_orders(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika FIFO Restore',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
        ]);

        $batchA = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 80000,
            'tanggal_roasting' => '2026-09-01',
        ]);
        $batchB = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 80000,
            'tanggal_roasting' => '2026-09-02',
        ]);

        // Skenario 1: Pesanan 400 g (hanya potong batch A -> 100 g)
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'FIFO Single Batch',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 400,
            'harga_jual_pesanan' => 100000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertEquals(100, $batchA->fresh()->stok_gram);
        $this->assertEquals(500, $batchB->fresh()->stok_gram);

        $order1 = PesananKeluar::where('nama_pesanan', 'FIFO Single Batch')->firstOrFail();
        $this->actingAs($pic)->delete("/sales/{$order1->id}")->assertRedirect();

        $this->assertEquals(500, $batchA->fresh()->stok_gram);
        $this->assertEquals(500, $batchB->fresh()->stok_gram);

        // Skenario 2: Pesanan 700 g (potong A=500 -> 0 g, B=200 -> 300 g)
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'FIFO Multi Batch',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 700,
            'harga_jual_pesanan' => 175000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertEquals(0, $batchA->fresh()->stok_gram);
        $this->assertEquals(300, $batchB->fresh()->stok_gram);

        $order2 = PesananKeluar::where('nama_pesanan', 'FIFO Multi Batch')->firstOrFail();
        $this->actingAs($pic)->delete("/sales/{$order2->id}")->assertRedirect();

        $this->assertEquals(500, $batchA->fresh()->stok_gram);
        $this->assertEquals(500, $batchB->fresh()->stok_gram);
        $this->assertEquals(1000, $roastedBean->fresh()->total_stok);
    }
}
