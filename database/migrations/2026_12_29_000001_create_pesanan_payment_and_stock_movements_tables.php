<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanan_pembayaran')) {
            Schema::create('pesanan_pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_keluar_id')
                    ->constrained('pesanan_keluar')
                    ->cascadeOnDelete();
                $table->unsignedBigInteger('nominal');
                $table->date('tanggal_bayar');
                $table->string('jenis_pembayaran', 20);
                $table->timestamps();
                $table->index(['tanggal_bayar', 'jenis_pembayaran'], 'pesanan_bayar_date_type_idx');
            });
        }

        if (!Schema::hasTable('pesanan_stock_movements')) {
            Schema::create('pesanan_stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_keluar_id')
                    ->constrained('pesanan_keluar')
                    ->cascadeOnDelete();
                $table->foreignId('roasted_bean_stock_id')
                    ->nullable()
                    ->constrained('roasted_bean_stock');
                $table->foreignId('roasting_batch_id')
                    ->nullable()
                    ->constrained('roasting_batch');
                $table->unsignedInteger('jumlah_gram');
                $table->timestamps();
            });
        }

        if (!Schema::hasIndex('pesanan_stock_movements', 'pesanan_stock_order_idx')) {
            Schema::table('pesanan_stock_movements', function (Blueprint $table) {
                $table->index('pesanan_keluar_id', 'pesanan_stock_order_idx');
            });
        }

        DB::table('pesanan_keluar')->orderBy('id')->chunk(200, function ($orders): void {
            foreach ($orders as $order) {
                if (DB::table('pesanan_pembayaran')
                    ->where('pesanan_keluar_id', $order->id)
                    ->exists()) {
                    continue;
                }

                $total = max(0, (int) ($order->total_pembayaran ?? 0));
                $status = strtolower((string) ($order->status_pembayaran ?? ''));
                $paid = $status === 'lunas'
                    ? $total
                    : min($total, max(0, (int) ($order->nominal_dp ?? 0)));

                if ($paid === 0) {
                    continue;
                }

                $orderDate = $order->tanggal_pesanan
                    ?: substr((string) $order->created_at, 0, 10);
                $dpDate = $order->tanggal_bayar_dp ?: $orderDate;

                if ($status === 'lunas') {
                    $dpAmount = min($paid, max(0, (int) ($order->nominal_dp ?? 0)));
                    if ($dpAmount > 0) {
                        DB::table('pesanan_pembayaran')->insert([
                            'pesanan_keluar_id' => $order->id,
                            'nominal' => $dpAmount,
                            'tanggal_bayar' => $dpDate,
                            'jenis_pembayaran' => $dpAmount === $paid ? 'lunas' : 'dp',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    $remaining = $paid - $dpAmount;
                    if ($remaining > 0) {
                        DB::table('pesanan_pembayaran')->insert([
                            'pesanan_keluar_id' => $order->id,
                            'nominal' => $remaining,
                            'tanggal_bayar' => $order->tanggal_pelunasan ?: $dpDate,
                            'jenis_pembayaran' => $dpAmount > 0 ? 'pelunasan' : 'lunas',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    continue;
                }

                DB::table('pesanan_pembayaran')->insert([
                    'pesanan_keluar_id' => $order->id,
                    'nominal' => $paid,
                    'tanggal_bayar' => $dpDate,
                    'jenis_pembayaran' => 'dp',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_stock_movements');
        Schema::dropIfExists('pesanan_pembayaran');
    }
};
