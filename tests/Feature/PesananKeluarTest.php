<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\RoastedBean;
use App\Models\RoastedBeanStock;
use App\Models\RoastingBatch;
use App\Models\PesananKeluar;
use App\Models\FinishedGood;
use App\Models\GreenBean;
use App\Models\HppCalculation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesananKeluarTest extends TestCase
{
    use RefreshDatabase;

    private function addProductPrice(User $user, RoastedBean $roastedBean, \App\Models\Packaging $packaging, int $price): void
    {
        $greenBean = GreenBean::create([
            'nama_biji' => 'Green Bean Pricing ' . $roastedBean->id,
            'asal_kopi' => 'Test',
        ]);
        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-PRICE-' . $roastedBean->id,
            'user_id' => $user->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 0,
            'berat_mentah_sortasi' => 0,
            'berat_matang_kotor' => 0,
            'berat_matang_bersih' => 0,
            'sisa_stok' => 0,
            'persentase_susut' => 0,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 0,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $packaging->id,
            'hasil_kemasan_pcs' => 1,
            'biaya_bahan_baku' => 0,
            'biaya_listrik' => 0,
            'biaya_penyusutan' => 0,
            'biaya_gaji' => 0,
            'biaya_kemasan' => 0,
            'total_hpp' => $price,
            'harga_jual_final' => $price,
        ]);
    }

    /**
     * Test that creating acompleted roasting batch automatically creates a roasted_bean_stock record.
     */
    public function test_creating_completed_roasting_batch_triggers_stock_creation(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Gayo',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);

        // Simulating green bean
        $greenBean = \App\Models\GreenBean::create([
            'nama_biji' => 'Green Arabica Gayo',
            'asal_kopi' => 'Aceh',
        ]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-001',
            'user_id' => $user->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 15.5,
            'waktu_first_crack' => 12.0,
            'waktu_development' => 210,
            'durasi_pre_heating' => 5.0,
            'berat_mentah_gudang' => 3.0,
            'berat_mentah_sortasi' => 2.9,
            'berat_matang_kotor' => 2.6,
            'berat_matang_bersih' => 2.5,
            'biaya_bahan_baku' => 250000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => '2026-05-25',
            'status_batch' => 'completed',
        ]);

        // Verify that a RoastedBeanStock entry was automatically created
        $this->assertDatabaseHas('roasted_bean_stock', [
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 2500, // 2.5 * 1000
            'harga_roasting' => 100000, // 250000 / 2.5
            'tanggal_roasting' => '2026-05-25',
        ]);
    }

    /**
     * Test that cashier dynamics sale reduces stock using FIFO method.
     */
    public function test_sale_reduces_stock_using_fifo(): void
    {
        $user = User::factory()->create(['role' => 'Kasir']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Robusta Temanggung',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 4500,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        // Setup stock entries (FIFO order: oldest to newest)
        // Entry A: oldest
        $stockA = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 1000,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-05-20',
        ]);

        // Entry B: middle
        $stockB = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 2000,
            'harga_roasting' => 60000,
            'tanggal_roasting' => '2026-05-22',
        ]);

        // Entry C: newest
        $stockC = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 1500,
            'harga_roasting' => 55000,
            'tanggal_roasting' => '2026-05-25',
        ]);

        // Make sale of 1500 grams (1000 from StockA and 500 from StockB)
        $response = $this->actingAs($user)->postJson('/api/v1/pesanan-keluar', [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1500,
            'harga_jual_pesanan' => 100, // Rp 100 per gram * 1500 grams = Rp 150.000 total price
            'nama_pesanan' => 'Meja 5',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.total_pembayaran', 150000)
            ->assertJsonPath('data.status_pembayaran', 'lunas');

        // Check stock reductions
        $this->assertEquals(0, $stockA->refresh()->stok_gram, 'Oldest stock should be fully depleted');
        $this->assertEquals(1500, $stockB->refresh()->stok_gram, 'Middle stock should be partially depleted (2000 - 500)');
        $this->assertEquals(1500, $stockC->refresh()->stok_gram, 'Newest stock should remain untouched');

        // Check cache in roasted_bean
        $this->assertEquals(3000, $roastedBean->refresh()->total_stok, 'RoastedBean total_stok cache should be decremented');

        // Check order recorded in database
        $this->assertDatabaseHas('pesanan_keluar', [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1500,
            'harga_jual_pesanan' => 100,
            'total_pembayaran' => 150000,
            'status_pembayaran' => 'lunas',
        ]);
    }

    /**
     * Test that a sale request is rejected when there is not enough stock.
     */
    public function test_sale_rejected_if_stock_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'Kasir']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Robusta Temanggung',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 500,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-05-20',
        ]);

        // Attempting to buy 600 grams when only 500 available
        $response = $this->actingAs($user)->postJson('/api/v1/pesanan-keluar', [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 600,
            'harga_jual_pesanan' => 100,
            'nama_pesanan' => 'Meja 5', // Added required field
        ]);

        $response->assertStatus(400)
            ->assertJsonPath('message', 'Stok Roasted Bean di gudang tidak mencukupi (Tersedia: 0.5 kg).');
    }

    public function test_api_prevents_invalid_dp_and_records_valid_dp_once(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'API Payment Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);
        RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 1000,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-01-01',
        ]);

        $payload = [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 100,
            'nama_pesanan' => 'API DP Order',
            'metode_pembayaran' => 'dp',
            'nominal_dp' => 50001,
        ];
        $this->actingAs($user)->postJson('/api/v1/pesanan-keluar', $payload)
            ->assertStatus(422);
        $this->assertSame(1000, (int) $roastedBean->refresh()->total_stok);

        $payload['nominal_dp'] = 20000;
        $this->actingAs($user)->postJson('/api/v1/pesanan-keluar', $payload)
            ->assertCreated()
            ->assertJsonPath('data.status_pembayaran', 'dp')
            ->assertJsonPath('data.total_pembayaran', 50000)
            ->assertJsonPath('data.nominal_dp', 20000)
            ->assertJsonPath('data.sisa_pembayaran', 30000);

        $order = PesananKeluar::where('nama_pesanan', 'API DP Order')->firstOrFail();
        $this->assertSame(20000, (int) $order->payments()->sum('nominal'));
        $this->assertSame(500, (int) $roastedBean->refresh()->total_stok);
    }

    /**
     * Test that a pre-order sale allows negative stock (backorder).
     */
    public function test_pre_order_sales_allows_negative_stock(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Gayo',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 500,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $stock = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-05-20',
        ]);

        // Pre-order 1200 grams when only 500 is available
        $response = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Budi Pre-Order',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1200,
            'harga_jual_pesanan' => 200000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertRedirect('/sales?tab=external');

        // Check that the stock is negative in roasted_bean
        $this->assertEquals(-700, $roastedBean->refresh()->total_stok);

        // Check that RoastedBeanStock is depleted to 0
        $this->assertEquals(0, $stock->refresh()->stok_gram);

        // Check pesanan_keluar record
        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Budi Pre-Order',
            'jumlah_gram_pesanan' => 1200,
            'status_pembayaran' => 'lunas',
        ]);
    }

    /**
     * Test that pre-order sale auto-detects DP status correctly.
     */
    public function test_pre_order_sales_auto_detects_payment_status(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Gayo',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        // Pre-order with DP
        $response = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Customer DP',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 100000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'dp',
            'nominal_dp' => 40000,
            'tanggal_bayar_dp' => '2026-06-03',
            'batas_waktu_pembayaran' => '2026-06-10',
        ]);

        $response->assertRedirect('/sales?tab=external');

        // Check pesanan_keluar record has status_pembayaran = 'dp' and sisa_pembayaran = 60000
        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Customer DP',
            'status_pembayaran' => 'dp',
            'nominal_dp' => 40000,
            'sisa_pembayaran' => 60000,
        ]);
    }

    /**
     * Test that pre-order sale with 'belum_bayar' payment method works.
     */
    public function test_pre_order_sales_supports_unpaid_status(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Robusta Gayo',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $response = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Customer Unpaid',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 100000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'belum_bayar',
            'batas_waktu_pembayaran' => '2026-06-20',
            'status_pengambilan' => 'Belum Diambil',
        ]);

        $response->assertRedirect('/sales?tab=external');

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Customer Unpaid',
            'status_pembayaran' => 'belum_bayar',
            'nominal_dp' => 0,
            'sisa_pembayaran' => 100000,
            'status_pengambilan' => 'Belum Diambil',
            'status_pengiriman' => 'Diproses',
        ]);
    }

    public function test_payment_can_be_added_until_order_is_paid_in_full(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Cicilan',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);
        $order = PesananKeluar::create([
            'user_id' => $user->id,
            'roasted_bean_id' => $roastedBean->id,
            'nama_pesanan' => 'Customer Cicilan',
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 40000,
            'tanggal_pesanan' => '2026-09-01',
            'total_pembayaran' => 40000,
            'status_pembayaran' => 'dp',
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'dp',
            'nominal_dp' => 20000,
            'sisa_pembayaran' => 20000,
            'batas_waktu_pembayaran' => '2026-09-30',
        ]);

        $this->actingAs($user)->post(route('sales.payment.store', $order), [
            'nominal' => 20000,
            'tanggal_bayar' => '2026-09-20',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan_keluar', [
            'id' => $order->id,
            'nominal_dp' => 40000,
            'sisa_pembayaran' => 0,
            'status_pembayaran' => 'lunas',
        ]);
    }

    /**
     * Test that total transaction price is automatically calculated from quantity and product pricing for both Lunas and DP.
     */
    public function test_pre_order_sales_automatically_calculates_total_price_for_lunas_and_dp(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Otomatis',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $packaging = \App\Models\Packaging::create([
            'tipe' => 'Pouch Stand',
            'nama_kemasan' => 'Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2000,
            'stok_pcs' => 100,
        ]);
        $this->addProductPrice($user, $roastedBean, $packaging, 30000);

        // Harga jual final dari HPP adalah Rp 30.000 per pcs.
        // Skenario 1: Transaksi Lunas dengan jumlah 4 pcs => Total seharusnya 4 * 30.000 = 120.000
        $responseLunas = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Pelanggan Lunas Otomatis',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250',
            'jumlah_pcs' => 4,
            'jumlah_gram_pesanan' => 1000,
            'harga_jual_pesanan' => 999999, // Dikirim angka sembarang untuk menguji kalkulasi otomatis backend
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ]);

        $responseLunas->assertRedirect('/sales?tab=external');

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Pelanggan Lunas Otomatis',
            'harga_jual_pesanan' => 120000, // Otomatis 4 * 30.000
            'total_pembayaran' => 120000,
            'status_pembayaran' => 'lunas',
            'sisa_pembayaran' => 0,
        ]);

        // Skenario 2: Transaksi DP dengan jumlah 5 pcs => Total seharusnya 5 * 30.000 = 150.000
        $responseDp = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Pelanggan DP Otomatis',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250',
            'jumlah_pcs' => 5,
            'jumlah_gram_pesanan' => 1250,
            'harga_jual_pesanan' => 1, // Dikirim angka sembarang
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'belum_bayar',
            'nominal_dp' => 50000,
        ]);

        $responseDp->assertRedirect('/sales?tab=external');

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Pelanggan DP Otomatis',
            'harga_jual_pesanan' => 150000, // Otomatis 5 * 30.000
            'total_pembayaran' => 150000,
            'nominal_dp' => 50000,
            'sisa_pembayaran' => 100000, // 150.000 - 50.000
            'status_pembayaran' => 'belum_bayar',
        ]);
    }

    /**
     * Test that editing a pre-order automatically recalculates total transaction price.
     */
    public function test_edit_pre_order_sales_automatically_recalculates_total_price(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Edit Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $packaging = \App\Models\Packaging::create([
            'tipe' => 'Pouch Stand',
            'nama_kemasan' => 'Pouch 250g Edit',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2000,
            'stok_pcs' => 100,
        ]);
        $this->addProductPrice($user, $roastedBean, $packaging, 30000);
        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 4,
        ]);

        $order = PesananKeluar::create([
            'user_id' => $user->id,
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'nama_pesanan' => 'Customer Before Edit',
            'jumlah_gram_pesanan' => 500,
            'jumlah_pcs' => 2,
            'harga_jual_pesanan' => 60000, // 2 * 30.000
            'tanggal_pesanan' => '2026-09-10',
            'total_pembayaran' => 60000,
            'status_pembayaran' => 'belum_bayar',
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'belum_bayar',
            'nominal_dp' => 20000,
            'sisa_pembayaran' => 40000,
        ]);

        // Ubah jumlah_pcs dari 2 menjadi 6 (seharusnya total harga jadi 6 * 30.000 = 180.000)
        $response = $this->actingAs($user)->put('/sales/' . $order->id, [
            'customer_name' => 'Customer After Edit',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250',
            'jumlah_pcs' => 6,
            'jumlah_gram_pesanan' => 1500,
            'harga_jual_pesanan' => 999, // Angka sembarang harus diabaikan dan dihitung otomatis
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'belum_bayar',
            'nominal_dp' => 50000,
        ]);

        $response->assertRedirect('/sales?tab=external');

        $this->assertDatabaseHas('pesanan_keluar', [
            'id' => $order->id,
            'nama_pesanan' => 'Customer After Edit',
            'jumlah_pcs' => 6,
            'harga_jual_pesanan' => 180000, // 6 * 30.000
            'total_pembayaran' => 180000,
            'nominal_dp' => 20000,
            'sisa_pembayaran' => 160000, // Edit does not record extra money received
            'status_pembayaran' => 'dp',
        ]);
        $this->assertSame(20000, (int) $order->payments()->sum('nominal'));
    }

    public function test_editing_paid_order_total_does_not_create_cash_receipt(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Paid Order Edit Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
        ]);
        $packaging = \App\Models\Packaging::create([
            'tipe' => 'Pouch Stand',
            'nama_kemasan' => 'Pouch Paid Edit',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2000,
            'stok_pcs' => 100,
        ]);
        $this->addProductPrice($user, $roastedBean, $packaging, 30000);
        $finishedGood = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 10,
        ]);
        $order = PesananKeluar::create([
            'user_id' => $user->id,
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'nama_pesanan' => 'Paid Before Edit',
            'jumlah_gram_pesanan' => 500,
            'jumlah_pcs' => 2,
            'harga_jual_pesanan' => 60000,
            'tanggal_pesanan' => '2026-09-10',
            'total_pembayaran' => 60000,
            'status_pembayaran' => 'lunas',
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
            'nominal_dp' => 0,
            'sisa_pembayaran' => 0,
        ]);
        $order->payments()->create([
            'nominal' => 60000,
            'tanggal_bayar' => '2026-09-10',
            'jenis_pembayaran' => 'lunas',
        ]);

        $this->actingAs($user)->put('/sales/' . $order->id, [
            'customer_name' => 'Paid After Edit',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250-' . $packaging->id,
            'jumlah_pcs' => 3,
            'jumlah_gram_pesanan' => 750,
            'harga_jual_pesanan' => 90000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
            'nominal_dp' => 0,
        ])->assertRedirect('/sales?tab=external');

        $this->assertSame(90000, (int) $order->refresh()->total_pembayaran);
        $this->assertSame(60000, (int) $order->payments()->sum('nominal'));
        $this->assertSame(30000, (int) $order->sisa_pembayaran);
        $this->assertSame('dp', $order->status_pembayaran);
        $this->assertSame(9, (int) $finishedGood->refresh()->stok_pcs);
    }

    public function test_api_dp_equal_to_order_total_is_reported_as_lunas_not_dp(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'API Full DP Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 500,
            'satuan_dasar' => 'gram',
        ]);
        RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-01-01',
        ]);

        $this->actingAs($user)->postJson('/api/v1/pesanan-keluar', [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 100,
            'nama_pesanan' => 'API Fully Paid DP',
            'metode_pembayaran' => 'dp',
            'nominal_dp' => 50000,
        ])->assertCreated()
            ->assertJsonPath('data.status_pembayaran', 'lunas');

        $order = PesananKeluar::where('nama_pesanan', 'API Fully Paid DP')->firstOrFail();
        $this->assertDatabaseHas('pesanan_pembayaran', [
            'pesanan_keluar_id' => $order->id,
            'nominal' => 50000,
            'jenis_pembayaran' => 'lunas',
        ]);
    }

    /**
     * Test that pre-order sale is rejected if finished good stock is insufficient.
     */
    public function test_pre_order_sales_rejected_if_finished_good_stock_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Stock Validation Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $packaging = \App\Models\Packaging::create([
            'tipe' => 'Pouch Stand',
            'nama_kemasan' => 'Pouch 250g Stock',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2000,
            'stok_pcs' => 100,
        ]);

        // Buat produk jadi dengan stok hanya 70 pcs
        \App\Models\FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 70,
        ]);

        // Coba jual 80 pcs saat stok hanya 70 pcs
        $response = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Pembeli Lebih Dari Stok',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250',
            'jumlah_pcs' => 80,
            'jumlah_gram_pesanan' => 20000,
            'harga_jual_pesanan' => 800000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertSessionHasErrors(['jumlah_pcs']);
        $this->assertDatabaseMissing('pesanan_keluar', [
            'nama_pesanan' => 'Pembeli Lebih Dari Stok',
        ]);
    }

    /**
     * Test that pre-order sale is rejected if finished good stock is 0 (kosong).
     */
    public function test_pre_order_sales_rejected_if_finished_good_stock_is_zero(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Zero Stock Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => '2026-05-25',
            'tanggal_expire' => '2026-06-25',
            'sisa_stok' => 0,
        ]);

        $packaging = \App\Models\Packaging::create([
            'tipe' => 'Pouch Stand',
            'nama_kemasan' => 'Pouch 250g Zero',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2000,
            'stok_pcs' => 100,
        ]);

        // Stok 0 Pcs
        \App\Models\FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 0,
        ]);

        $response = $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Pembeli Stok Kosong',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => $roastedBean->id . '-250',
            'jumlah_pcs' => 1,
            'jumlah_gram_pesanan' => 250,
            'harga_jual_pesanan' => 30000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertSessionHasErrors(['jumlah_pcs']);
        $this->assertDatabaseMissing('pesanan_keluar', [
            'nama_pesanan' => 'Pembeli Stok Kosong',
        ]);
    }

    public function test_operator_cannot_edit_or_delete_paid_orders_or_delete_green_bean_stock(): void
    {
        $operator = User::factory()->create(['role' => 'Operator']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'RB Operator Guard',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);
        $order = PesananKeluar::create([
            'user_id' => $operator->id,
            'roasted_bean_id' => $roastedBean->id,
            'nama_pesanan' => 'Paid order',
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 50000,
            'tanggal_pesanan' => now()->toDateString(),
            'total_pembayaran' => 50000,
            'status_pembayaran' => 'lunas',
            'status_pengiriman' => 'Diproses',
            'nominal_dp' => 0,
            'sisa_pembayaran' => 0,
        ]);
        $greenBean = \App\Models\GreenBean::create([
            'nama_biji' => 'Green Bean Operator Guard',
            'asal_kopi' => 'Test',
        ]);
        $stock = \App\Models\GreenBeanStock::create([
            'green_bean_id' => $greenBean->id,
            'stok_gram' => 1000,
            'harga_beli' => 100000,
            'tanggal_beli' => now()->toDateString(),
        ]);

        $this->actingAs($operator)
            ->get('/sales/' . $order->id . '/edit')
            ->assertForbidden();

        $this->actingAs($operator)
            ->delete('/sales/' . $order->id)
            ->assertForbidden();

        $this->actingAs($operator)
            ->delete('/inventory/green-bean/' . $stock->id)
            ->assertForbidden();

        $this->assertDatabaseHas('pesanan_keluar', ['id' => $order->id]);
        $this->assertDatabaseHas('green_bean_stock', ['id' => $stock->id]);
    }

    public function test_cancelling_pre_order_restores_master_and_physical_stock_without_creating_stock(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Backorder Restore',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 500,
            'satuan_dasar' => 'gram',
        ]);
        $physicalStock = RoastedBeanStock::create([
            'roasted_bean_id' => $roastedBean->id,
            'stok_gram' => 500,
            'harga_roasting' => 50000,
            'tanggal_roasting' => '2026-01-01',
        ]);

        $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'Backorder Customer',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1200,
            'harga_jual_pesanan' => 120000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect('/sales?tab=external');

        $order = PesananKeluar::where('nama_pesanan', 'Backorder Customer')->firstOrFail();
        $this->assertSame(-700, (int) $roastedBean->refresh()->total_stok);
        $this->assertSame(0, (int) $physicalStock->refresh()->stok_gram);

        $this->actingAs($user)->delete('/sales/' . $order->id)->assertRedirect();

        $this->assertSame(500, (int) $roastedBean->refresh()->total_stok);
        $this->assertSame(500, (int) $physicalStock->refresh()->stok_gram);
        $this->assertDatabaseMissing('pesanan_keluar', ['id' => $order->id]);
    }

    public function test_cancelling_fifo_order_restores_both_batch_representations_exactly(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'FIFO Green Bean', 'asal_kopi' => 'Test']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'FIFO Restore',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);
        $batchA = $this->createStockBatch($user, $greenBean, $roastedBean, 'FIFO-A', 500, '2026-01-01');
        $batchB = $this->createStockBatch($user, $greenBean, $roastedBean, 'FIFO-B', 500, '2026-01-02');

        $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'FIFO 400 Customer',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 400,
            'harga_jual_pesanan' => 40000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect('/sales?tab=external');

        $stockA = RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)->whereDate('tanggal_roasting', '2026-01-01')->firstOrFail();
        $stockB = RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)->whereDate('tanggal_roasting', '2026-01-02')->firstOrFail();
        $order = PesananKeluar::where('nama_pesanan', 'FIFO 400 Customer')->firstOrFail();

        $this->assertSame(100, (int) $batchA->refresh()->sisa_stok);
        $this->assertSame(500, (int) $batchB->refresh()->sisa_stok);
        $this->assertSame(100, (int) $stockA->refresh()->stok_gram);
        $this->assertSame(500, (int) $stockB->refresh()->stok_gram);

        $this->actingAs($user)
            ->delete('/inventory/roasted-bean/' . $batchA->id)
            ->assertRedirect()
            ->assertSessionHasErrors('error');
        $this->assertDatabaseHas('roasting_batch', ['id' => $batchA->id]);

        $this->actingAs($user)->delete('/sales/' . $order->id)->assertRedirect();
        $this->assertSame(500, (int) $batchA->refresh()->sisa_stok);
        $this->assertSame(500, (int) $batchB->refresh()->sisa_stok);
        $this->assertSame(500, (int) $stockA->refresh()->stok_gram);
        $this->assertSame(500, (int) $stockB->refresh()->stok_gram);
        $this->assertSame(1000, (int) $roastedBean->refresh()->total_stok);
    }

    public function test_cancelling_fifo_order_of_700_grams_restores_exact_500_and_500_gram_batches(): void
    {
        $user = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'FIFO Green Bean 700', 'asal_kopi' => 'Test']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'FIFO Restore 700',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);
        $batchA = $this->createStockBatch($user, $greenBean, $roastedBean, 'FIFO-700-A', 500, '2026-01-01');
        $batchB = $this->createStockBatch($user, $greenBean, $roastedBean, 'FIFO-700-B', 500, '2026-01-02');

        $this->actingAs($user)->post('/sales/store', [
            'customer_name' => 'FIFO 700 Customer',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 700,
            'harga_jual_pesanan' => 70000,
            'status_pengiriman' => 'Menunggu Konfirmasi',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect('/sales?tab=external');

        $stockA = RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)->whereDate('tanggal_roasting', '2026-01-01')->firstOrFail();
        $stockB = RoastedBeanStock::where('roasted_bean_id', $roastedBean->id)->whereDate('tanggal_roasting', '2026-01-02')->firstOrFail();
        $order = PesananKeluar::where('nama_pesanan', 'FIFO 700 Customer')->firstOrFail();

        $this->assertSame(0, (int) $batchA->refresh()->sisa_stok);
        $this->assertSame(300, (int) $batchB->refresh()->sisa_stok);
        $this->assertSame(0, (int) $stockA->refresh()->stok_gram);
        $this->assertSame(300, (int) $stockB->refresh()->stok_gram);

        $this->actingAs($user)->delete('/sales/' . $order->id)->assertRedirect();
        $this->assertSame(500, (int) $batchA->refresh()->sisa_stok);
        $this->assertSame(500, (int) $batchB->refresh()->sisa_stok);
        $this->assertSame(500, (int) $stockA->refresh()->stok_gram);
        $this->assertSame(500, (int) $stockB->refresh()->stok_gram);
        $this->assertSame(1000, (int) $roastedBean->refresh()->total_stok);
    }

    private function createStockBatch(User $user, GreenBean $greenBean, RoastedBean $roastedBean, string $code, int $grams, string $roastedAt): RoastingBatch
    {
        return RoastingBatch::create([
            'kode_batch' => $code,
            'user_id' => $user->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => $grams,
            'berat_mentah_sortasi' => $grams,
            'berat_matang_kotor' => $grams,
            'berat_matang_bersih' => $grams / 1000,
            'sisa_stok' => $grams,
            'persentase_susut' => 0,
            'tanggal_roasting' => $roastedAt,
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 0,
        ]);
    }
}
