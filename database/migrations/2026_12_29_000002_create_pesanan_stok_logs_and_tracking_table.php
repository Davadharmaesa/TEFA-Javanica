<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pesanan_keluar', function (Blueprint $table) {
            $table->boolean('bulk_stock_tracked')->default(false)->after('tipe_pesanan');
        });

        Schema::create('pesanan_stok_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_keluar_id')->constrained('pesanan_keluar')->cascadeOnDelete();
            $table->foreignId('roasting_batch_id')->nullable()->constrained('roasting_batch')->nullOnDelete();
            $table->foreignId('roasted_bean_stock_id')->nullable()->constrained('roasted_bean_stock')->nullOnDelete();
            $table->integer('gram_diambil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan_stok_logs');

        Schema::table('pesanan_keluar', function (Blueprint $table) {
            $table->dropColumn('bulk_stock_tracked');
        });
    }
};
