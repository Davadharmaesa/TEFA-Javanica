@extends('layouts.app')

@section('title', 'Pre-Order Baru - TEFA Javanica')

@section('content')
<div class="space-y-6 pb-12" x-data="preOrderForm">
    
    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-muted-foreground hover:text-primary transition-colors bg-card border border-border/40 rounded-xl px-4 py-2 shadow-sm hover:shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali ke Daftar Penjualan
        </a>
    </div>

    <!-- Header Title -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-border pb-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="flex h-3 w-3 relative">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-secondary"></span>
                </span>
                <span class="text-xs font-mono font-bold text-secondary uppercase tracking-widest">Sistem Online</span>
            </div>
            <h1 class="text-3xl font-heading font-black text-primary tracking-tight">Catat Pre-Order Baru</h1>
            <p class="text-muted-foreground font-sans text-sm mt-1">
                Catat pesanan baru produk jadi (Finished Goods) yang sudah siap jual berdasarkan HPP produk.
            </p>
        </div>
        <div class="text-right">
            <p class="text-2xl font-mono font-black text-primary" x-text="currentTime"></p>
            <p class="text-xs font-bold text-muted-foreground uppercase tracking-widest" x-text="currentDate"></p>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-red-500/10 border border-red-500/20 text-red-600 rounded-xl font-bold text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Workspace -->
    <form action="{{ route('sales.store') }}" method="POST" @submit.prevent="submitForm" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        
        <!-- KIRI: Detail Pesanan (Spans 8 cols) -->
        <div class="lg:col-span-8 bg-card border border-border shadow-sm rounded-2xl p-6 space-y-6">
            <h3 class="text-sm font-bold text-primary uppercase tracking-widest flex items-center gap-2 border-b border-border/30 pb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Detail Produk & Pelanggan
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <!-- Nama Pelanggan -->
                <div class="space-y-1.5 md:col-span-2">
                    <label for="customer_name" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Nama Pelanggan</label>
                    <input type="text" name="customer_name" id="customer_name" required value="{{ old('customer_name') }}" placeholder="Contoh: Cafe Senja / Bapak Budi (Dosen)" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all">
                </div>

                <!-- Tipe Pesanan -->
                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Tipe Pesanan</label>
                    <div class="grid grid-cols-2 gap-1 bg-muted/40 p-1 rounded-xl border border-border/50 max-w-xs">
                        <button type="button" @click="tipePesanan = 'internal'" :class="tipePesanan === 'internal' ? 'bg-[#526B42] text-white shadow-sm' : 'text-muted-foreground hover:bg-muted/30'" class="py-2.5 text-xs font-black rounded-lg transition-all uppercase tracking-wider flex items-center justify-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            Internal
                        </button>
                        <button type="button" @click="tipePesanan = 'eksternal'" :class="tipePesanan === 'eksternal' ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/30'" class="py-2.5 text-xs font-black rounded-lg transition-all uppercase tracking-wider flex items-center justify-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            Eksternal
                        </button>
                    </div>
                    <input type="hidden" name="tipe_pesanan" :value="tipePesanan">
                    <div class="flex items-center gap-2 text-[11px] text-muted-foreground bg-[#526B42]/5 px-3 py-2 rounded-xl border border-[#526B42]/10 max-w-md mt-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-secondary shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                        <span><strong>Internal</strong>: warga kampus/dosen. <strong>Eksternal</strong>: pelanggan umum/kafe.</span>
                    </div>
                </div>

                @if($finishedGoods->isEmpty())
                <div class="md:col-span-2 p-4 bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-200 rounded-xl text-xs font-bold flex items-start gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        <p class="uppercase tracking-wider font-black">Belum Ada Produk Siap Jual</p>
                        <p class="font-medium mt-0.5 leading-relaxed">Produk baru dapat dijual setelah proses pengemasan selesai dan <strong>PIC menetapkan Harga Jual Final di menu Kalkulator HPP</strong>.</p>
                    </div>
                </div>
                @endif

                <!-- Dropdown Produk Jadi (Finished Goods) -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center min-h-[20px]">
                        <label for="finished_good_id" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Produk Jadi (Kopi & Kemasan)</label>
                    </div>
                    <select id="finished_good_id" name="finished_good_id" required x-model="selectedGoodId" @change="updateSelectedGood" class="w-full h-12 bg-background border border-border/60 rounded-xl px-4 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                        <option value="" disabled selected> Pilih Produk Jadi ...</option>
                        @foreach($finishedGoods as $good)
                            @php($fgKey = $good['roasted_bean_id'] . '-' . $good['berat_gram'] . '-' . ($good['packaging_id'] ?? ''))
                            <option value="{{ $fgKey }}" {{ old('finished_good_id') == $fgKey ? 'selected' : '' }}>
                                {{ $good['nama'] }} (Stok: {{ $good['stok_pcs'] }} Pcs{{ $good['stok_pcs'] <= 0 ? ' - HABIS' : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- QTY Pcs -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center min-h-[20px] gap-2">
                        <label for="jumlah_pcs" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Jumlah Pesanan (Pcs)</label>
                        <template x-if="selectedGood">
                            <span class="text-xs font-bold whitespace-nowrap" :class="selectedGood.stok_pcs > 0 ? 'text-[#526B42]' : 'text-red-500 font-black'">
                                Stok Tersedia: <span x-text="selectedGood.stok_pcs"></span> Pcs
                            </span>
                        </template>
                    </div>
                    <input type="text" inputmode="numeric" pattern="[0-9]+" id="jumlah_pcs" name="jumlah_pcs" required 
                           x-model.number="quantityPcs" 
                           @input="quantityPcs = parseInt($event.target.value.replace(/[^0-9]/g, ''), 10) || null; calculatePrices()" 
                           @wheel.prevent placeholder="Contoh: 12" 
                           :class="isStockInsufficient ? 'border-red-500 focus:ring-red-500/50 bg-red-500/5' : 'border-border/60 focus:ring-primary/50'"
                           class="w-full h-12 bg-background border rounded-xl px-4 text-sm font-mono font-bold text-primary focus:outline-none focus:ring-2 focus:border-primary transition-all">
                    
                    <!-- Peringatan Visual Jika Stok Kosong (0 Pcs) -->
                    <template x-if="selectedGood && selectedGood.stok_pcs <= 0">
                        <div class="p-3 bg-red-500/10 border border-red-500/30 text-red-600 rounded-xl text-xs font-bold flex items-center gap-2 mt-1.5 animate-pulse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <span>PERINGATAN: Stok produk ini sedang <strong>KOSONG (0 Pcs)</strong>. Tidak dapat melakukan transaksi penjualan.</span>
                        </div>
                    </template>

                    <!-- Peringatan Visual Jika Stok Kurang (misal stok 70, dijual 80) -->
                    <template x-if="selectedGood && selectedGood.stok_pcs > 0 && quantityPcs > selectedGood.stok_pcs">
                        <div class="p-3 bg-red-500/10 border border-red-500/30 text-red-600 rounded-xl text-xs font-bold flex items-center gap-2 mt-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            <span>PERINGATAN: Stok tidak mencukupi! Stok hanya tersedia <strong x-text="selectedGood.stok_pcs + ' Pcs'"></strong>, pesanan Anda <strong x-text="quantityPcs + ' Pcs'"></strong> (Kurang <strong x-text="(quantityPcs - selectedGood.stok_pcs) + ' Pcs'"></strong>).</span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Detail Kalkulasi Fisik & HPP -->
            <template x-if="selectedGood && quantityPcs > 0">
                <div class="bg-[#526B42]/5 border border-[#526B42]/20 rounded-xl p-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Berat per Kemasan:</span>
                        <span class="font-bold text-primary" x-text="selectedGood.berat_gram + ' Gram'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Estimasi Berat Total:</span>
                        <span class="font-bold text-primary" x-text="(quantityPcs * selectedGood.berat_gram).toLocaleString('id-ID') + ' Gram (' + ((quantityPcs * selectedGood.berat_gram)/1000).toFixed(2) + ' Kg)'"></span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Harga Satuan (per Pcs):</span>
                        <span class="font-bold text-secondary" x-text="'Rp ' + Number(selectedGood.harga_jual_per_pcs).toLocaleString('id-ID') + ' / Pcs'"></span>
                    </div>
                </div>
            </template>

            <!-- Status Pesanan, Status Pengambilan, & Target Selesai -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                <div class="space-y-1.5">
                    <div class="flex items-center min-h-[20px]">
                        <label for="status_pengiriman" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Status Pesanan</label>
                    </div>
                    <select name="status_pengiriman" id="status_pengiriman" x-model="statusPesanan" @change="onStatusPesananChange()" required class="w-full h-12 bg-background border border-border/60 rounded-xl px-4 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Siap Diambil">Siap Diambil</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center min-h-[20px]">
                        <label for="status_pengambilan" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Status Pengambilan</label>
                    </div>
                    <select name="status_pengambilan" id="status_pengambilan" x-model="statusPengambilan" @change="onStatusPengambilanChange()" required class="w-full h-12 bg-background border border-border/60 rounded-xl px-4 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                        <option value="Belum Diambil">Belum Diambil</option>
                        <option value="Sudah Diambil">Sudah Diambil</option>
                    </select>
                </div>
                
                <div class="space-y-1.5">
                    <div class="flex items-center min-h-[20px]">
                        <label for="tanggal_pesanan" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Target Selesai / Pengambilan</label>
                    </div>
                    <input type="date" name="tanggal_pesanan" id="tanggal_pesanan" min="{{ now()->toDateString() }}" required value="{{ old('tanggal_pesanan', now()->toDateString()) }}" class="w-full h-12 bg-background border border-border/60 rounded-xl px-4 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                </div>
            </div>
        </div>

        <!-- KANAN: Panel Pembayaran (Spans 4 cols) -->
        <div class="lg:col-span-4 bg-card border border-border shadow-lg rounded-2xl p-6 flex flex-col justify-between space-y-6">
            <div class="space-y-6">
                <h3 class="text-sm font-bold text-primary uppercase tracking-widest flex items-center gap-2 border-b border-border/30 pb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"/><line x1="12" y1="4" x2="12" y2="20"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
                    Informasi Pembayaran
                </h3>

                <!-- Hidden inputs agar kompatibel dengan Controller di backend -->
                <input type="hidden" name="roasted_bean_id" :value="selectedGood ? selectedGood.roasted_bean_id : ''">
                <input type="hidden" name="jumlah_gram_pesanan" :value="selectedGood ? quantityPcs * selectedGood.berat_gram : ''">
                
                <!-- Pemilih Metode Pembayaran -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 gap-1 bg-muted/40 p-1 rounded-xl border border-border/50">
                        <button type="button" @click="paymentMethod = 'lunas'" :class="paymentMethod === 'lunas' ? 'bg-[#526B42] text-white shadow-sm' : 'text-muted-foreground hover:bg-muted/30'" class="py-2 text-xs font-black rounded-lg transition-all uppercase tracking-wider flex items-center justify-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M12 12h.01"/><path d="M17 12h.01"/><path d="M7 12h.01"/></svg> Tunai / Lunas</button>
                        <button type="button" @click="paymentMethod = 'belum_bayar'" :class="paymentMethod === 'belum_bayar' ? 'bg-[#526B42] text-white shadow-sm' : 'text-muted-foreground hover:bg-muted/30'" class="py-2 text-xs font-black rounded-lg transition-all uppercase tracking-wider flex items-center justify-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> Belum Bayar / DP</button>
                    </div>
                    <input type="hidden" name="metode_pembayaran" :value="paymentMethod">
                </div>

                <!-- Total Harga Jual (harga_jual_pesanan) -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center">
                        <label for="harga_jual_pesanan_display" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Total Harga Transaksi (Rp)</label>
                        <template x-if="isCustomPrice">
                            <button type="button" @click="resetToStandardPrice()" class="text-xs font-bold text-amber-600 hover:text-amber-700 underline flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                Reset ke Standar
                            </button>
                        </template>
                    </div>
                    @if(auth()->check() && auth()->user()->role === 'PIC')
                        <div x-show="selectedGood && quantityPcs > 0" class="mb-2 p-2.5 bg-muted/30 border border-border/50 rounded-xl space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <label for="discount_percent" class="text-[11px] font-bold text-muted-foreground uppercase tracking-wider">Diskon PIC (%)</label>
                                <div class="flex items-center gap-1">
                                    <template x-for="preset in [5, 10, 15, 20]" :key="preset">
                                        <button type="button"
                                                @click="discountPercent = preset; applyDiscountPercent()"
                                                :class="Number(discountPercent) === preset ? 'bg-primary text-primary-foreground border-primary' : 'bg-background text-muted-foreground border-border/60 hover:border-primary/50 hover:text-primary'"
                                                class="px-2 py-0.5 rounded-md border text-[10px] font-mono font-bold transition-colors"
                                                x-text="preset + '%'"></button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative">
                                <input type="number" id="discount_percent" min="0" max="100" step="0.5" onwheel="this.blur()"
                                       x-model="discountPercent"
                                       @input="applyDiscountPercent()"
                                       placeholder="0"
                                       class="w-full bg-background border border-border/60 rounded-lg px-3 py-2 pr-8 text-sm font-mono font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-muted-foreground">%</span>
                            </div>
                        </div>
                        <input type="text" id="harga_jual_pesanan_display" required 
                               :value="window.formatRupiahString(totalPrice)" 
                               @input="totalPrice = window.parseRupiahString($event.target.value); discountPercent = ''; isCustomPrice = true" 
                               placeholder="0" 
                               :class="isSellingBelowHpp ? 'border-red-500 text-red-600 focus:border-red-500 focus:ring-red-500/50' : 'border-border text-primary focus:border-primary focus:ring-primary/50'"
                               class="w-full bg-background border-2 rounded-xl px-4 py-3.5 text-2xl font-mono font-black focus:outline-none focus:ring-2 transition-all">
                    @else
                        <input type="text" id="harga_jual_pesanan_display" required readonly
                               :value="window.formatRupiahString(totalPrice)" 
                               placeholder="0" 
                               class="w-full bg-muted/40 border-2 border-border/50 rounded-xl px-4 py-3.5 text-2xl font-mono font-black text-muted-foreground focus:outline-none cursor-not-allowed"
                               title="Harga paten, tidak dapat diubah oleh Kasir">
                    @endif
                    <input type="hidden" name="harga_jual_pesanan" :value="totalPrice || 0">
                    <input type="hidden" name="is_custom_price" :value="isCustomPrice ? 1 : 0">

                    <template x-if="isCustomPrice && standardTotal > 0 && Number(totalPrice) !== standardTotal">
                        <p class="text-[11px] font-semibold text-muted-foreground mt-1">
                            Harga Standar: <span class="font-mono font-bold text-foreground" x-text="'Rp ' + standardTotal.toLocaleString('id-ID')"></span>
                            <template x-if="Number(totalPrice) < standardTotal">
                                <span class="text-amber-600 font-bold" x-text="' • Potongan Rp ' + (standardTotal - Number(totalPrice)).toLocaleString('id-ID') + ' (' + ((standardTotal - Number(totalPrice)) / standardTotal * 100).toFixed(1).replace(/\.0$/, '') + '%)'"></span>
                            </template>
                        </p>
                    </template>
                    
                    <template x-if="isSellingBelowHpp">
                        <p class="text-xs font-bold text-red-500 mt-1 flex items-center gap-1.5 bg-red-500/10 p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                            Peringatan Jual Rugi: Total HPP/Modal adalah <span x-text="'Rp ' + totalHpp.toLocaleString('id-ID')"></span>!
                        </p>
                    </template>
                </div>

                <!-- Kalkulator Kasir LUNAS -->
                <div x-show="paymentMethod === 'lunas'" x-transition class="space-y-3 bg-primary/5 p-4 rounded-xl border border-primary/20">
                    <div class="space-y-1.5">
                        <label for="uang_diterima_display" class="text-xs font-bold text-primary uppercase tracking-wider">Uang Diterima (Rp)</label>
                        <input type="text" id="uang_diterima_display" 
                               :value="window.formatRupiahString(uangDiterima)" 
                               @input="uangDiterima = window.parseRupiahString($event.target.value)" 
                               placeholder="0" 
                               class="w-full bg-background border-2 border-primary/50 rounded-xl px-4 py-3 text-xl font-mono font-black focus:outline-none focus:ring-2 focus:ring-primary/50 text-primary transition-all">
                    </div>
                    
                    <div class="flex justify-between items-center pt-2 border-t border-primary/20">
                        <span class="text-sm font-bold text-primary uppercase tracking-wider">Kembalian:</span>
                        <span class="text-2xl font-mono font-black" :class="kembalian < 0 ? 'text-red-500' : 'text-green-600'" x-text="'Rp ' + Math.max(0, kembalian).toLocaleString('id-ID')"></span>
                    </div>
                    <template x-if="kembalian < 0">
                        <p class="text-xs font-bold text-red-500 mt-1 flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Uang yang diterima kurang <span x-text="'Rp ' + Math.abs(kembalian).toLocaleString('id-ID')"></span>!
                        </p>
                    </template>
                </div>

                <!-- Sudah Dibayar / DP (Hanya jika Belum Bayar) -->
                <div x-show="paymentMethod === 'belum_bayar'" x-transition class="space-y-3 bg-secondary/5 p-4 rounded-xl border border-secondary/20" style="display: none;">
                    <div class="space-y-1.5">
                        <label for="nominal_dp_display" class="text-xs font-bold text-secondary uppercase tracking-wider">Sudah Dibayar / DP (Rp)</label>
                        <input type="text" id="nominal_dp_display" 
                               :value="window.formatRupiahString(nominalDp)" 
                               @input="nominalDp = window.parseRupiahString($event.target.value)" 
                               placeholder="0" 
                               class="w-full bg-background border-2 border-secondary/50 rounded-xl px-4 py-3 text-xl font-mono font-black focus:outline-none focus:ring-2 focus:ring-secondary/50 text-secondary transition-all">
                        <input type="hidden" name="nominal_dp" id="nominal_dp" :value="nominalDp || 0">
                    </div>
                    
                    <div class="flex justify-between items-center pt-2 border-t border-secondary/20">
                        <span class="text-sm font-bold text-secondary uppercase tracking-wider">Sisa:</span>
                        <span class="text-2xl font-mono font-black text-secondary" x-text="'Rp ' + Math.max(0, sisaHutang).toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <!-- Batas Waktu Pembayaran (Hanya jika Belum Bayar) -->
                <div x-show="paymentMethod === 'belum_bayar'" x-transition class="space-y-1.5" style="display: none;">
                    <label for="batas_waktu_pembayaran" class="text-xs font-bold text-muted-foreground uppercase tracking-wider">Batas Waktu Pembayaran</label>
                    <input type="date" name="batas_waktu_pembayaran" id="batas_waktu_pembayaran" min="{{ now()->toDateString() }}" :required="paymentMethod === 'belum_bayar'" value="{{ old('batas_waktu_pembayaran') }}" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                </div>
            </div>

            <div class="pt-6 border-t border-border/30">
                <button type="submit" 
                        :disabled="isStockInsufficient"
                        :class="isStockInsufficient ? 'opacity-60 cursor-not-allowed bg-red-600 hover:bg-red-600' : 'bg-primary hover:bg-primary/90'"
                        class="w-full text-primary-foreground py-4 rounded-xl font-black uppercase tracking-widest text-sm shadow-md transition-all flex justify-center items-center gap-2 hover:-translate-y-0.5 active:translate-y-0">
                    <template x-if="isStockInsufficient">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Stok Tidak Mencukupi
                        </span>
                    </template>
                    <template x-if="!isStockInsufficient">
                        <span>Proses Transaksi</span>
                    </template>
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('preOrderForm', () => ({
            finishedGoods: @json($finishedGoods),
            selectedGoodId: '{{ old('finished_good_id') }}',
            selectedGood: null,
            quantityPcs: {{ old('jumlah_pcs') !== null ? old('jumlah_pcs') : 'null' }},
            totalPrice: null,
            discountPercent: '',
            isCustomPrice: false,
            timeObj: new Date(),
            paymentMethod: '{{ old('metode_pembayaran', 'lunas') }}',
            tipePesanan: '{{ old('tipe_pesanan', request('tab') === 'internal' ? 'internal' : 'eksternal') }}',
            statusPesanan: '{{ old('status_pengiriman', 'Menunggu Konfirmasi') }}',
            statusPengambilan: '{{ old('status_pengambilan', 'Belum Diambil') }}',

            onStatusPesananChange() {
                this.statusPengambilan = (this.statusPesanan === 'Selesai') ? 'Sudah Diambil' : 'Belum Diambil';
            },
            onStatusPengambilanChange() {
                if (this.statusPengambilan === 'Sudah Diambil') {
                    this.statusPesanan = 'Selesai';
                } else if (this.statusPesanan === 'Selesai') {
                    this.statusPesanan = 'Siap Diambil';
                }
            },

            uangDiterima: null,
            nominalDp: {{ old('nominal_dp') !== null ? old('nominal_dp') : 'null' }},

            init() {
                this.updateSelectedGood();
                setInterval(() => { this.timeObj = new Date(); }, 1000);
            },

            get currentTime() {
                return this.timeObj.toLocaleTimeString('id-ID', { hour12: false });
            },

            get currentDate() {
                return this.timeObj.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            },

            get totalHpp() {
                if (this.selectedGood && this.quantityPcs) {
                    return this.quantityPcs * this.selectedGood.hpp_per_pcs;
                }
                return 0;
            },

            get isSellingBelowHpp() {
                if (this.totalPrice !== null && this.totalPrice !== '' && this.totalHpp) {
                    return parseInt(this.totalPrice) < parseInt(this.totalHpp);
                }
                return false;
            },
            
            get kembalian() {
                if (this.totalPrice !== null && this.uangDiterima !== null) {
                    return parseInt(this.uangDiterima || 0) - parseInt(this.totalPrice || 0);
                }
                return 0;
            },

            get sisaHutang() {
                if (this.totalPrice !== null && this.nominalDp !== null) {
                    return parseInt(this.totalPrice || 0) - parseInt(this.nominalDp || 0);
                }
                return 0;
            },

            get isStockInsufficient() {
                if (!this.selectedGood) return false;
                if (this.selectedGood.stok_pcs <= 0) return true;
                if (this.quantityPcs && this.quantityPcs > this.selectedGood.stok_pcs) return true;
                return false;
            },

            submitForm(e) {
                const nominalDpInput = e.target.querySelector('#nominal_dp');
                if (nominalDpInput) {
                    nominalDpInput.value = String(this.paymentMethod === 'belum_bayar' ? (this.nominalDp || 0) : 0);
                }

                if (!this.selectedGood) {
                    alert('Silakan pilih Produk Jadi terlebih dahulu!');
                    return;
                }

                if (this.selectedGood.stok_pcs <= 0) {
                    alert('Gagal memproses transaksi: Stok produk ini sedang KOSONG (0 Pcs)! Silakan pilih produk lain atau tunggu proses pengemasan.');
                    return;
                }

                if (!this.quantityPcs || this.quantityPcs <= 0) {
                    alert('Silakan masukkan Jumlah Pesanan (Pcs) yang valid!');
                    return;
                }

                if (this.quantityPcs > this.selectedGood.stok_pcs) {
                    alert('Gagal memproses transaksi: Stok tidak mencukupi!\n\nStok tersedia: ' + this.selectedGood.stok_pcs + ' Pcs\nJumlah pesanan: ' + this.quantityPcs + ' Pcs\nKekurangan: ' + (this.quantityPcs - this.selectedGood.stok_pcs) + ' Pcs.\n\nSilakan sesuaikan jumlah pesanan Anda.');
                    return;
                }

                if (!this.totalPrice || this.totalPrice <= 0) {
                    alert('Total harga transaksi belum terhitung!');
                    return;
                }

                if (this.paymentMethod === 'lunas') {
                    if (this.uangDiterima === null || this.uangDiterima === '' || this.uangDiterima == 0) {
                        alert('Silakan masukkan nominal Uang Diterima dari pelanggan!');
                        return;
                    }
                    if (this.kembalian < 0) {
                        alert('Gagal memproses transaksi: Uang yang diterima kurang Rp ' + Math.abs(this.kembalian).toLocaleString('id-ID') + '!');
                        return;
                    }
                } else if (this.paymentMethod === 'belum_bayar') {
                    if (this.nominalDp === null || this.nominalDp === '' || this.nominalDp <= 0) {
                        alert('Silakan masukkan nominal yang sudah dibayar (DP) dari pelanggan!');
                        return;
                    }
                    if (parseInt(this.nominalDp) > parseInt(this.totalPrice)) {
                        alert('Nominal DP (Rp ' + parseInt(this.nominalDp).toLocaleString('id-ID') + ') tidak boleh melebihi Total Harga Transaksi (Rp ' + parseInt(this.totalPrice).toLocaleString('id-ID') + ')!');
                        return;
                    }
                }

                if (this.isSellingBelowHpp) {
                    const confirmMsg = 'PERINGATAN KERUGIAN!\n\n' +
                                     'Total Harga Jual (Rp ' + parseInt(this.totalPrice).toLocaleString('id-ID') + ') lebih rendah dari Total Modal/HPP (Rp ' + parseInt(this.totalHpp).toLocaleString('id-ID') + ').\n\n' +
                                     'Apakah Anda YAKIN ingin tetap memproses transaksi ini dan menjual rugi?';
                    
                    if (confirm(confirmMsg)) {
                        e.target.submit();
                    }
                } else {
                    e.target.submit();
                }
            },

            get sisaPembayaran() {
                if (this.paymentMethod === 'belum_bayar' && this.totalPrice) {
                    return Math.max(0, this.totalPrice - (this.nominalDp || 0));
                }
                return 0;
            },

            updateSelectedGood() {
                if (this.selectedGoodId) {
                    const [beanId, berat, packId] = this.selectedGoodId.split('-');
                    this.selectedGood = this.finishedGoods.find(g => g.roasted_bean_id == beanId && g.berat_gram == berat && (!packId || g.packaging_id == packId));
                } else {
                    this.selectedGood = null;
                }
                this.discountPercent = '';
                this.isCustomPrice = false;
                this.calculatePrices();
            },

            get standardTotal() {
                const quantity = Number(this.quantityPcs) || 0;
                const recommendedPrice = Number(this.selectedGood?.harga_jual_per_pcs) || 0;
                return (this.selectedGood && quantity > 0) ? quantity * recommendedPrice : 0;
            },

            applyDiscountPercent() {
                const std = this.standardTotal;
                const raw = String(this.discountPercent ?? '').trim();
                if (raw === '' || Number(raw) <= 0) {
                    this.discountPercent = raw === '' ? '' : 0;
                    this.isCustomPrice = false;
                    this.calculatePrices();
                    return;
                }
                const pct = Math.min(100, Math.max(0, Number(raw) || 0));
                if (pct !== Number(raw)) {
                    this.discountPercent = pct;
                }
                if (std > 0) {
                    this.totalPrice = Math.round(std * (1 - pct / 100));
                    this.isCustomPrice = true;
                }
            },

            resetToStandardPrice() {
                this.discountPercent = '';
                this.isCustomPrice = false;
                this.calculatePrices();
            },

            calculatePrices() {
                const std = this.standardTotal;
                if (Number(this.discountPercent) > 0 && std > 0) {
                    const pct = Math.min(100, Math.max(0, Number(this.discountPercent)));
                    this.totalPrice = Math.round(std * (1 - pct / 100));
                    this.isCustomPrice = true;
                    return;
                }
                if (this.isCustomPrice) {
                    return;
                }
                this.totalPrice = std > 0 ? std : null;
            }
        }));
    });
</script>
@endpush
@endsection