<?php

namespace Tests\Feature;

use App\Models\FinishedGood;
use App\Models\GreenBean;
use App\Models\HppCalculation;
use App\Models\Packaging;
use App\Models\PesananKeluar;
use App\Models\RoastedBean;
use App\Models\RoastingBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreOrderSalesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-SLS-001: Pencatatan pre-order berhasil dengan jumlah pesanan valid
     */
    public function test_pencatatan_pre_order_berhasil_dengan_jumlah_pesanan_valid(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Arabika Aceh Gayo',
            'asal_kopi' => 'Aceh',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica 250gr',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
        ]);

        // Batch 1 (FIFO batch lama): 2.500 g
        $batchOld = RoastingBatch::create([
            'kode_batch' => 'BATCH-SLS-001A',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 3.0,
            'berat_mentah_sortasi' => 2.9,
            'berat_matang_kotor' => 2.6,
            'berat_matang_bersih' => 2.5,
            'sisa_stok' => 2500,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => '2026-05-01',
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 250000,
        ]);

        // Batch 2 (Batch baru): 2.500 g
        $batchNew = RoastingBatch::create([
            'kode_batch' => 'BATCH-SLS-001B',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 3.0,
            'berat_mentah_sortasi' => 2.9,
            'berat_matang_kotor' => 2.6,
            'berat_matang_bersih' => 2.5,
            'sisa_stok' => 2500,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => '2026-05-10',
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 250000,
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Standing Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 3500,
            'stok_pcs' => 100,
        ]);

        $finishedGood = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 20,
        ]);

        // Tetapkan kalkulasi HPP dengan harga jual final Rp 25.000 / pcs
        HppCalculation::create([
            'roasting_batch_id' => $batchOld->id,
            'packaging_id' => $packaging->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 100000,
            'biaya_listrik' => 10000,
            'biaya_penyusutan' => 5000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 35000,
            'total_hpp' => 165000,
            'harga_jual_final' => 25000,
        ]);

        // Transaksi Pre-Order: Nama: Budi, Produk: Arabica 250gr, Qty: 15 pcs (3.750 g), Lunas
        $response = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Budi',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-250",
            'jumlah_pcs' => 15,
            'jumlah_gram_pesanan' => 3750,
            'harga_jual_pesanan' => 375000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
            'tipe_pesanan' => 'eksternal',
        ]);

        $response->assertRedirect(route('sales.index', ['tab' => 'external']));

        // Verifikasi pesanan tersimpan di database
        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Budi',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_pcs' => 15,
            'jumlah_gram_pesanan' => 3750,
            'total_pembayaran' => 375000,
            'status_pembayaran' => 'lunas',
        ]);

        // Verifikasi tidak terjadi double deduction pada stok batch curah
        // (stok curah hanya dipotong saat pengemasan, bukan saat penjualan kemasan jadi)
        $batchOld->refresh();
        $this->assertEquals(2.5, (float) $batchOld->berat_matang_bersih);

        $batchNew->refresh();
        $this->assertEquals(2.5, (float) $batchNew->berat_matang_bersih);

        // Verifikasi stok fisik finished goods berkurang (20 - 15 = 5 pcs)
        $finishedGood->refresh();
        $this->assertEquals(5, $finishedGood->stok_pcs);
    }

    /**
     * TC-SLS-002: Sistem menolak submit saat jumlah pesanan bernilai minus atau 0
     */
    public function test_sistem_menolak_submit_saat_jumlah_pesanan_bernilai_minus_atau_nol(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Robusta Dampit',
            'asal_kopi' => 'Malang',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Robusta Dampit',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 2000,
            'satuan_dasar' => 'gram',
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 2000,
            'stok_pcs' => 50,
        ]);

        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 10,
        ]);

        // Submit dengan Qty minus (-5 pcs)
        $response = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Doni',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200",
            'jumlah_pcs' => -5,
            'jumlah_gram_pesanan' => -1000,
            'harga_jual_pesanan' => 100000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertSessionHasErrors(['jumlah_pcs', 'jumlah_gram_pesanan']);

        // Pastikan tidak ada data yang tersimpan
        $this->assertDatabaseMissing('pesanan_keluar', [
            'nama_pesanan' => 'Doni',
        ]);
    }

    /**
     * TC-SLS-003: Pengujian batas bawah kuantitas pesanan (0 vs 1)
     */
    public function test_pengujian_batas_bawah_kuantitas_pesanan_nol_vs_satu(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Toraja',
            'asal_kopi' => 'Sulawesi',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Toraja Kalosi',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-SLS-003',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 1.2,
            'berat_mentah_sortasi' => 1.1,
            'berat_matang_kotor' => 1.05,
            'berat_matang_bersih' => 1.0,
            'sisa_stok' => 1000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 100000,
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 2500,
            'stok_pcs' => 10,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $packaging->id,
            'hasil_kemasan_pcs' => 4,
            'biaya_bahan_baku' => 100000,
            'biaya_listrik' => 0,
            'biaya_penyusutan' => 0,
            'biaya_gaji' => 0,
            'biaya_kemasan' => 10000,
            'total_hpp' => 110000,
            'harga_jual_final' => 35000,
        ]);

        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 10,
        ]);

        // Uji A: Qty = 0 (harus ditolak validasi min:1)
        $responseA = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Siti',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-250",
            'jumlah_pcs' => 0,
            'jumlah_gram_pesanan' => 0,
            'harga_jual_pesanan' => 0,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ]);

        $responseA->assertSessionHasErrors(['jumlah_pcs', 'jumlah_gram_pesanan']);

        // Uji B: Qty = 1 (berhasil diproses dan memotong stok FIFO)
        $responseB = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Siti Sukses',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-250",
            'jumlah_pcs' => 1,
            'jumlah_gram_pesanan' => 250,
            'harga_jual_pesanan' => 35000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ]);

        $responseB->assertRedirect(route('sales.index', ['tab' => 'external']));

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Siti Sukses',
            'jumlah_pcs' => 1,
            'jumlah_gram_pesanan' => 250,
        ]);
    }

    /**
     * TC-SLS-004: Notifikasi peringatan jual rugi saat harga jual di bawah HPP
     */
    public function test_notifikasi_peringatan_jual_rugi_saat_harga_jual_di_bawah_hpp(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Arabika Java',
            'asal_kopi' => 'Jawa Barat',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Java Premium',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 2000,
            'satuan_dasar' => 'gram',
        ]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-SLS-004',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 2.5,
            'berat_mentah_sortasi' => 2.4,
            'berat_matang_kotor' => 2.1,
            'berat_matang_bersih' => 2.0,
            'sisa_stok' => 2000,
            'persentase_susut' => 20.0,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 200000,
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 3000,
            'stok_pcs' => 50,
        ]);

        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 8,
        ]);

        // Simpan data HPP dengan HPP per pcs = Rp 50.000 (total_hpp 400.000 / 8 pcs)
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $packaging->id,
            'hasil_kemasan_pcs' => 8,
            'biaya_bahan_baku' => 200000,
            'biaya_listrik' => 15000,
            'biaya_penyusutan' => 10000,
            'biaya_gaji' => 25000,
            'biaya_kemasan' => 150000,
            'total_hpp' => 400000,
            'harga_jual_final' => 60000,
        ]);

        // Akses halaman pembuatan penjualan (/sales/create)
        $response = $this->actingAs($pic)->get('/sales/create');

        $response->assertStatus(200);

        // Verifikasi bahwa antarmuka form memuat indikator peringatan jual rugi
        $response->assertSee('Peringatan Jual Rugi: Total HPP/Modal adalah', false);
        $response->assertSee('PERINGATAN KERUGIAN!', false);
        $response->assertSee('Apakah Anda YAKIN ingin tetap memproses transaksi ini dan menjual rugi?', false);

        // Verifikasi data finished goods yang dikirim ke view memiliki hpp_per_pcs Rp 50.000
        $finishedGoods = $response->viewData('finishedGoods');
        $item = $finishedGoods->firstWhere('roasted_bean_id', $roastedBean->id);
        $this->assertNotNull($item);
        $this->assertEquals(50000, $item['hpp_per_pcs']);
    }

    /**
     * TC-SLS-005: Sinkronisasi pemotongan fisik stok barang jadi
     */
    public function test_sinkronisasi_pemotongan_fisik_stok_barang_jadi(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Arabika Sindoro',
            'asal_kopi' => 'Jawa Tengah',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Kopi Arabica 250g',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 5000,
            'satuan_dasar' => 'gram',
        ]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-SLS-005',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 6.0,
            'berat_mentah_sortasi' => 5.8,
            'berat_matang_kotor' => 5.2,
            'berat_matang_bersih' => 5.0,
            'sisa_stok' => 5000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 500000,
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 3000,
            'stok_pcs' => 50,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $packaging->id,
            'hasil_kemasan_pcs' => 20,
            'biaya_bahan_baku' => 500000,
            'biaya_listrik' => 0,
            'biaya_penyusutan' => 0,
            'biaya_gaji' => 0,
            'biaya_kemasan' => 0,
            'total_hpp' => 500000,
            'harga_jual_final' => 30000,
        ]);

        // Precondition: Terdapat stok Kopi Arabica 250g sebanyak 20 pcs
        $finishedGood = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 20,
        ]);

        // Input penjualan sebanyak 5 pcs (1.250 g)
        $response = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Ahmad',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-250",
            'jumlah_pcs' => 5,
            'jumlah_gram_pesanan' => 1250,
            'harga_jual_pesanan' => 150000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertRedirect(route('sales.index', ['tab' => 'external']));

        // Verifikasi stok fisik Finished Good otomatis berkurang dari 20 menjadi 15 pcs
        $finishedGood->refresh();
        $this->assertEquals(15, $finishedGood->stok_pcs);

        $this->assertDatabaseHas('finished_goods', [
            'id' => $finishedGood->id,
            'stok_pcs' => 15,
        ]);
    }

    /**
     * TC-SLS-006: Penolakan pesanan saat kebutuhan gramasi kopi melebihi total stok gudang
     */
    public function test_penolakan_pesanan_saat_kebutuhan_kopi_melebihi_stok_gudang(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $greenBean = GreenBean::create([
            'nama_biji' => 'GB Arabika Ijen',
            'asal_kopi' => 'Jawa Timur',
        ]);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Kopi Arabica Ijen 250g',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000,
            'satuan_dasar' => 'gram',
        ]);

        $packaging = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch 250g',
            'kapasitas_gram' => 250,
            'harga_satuan' => 3000,
            'stok_pcs' => 50,
        ]);

        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $packaging->id,
            'stok_pcs' => 4,
        ]);

        // Input pesanan butuh 2.500 g (10 pcs @ 250g), sedangkan stok hanya 1.000 g
        $response = $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Budi Lebih',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-250",
            'jumlah_pcs' => 10,
            'jumlah_gram_pesanan' => 2500,
            'harga_jual_pesanan' => 300000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ]);

        $response->assertSessionHasErrors();
    }

    /**
     * TC-SLS-007: Transisi pembaruan status pengiriman pesanan (Diproses -> Dikirim -> Selesai)
     */
    public function test_transisi_pembaruan_status_pengiriman_pesanan(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabica Gayo',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 2000,
            'satuan_dasar' => 'gram',
        ]);

        $order = PesananKeluar::create([
            'user_id' => $pic->id,
            'nama_pesanan' => 'Pelanggan Cafe Transisi',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_pcs' => 2,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 60000,
            'total_pembayaran' => 60000,
            'status_pembayaran' => 'lunas',
            'status_pengiriman' => 'Diproses',
            'tanggal_pesanan' => now()->toDateString(),
        ]);

        // 1. Update ke Dikirim
        $response1 = $this->actingAs($pic)->patch("/sales/{$order->id}/status", [
            'status_pengiriman' => 'Dikirim',
        ]);
        $response1->assertRedirect();
        $order->refresh();
        $this->assertEquals('Dikirim', $order->status_pengiriman);

        // 2. Update ke Selesai
        $response2 = $this->actingAs($pic)->patch("/sales/{$order->id}/status", [
            'status_pengiriman' => 'Selesai',
        ]);
        $response2->assertRedirect();
        $order->refresh();
        $this->assertEquals('Selesai', $order->status_pengiriman);
    }

    /**
     * TC-SLS-008: Pembatalan (Cancel) pesanan dan rollback pengembalian saldo stok fisik
     */
    public function test_pembatalan_pesanan_dan_rollback_pengembalian_saldo_stok_fisik(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);

        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Kopi Rollback Test',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 1000, // Misal stok sekarang 1000g setelah dipotong 500g
            'satuan_dasar' => 'gram',
        ]);

        $order = PesananKeluar::create([
            'user_id' => $pic->id,
            'nama_pesanan' => 'Pelanggan Batal',
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_pcs' => 2,
            'jumlah_gram_pesanan' => 500,
            'harga_jual_pesanan' => 50000,
            'total_pembayaran' => 50000,
            'status_pembayaran' => 'lunas',
            'status_pengiriman' => 'Diproses',
            'tanggal_pesanan' => now()->toDateString(),
        ]);

        // Hapus/batalkan pesanan
        $response = $this->actingAs($pic)->delete("/sales/{$order->id}");
        $response->assertRedirect();

        // Verifikasi stok roasted bean dikembalikan bertambah 500g (1000 + 500 = 1500g)
        $roastedBean->refresh();
        $this->assertEquals(1500, $roastedBean->total_stok);

        // Verifikasi record pesanan dihapus
        $this->assertDatabaseMissing('pesanan_keluar', [
            'id' => $order->id,
        ]);
    }

    public function test_sales_create_hides_products_without_hpp_and_shows_status_pesanan_label(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Arabika Ijen', 'asal_kopi' => 'Bondowoso']);
        $roastedBean = RoastedBean::create(['nama_kopi' => 'Arabika Ijen', 'bentuk_akhir' => 'Biji Utuh', 'total_stok' => 5000]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-STR-01',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 6.0,
            'berat_mentah_sortasi' => 5.8,
            'berat_matang_kotor' => 5.2,
            'berat_matang_bersih' => 5.0,
            'sisa_stok' => 5000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 500000,
        ]);

        $pouchWithHpp = Packaging::create(['tipe' => 'Pouch', 'nama_kemasan' => 'Pouch 200g HPP', 'kapasitas_gram' => 200, 'harga_satuan' => 1500, 'stok_pcs' => 50]);
        $pouchNoHpp = Packaging::create(['tipe' => 'Pouch', 'nama_kemasan' => 'Pouch 500g Tanpa HPP', 'kapasitas_gram' => 500, 'harga_satuan' => 2500, 'stok_pcs' => 50]);

        FinishedGood::create(['roasted_bean_id' => $roastedBean->id, 'packaging_id' => $pouchWithHpp->id, 'stok_pcs' => 10]);
        FinishedGood::create(['roasted_bean_id' => $roastedBean->id, 'packaging_id' => $pouchNoHpp->id, 'stok_pcs' => 10]);

        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouchWithHpp->id,
            'hasil_kemasan_pcs' => 25,
            'biaya_bahan_baku' => 500000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 37500,
            'total_hpp' => 556000,
            'harga_jual_final' => 35000,
        ]);

        $response = $this->actingAs($pic)->get('/sales/create');
        $response->assertStatus(200);
        $response->assertSee('Status Pesanan');
        $response->assertDontSee('Status Pengiriman');

        $goods = $response->viewData('finishedGoods');
        $names = $goods->pluck('nama')->toArray();
        $this->assertContains('Arabika Ijen - Pouch 200g HPP', $names);
        $this->assertNotContains('Arabika Ijen - Pouch 500g Tanpa HPP', $names);
    }

    public function test_packaged_order_cancel_restores_finished_good_only_and_hides_zero_stock(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Test Kemasan', 'asal_kopi' => 'Bali']);
        $roastedBean = RoastedBean::create(['nama_kopi' => 'Kopi Kemasan', 'bentuk_akhir' => 'Biji Utuh', 'total_stok' => 0]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'BATCH-FG-01',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 8.0,
            'waktu_development' => 90,
            'durasi_pre_heating' => 5,
            'suhu' => 205,
            'berat_mentah_gudang' => 5.0,
            'berat_mentah_sortasi' => 4.8,
            'berat_matang_kotor' => 4.2,
            'berat_matang_bersih' => 0,
            'sisa_stok' => 0,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
            'biaya_bahan_baku' => 400000,
        ]);

        $pouch = Packaging::create(['tipe' => 'Pouch', 'nama_kemasan' => 'Pouch 200g', 'kapasitas_gram' => 200, 'harga_satuan' => 1500, 'stok_pcs' => 50]);
        $pouchEmpty = Packaging::create(['tipe' => 'Pouch', 'nama_kemasan' => 'Pouch 500g Kosong', 'kapasitas_gram' => 500, 'harga_satuan' => 2500, 'stok_pcs' => 50]);

        $fg = FinishedGood::create(['roasted_bean_id' => $roastedBean->id, 'packaging_id' => $pouch->id, 'stok_pcs' => 20]);
        FinishedGood::create(['roasted_bean_id' => $roastedBean->id, 'packaging_id' => $pouchEmpty->id, 'stok_pcs' => 0]);

        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouch->id,
            'hasil_kemasan_pcs' => 20,
            'biaya_bahan_baku' => 400000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 30000,
            'total_hpp' => 448500,
            'harga_jual_final' => 35000,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouchEmpty->id,
            'hasil_kemasan_pcs' => 8,
            'biaya_bahan_baku' => 400000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 20000,
            'total_hpp' => 438500,
            'harga_jual_final' => 75000,
        ]);

        // Zero-stock finished good should not be offered in /sales/create
        $createRes = $this->actingAs($pic)->get('/sales/create');
        $names = $createRes->viewData('finishedGoods')->pluck('nama')->toArray();
        $this->assertContains('Kopi Kemasan - Pouch 200g', $names);
        $this->assertNotContains('Kopi Kemasan - Pouch 500g Kosong', $names);

        // Store 5 pcs order -> FinishedGood 20 -> 15, RoastedBean stays 0 (not -1000)
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Cafe Tanpa Minus',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200",
            'jumlah_pcs' => 5,
            'jumlah_gram_pesanan' => 1000,
            'harga_jual_pesanan' => 175000,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertEquals(15, $fg->fresh()->stok_pcs);
        $this->assertEquals(0, $roastedBean->fresh()->total_stok);

        // Cancel order -> FinishedGood restores to 20, RoastedBean still stays 0
        $order = PesananKeluar::where('nama_pesanan', 'Cafe Tanpa Minus')->firstOrFail();
        $this->actingAs($pic)->delete("/sales/{$order->id}")->assertRedirect();

        $this->assertEquals(20, $fg->fresh()->stok_pcs);
        $this->assertEquals(0, $roastedBean->fresh()->total_stok);
    }

    public function test_same_gram_capacity_packagings_resolve_distinct_pricing_and_stock(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Kembar', 'asal_kopi' => 'Ijen']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika Kembar',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);

        $batch1 = RoastingBatch::create([
            'kode_batch' => 'RST-KEMBAR-1',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 3,
            'berat_mentah_sortasi' => 3,
            'berat_matang_kotor' => 2.5,
            'berat_matang_bersih' => 2.5,
            'sisa_stok' => 0,
            'biaya_bahan_baku' => 300000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);
        $batch2 = RoastingBatch::create([
            'kode_batch' => 'RST-KEMBAR-2',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 3,
            'berat_mentah_sortasi' => 3,
            'berat_matang_kotor' => 2.5,
            'berat_matang_bersih' => 2.5,
            'sisa_stok' => 0,
            'biaya_bahan_baku' => 300000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);

        $pouchPutih = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Putih 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 1000,
            'stok_pcs' => 50,
        ]);
        $pouchHitam = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Hitam Doff 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 2500,
            'stok_pcs' => 50,
        ]);

        $fgPutih = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouchPutih->id,
            'stok_pcs' => 10,
        ]);
        $fgHitam = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouchHitam->id,
            'stok_pcs' => 10,
        ]);

        HppCalculation::create([
            'roasting_batch_id' => $batch1->id,
            'packaging_id' => $pouchPutih->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 100000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 10000,
            'total_hpp' => 128500,
            'harga_jual_final' => 20000,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch2->id,
            'packaging_id' => $pouchHitam->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 100000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 25000,
            'total_hpp' => 143500,
            'harga_jual_final' => 30000,
        ]);

        // Select specifically Pouch Hitam Doff 200g using 3-part key
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Pembeli Pouch Hitam',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200-{$pouchHitam->id}",
            'jumlah_pcs' => 3,
            'jumlah_gram_pesanan' => 600,
            'harga_jual_pesanan' => 1,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Pembeli Pouch Hitam',
            'packaging_id' => $pouchHitam->id,
            'total_pembayaran' => 90000,
        ]);

        $this->assertEquals(7, $fgHitam->fresh()->stok_pcs);
        $this->assertEquals(10, $fgPutih->fresh()->stok_pcs);
    }

    public function test_cashier_bulk_sale_syncs_batch_sisa_stok_so_packaging_does_not_resurrect_stock(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Sync', 'asal_kopi' => 'Gayo']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Gayo Bulk & Pack',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 2000,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);

        $batch = RoastingBatch::create([
            'kode_batch' => 'RST-SYNC-1',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 2.5,
            'berat_mentah_sortasi' => 2.4,
            'berat_matang_kotor' => 2.1,
            'berat_matang_bersih' => 2.0,
            'sisa_stok' => 2000,
            'biaya_bahan_baku' => 200000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);

        $pouch = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Sync 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 1000,
            'stok_pcs' => 20,
        ]);

        // 1. Jual curah 1000g via kasir
        $this->actingAs($pic)->postJson('/internal-api/sales/cashier', [
            'roasted_bean_id' => $roastedBean->id,
            'jumlah_gram_pesanan' => 1000,
            'harga_jual_pesanan' => 100,
            'nama_pesanan' => 'Jual Curah 1kg',
        ])->assertStatus(200);

        $batch->refresh();
        $roastedBean->refresh();
        $this->assertEquals(1000, $batch->sisa_stok);
        $this->assertEquals(1.0, (float) $batch->berat_matang_bersih);
        $this->assertEquals(1000, $roastedBean->total_stok);

        // 2. Kemas 600g (3 x 200g) -> sisa batch & total_stok harus jadi 400g (bukan 1400g ghost stock)
        $this->actingAs($pic)->postJson('/internal-api/pengemasan/process', [
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouch->id,
            'jumlah_stok_digunakan_gram' => 600,
        ])->assertStatus(200);

        $this->assertEquals(400, $batch->fresh()->sisa_stok);
        $this->assertEquals(400, $roastedBean->fresh()->total_stok);
    }

    public function test_finished_good_stock_is_not_deducted_when_order_creation_fails(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Rollback', 'asal_kopi' => 'Bali']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Kintamani Rollback',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);
        $batch = RoastingBatch::create([
            'kode_batch' => 'RST-RB-1',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 2.5,
            'berat_mentah_sortasi' => 2.4,
            'berat_matang_kotor' => 2.1,
            'berat_matang_bersih' => 2.0,
            'sisa_stok' => 0,
            'biaya_bahan_baku' => 200000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);
        $pouch = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Rollback 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 1500,
            'stok_pcs' => 50,
        ]);
        $fg = FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouch->id,
            'stok_pcs' => 12,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouch->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 150000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 15000,
            'total_hpp' => 183500,
            'harga_jual_final' => 30000,
        ]);

        PesananKeluar::creating(function ($order) {
            if ($order->nama_pesanan === 'Trigger Rollback') {
                throw new \RuntimeException('Simulated DB error');
            }
        });

        try {
            $response = $this->actingAs($pic)->post('/sales/store', [
                'customer_name' => 'Trigger Rollback',
                'roasted_bean_id' => $roastedBean->id,
                'finished_good_id' => "{$roastedBean->id}-200-{$pouch->id}",
                'jumlah_pcs' => 4,
                'jumlah_gram_pesanan' => 800,
                'harga_jual_pesanan' => 120000,
                'status_pengiriman' => 'Diproses',
                'metode_pembayaran' => 'lunas',
            ]);

            $response->assertSessionHasErrors('error');
            $this->assertEquals(12, $fg->fresh()->stok_pcs);
        } finally {
            PesananKeluar::flushEventListeners();
        }
    }

    public function test_only_pic_can_override_selling_price_while_operator_uses_standard_hpp_price(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $operator = User::factory()->create(['role' => 'Operator']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Diskon', 'asal_kopi' => 'Ijen']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika Diskon',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);
        $batch = RoastingBatch::create([
            'kode_batch' => 'RST-DISC-1',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 2.5,
            'berat_mentah_sortasi' => 2.4,
            'berat_matang_kotor' => 2.1,
            'berat_matang_bersih' => 2.0,
            'sisa_stok' => 0,
            'biaya_bahan_baku' => 200000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);
        $pouch = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Diskon 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 1500,
            'stok_pcs' => 50,
        ]);
        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouch->id,
            'stok_pcs' => 20,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouch->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 150000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 15000,
            'total_hpp' => 183500,
            'harga_jual_final' => 30000,
        ]);

        // 1. Operator mencoba mengirim is_custom_price=1 dan harga murah -> harus tetap dipaksa ke 2 * 30.000 = 60.000
        $this->actingAs($operator)->post('/sales/store', [
            'customer_name' => 'Order Operator',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200-{$pouch->id}",
            'jumlah_pcs' => 2,
            'jumlah_gram_pesanan' => 400,
            'harga_jual_pesanan' => 10000,
            'is_custom_price' => 1,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Order Operator',
            'harga_jual_pesanan' => 60000,
            'total_pembayaran' => 60000,
        ]);

        // 2. PIC memberi diskon / jual di bawah standar -> harga custom 35.000 disimpan
        $this->actingAs($pic)->post('/sales/store', [
            'customer_name' => 'Order Diskon PIC',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200-{$pouch->id}",
            'jumlah_pcs' => 2,
            'jumlah_gram_pesanan' => 400,
            'harga_jual_pesanan' => 35000,
            'is_custom_price' => 1,
            'status_pengiriman' => 'Diproses',
            'metode_pembayaran' => 'lunas',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Order Diskon PIC',
            'harga_jual_pesanan' => 35000,
            'total_pembayaran' => 35000,
        ]);
    }

    public function test_order_status_and_pickup_stay_synchronized_and_operator_can_advance_paid_order(): void
    {
        $pic = User::factory()->create(['role' => 'PIC']);
        $operator = User::factory()->create(['role' => 'Operator']);
        $greenBean = GreenBean::create(['nama_biji' => 'GB Status', 'asal_kopi' => 'Ijen']);
        $roastedBean = RoastedBean::create([
            'nama_kopi' => 'Arabika Status',
            'bentuk_akhir' => 'Biji Utuh',
            'total_stok' => 0,
            'satuan_dasar' => 'gram',
            'tanggal_roasting' => now()->toDateString(),
            'tanggal_expire' => now()->addDays(30)->toDateString(),
            'sisa_stok' => 0,
        ]);
        $batch = RoastingBatch::create([
            'kode_batch' => 'RST-STAT-1',
            'user_id' => $pic->id,
            'green_bean_id' => $greenBean->id,
            'roasted_bean_id' => $roastedBean->id,
            'profil_sangrai' => 'Medium',
            'durasi_roasting' => 12,
            'waktu_first_crack' => 9,
            'waktu_development' => 60,
            'durasi_pre_heating' => 5,
            'berat_mentah_gudang' => 2.5,
            'berat_mentah_sortasi' => 2.4,
            'berat_matang_kotor' => 2.1,
            'berat_matang_bersih' => 2.0,
            'sisa_stok' => 0,
            'biaya_bahan_baku' => 200000,
            'persentase_susut' => 16.67,
            'tanggal_roasting' => now()->toDateString(),
            'status_batch' => 'completed',
        ]);
        $pouch = Packaging::create([
            'tipe' => 'Pouch',
            'nama_kemasan' => 'Pouch Status 200g',
            'kapasitas_gram' => 200,
            'harga_satuan' => 1500,
            'stok_pcs' => 50,
        ]);
        FinishedGood::create([
            'roasted_bean_id' => $roastedBean->id,
            'packaging_id' => $pouch->id,
            'stok_pcs' => 20,
        ]);
        HppCalculation::create([
            'roasting_batch_id' => $batch->id,
            'packaging_id' => $pouch->id,
            'hasil_kemasan_pcs' => 10,
            'biaya_bahan_baku' => 150000,
            'biaya_listrik' => 1500,
            'biaya_penyusutan' => 2000,
            'biaya_gaji' => 15000,
            'biaya_kemasan' => 15000,
            'total_hpp' => 183500,
            'harga_jual_final' => 30000,
        ]);

        // Conflicting input ("Siap Diambil" + "Sudah Diambil") normalizes to "Selesai" + "Sudah Diambil"
        $this->actingAs($operator)->post('/sales/store', [
            'customer_name' => 'Order Sinkron',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200-{$pouch->id}",
            'jumlah_pcs' => 1,
            'jumlah_gram_pesanan' => 200,
            'harga_jual_pesanan' => 30000,
            'status_pengiriman' => 'Siap Diambil',
            'status_pengambilan' => 'Sudah Diambil',
            'metode_pembayaran' => 'lunas',
            'tipe_pesanan' => 'internal',
        ])->assertRedirect();

        $this->assertDatabaseHas('pesanan_keluar', [
            'nama_pesanan' => 'Order Sinkron',
            'status_pengiriman' => 'Selesai',
            'status_pengambilan' => 'Sudah Diambil',
        ]);

        // Lunas + Diproses order can be advanced by Operator via quick action route
        $this->actingAs($operator)->post('/sales/store', [
            'customer_name' => 'Order Lunas Proses',
            'roasted_bean_id' => $roastedBean->id,
            'finished_good_id' => "{$roastedBean->id}-200-{$pouch->id}",
            'jumlah_pcs' => 1,
            'jumlah_gram_pesanan' => 200,
            'harga_jual_pesanan' => 30000,
            'status_pengiriman' => 'Diproses',
            'status_pengambilan' => 'Belum Diambil',
            'metode_pembayaran' => 'lunas',
            'tipe_pesanan' => 'internal',
        ])->assertRedirect();

        $order = PesananKeluar::where('nama_pesanan', 'Order Lunas Proses')->firstOrFail();

        $indexRes = $this->actingAs($operator)->get('/sales?tab=internal');
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Siap Diambil');

        $this->actingAs($operator)->patch("/sales/{$order->id}/status", [
            'status_pengiriman' => 'Selesai',
            'status_pengambilan' => 'Sudah Diambil',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals('Selesai', $order->status_pengiriman);
        $this->assertEquals('Sudah Diambil', $order->status_pengambilan);
    }
}
