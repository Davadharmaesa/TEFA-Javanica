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
        Schema::create('pesanan_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_keluar_id')->constrained('pesanan_keluar')->cascadeOnDelete();
            $table->bigInteger('nominal');
            $table->date('tanggal_bayar');
            $table->string('jenis')->default('dp'); // lunas | dp | cicilan | pelunasan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan_pembayaran');
    }
};
