@extends('layouts.app')

@section('title', 'Master Data - TEFA Javanica')

@section('content')
<div x-data="masterData()" class="space-y-6 pb-12">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-card p-6 rounded-2xl shadow-sm border border-border/40 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none group-hover:scale-110 transition-transform duration-500"></div>
        <div>
            <h1 class="text-2xl font-heading font-bold text-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/></svg>
                Pusat Master Data
            </h1>
            <p class="text-sm text-muted-foreground mt-1">Kelola data inti untuk kebutuhan produksi dan perhitungan keuangan.</p>
        </div>
        <div class="flex gap-2">
            <button @click="openModal()" class="bg-primary text-primary-foreground hover:bg-primary/90 px-5 py-2.5 rounded-xl text-sm font-bold shadow-md transition-all flex items-center gap-2 hover:scale-105 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span x-text="'Tambah ' + getTabName()"></span>
            </button>
        </div>
    </div>

    <div class="flex overflow-x-auto hide-scrollbar gap-2 p-1 bg-muted/30 rounded-xl border border-border/50 w-full">
        <button @click="activeTab = 'biaya'" 
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'biaya' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            <span class="truncate">Komponen Biaya</span>
        </button>
        <button @click="activeTab = 'greenbean'" 
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'greenbean' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><g transform="rotate(-45 12 12)"><rect x="5" y="3" width="14" height="18" rx="7"/><path d="M12 3c-1.5 3 1.5 6 0 9s-1.5 6 0 9"/></g></svg>
            <span class="truncate">Green Bean</span>
        </button>
        <button @click="activeTab = 'roastedbean'" 
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'roastedbean' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/></svg>
            <span class="truncate">Roasted Bean</span>
        </button>
        <button @click="activeTab = 'packaging'" 
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'packaging' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span class="truncate">Kemasan</span>
        </button>
    </div>

    <div x-show="activeTab === 'biaya'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4 pl-6">Nama Biaya</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Satuan</th>
                        <th class="p-4 text-right">Harga Standar</th>
                        <th class="p-4 text-center pr-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedBiaya" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 pl-6">
                                <p class="font-bold text-primary group-hover:text-secondary transition-colors" x-text="item.nama"></p>
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-secondary/10 text-secondary text-[10px] font-black rounded-full uppercase tracking-wide shadow-sm border border-secondary/20" x-text="item.kategori"></span>
                            </td>
                            <td class="p-4 text-sm font-mono text-muted-foreground" x-text="item.satuan"></td>
                            <td class="p-4 text-right font-mono font-bold text-primary">
                                Rp <span x-text="formatRupiah(item.harga)"></span>
                            </td>
                            <td class="p-4 text-center pr-6">
                                <div class="flex justify-center gap-1">
                                    <button @click="editBiaya(item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button @click="openDeleteModal(item)" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Mobile Card List View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
            <template x-for="item in paginatedBiaya" :key="item.id">
                <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <h4 class="font-bold text-primary text-sm" x-text="item.nama"></h4>
                        <span class="px-2 py-0.5 bg-secondary/10 text-secondary text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.kategori"></span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Satuan</span>
                            <span class="font-mono text-muted-foreground text-xs" x-text="item.satuan"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Harga Standar</span>
                            <span class="font-mono font-bold text-primary" x-text="'Rp ' + formatRupiah(item.harga)"></span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button @click="editBiaya(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            Ubah
                        </button>
                        <button @click="openDeleteModal(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                Menampilkan <span x-text="dataBiaya.length > 0 ? (biayaPage - 1) * biayaLimit + 1 : 0"></span> - <span x-text="Math.min(biayaPage * biayaLimit, dataBiaya.length)"></span> dari <span x-text="dataBiaya.length"></span> data
            </span>
            <div class="flex items-center gap-1.5">
                <button 
                    type="button" 
                    @click="biayaPage = Math.max(1, biayaPage - 1)" 
                    :disabled="biayaPage === 1"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-3">Halaman <span x-text="biayaPage"></span> dari <span x-text="totalBiayaPages"></span></span>

                <button 
                    type="button" 
                    @click="biayaPage = Math.min(totalBiayaPages, biayaPage + 1)" 
                    :disabled="biayaPage === totalBiayaPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Selanjutnya</button>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'greenbean'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden" style="display: none;">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4 pl-6">Nama Biji Mentah</th>
                        <th class="p-4">Asal</th>
                        <th class="p-4 text-right">Stok (Kg)</th>
                        <th class="p-4 text-center pr-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedGreenBeans" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 pl-6">
                                <p class="font-bold text-primary group-hover:text-secondary transition-colors" x-text="item.nama_biji"></p>
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-accent/10 text-accent text-[10px] font-black rounded-full uppercase tracking-wide shadow-sm border border-accent/20" x-text="item.asal_kopi"></span>
                            </td>
                            <td class="p-4 text-right font-mono font-bold" :class="(item.stok_gram/1000) < 10 ? 'text-red-500' : 'text-primary'">
                                <span x-text="(item.stok_gram / 1000).toFixed(1)"></span> Kg
                            </td>
                            <td class="p-4 text-center pr-6">
                                <div class="flex justify-center gap-1">
                                    <button @click="editGreenBean(item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button @click="openDeleteModal(item)" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Mobile Card List View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
            <template x-for="item in paginatedGreenBeans" :key="item.id">
                <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <h4 class="font-bold text-primary text-sm" x-text="item.nama_biji"></h4>
                        <span class="px-2 py-0.5 bg-accent/10 text-accent text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.asal_kopi"></span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Total Stok</span>
                            <span class="font-mono font-bold" :class="(item.stok_gram/1000) < 10 ? 'text-red-500' : 'text-primary'" x-text="(item.stok_gram / 1000).toFixed(1) + ' Kg'"></span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button @click="editGreenBean(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            Ubah
                        </button>
                        <button @click="openDeleteModal(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                Menampilkan <span x-text="dataGreenBean.length > 0 ? (greenBeanPage - 1) * greenBeanLimit + 1 : 0"></span> - <span x-text="Math.min(greenBeanPage * greenBeanLimit, dataGreenBean.length)"></span> dari <span x-text="dataGreenBean.length"></span> data
            </span>
            <div class="flex items-center gap-1.5">
                <button 
                    type="button" 
                    @click="greenBeanPage = Math.max(1, greenBeanPage - 1)" 
                    :disabled="greenBeanPage === 1"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-3">Halaman <span x-text="greenBeanPage"></span> dari <span x-text="totalGreenBeanPages"></span></span>

                <button 
                    type="button" 
                    @click="greenBeanPage = Math.min(totalGreenBeanPages, greenBeanPage + 1)" 
                    :disabled="greenBeanPage === totalGreenBeanPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Selanjutnya</button>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'roastedbean'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden" style="display: none;">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4 pl-6">Nama Produk Jadi</th>
                        <th class="p-4">Bentuk</th>
                        <th class="p-4 text-right">Stok (Kg)</th>
                        <th class="p-4 text-center pr-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedRoastedBeans" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 pl-6">
                                <p class="font-bold text-primary group-hover:text-secondary transition-colors" x-text="item.nama_kopi"></p>
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-primary/10 text-primary text-[10px] font-black rounded-full uppercase tracking-wide shadow-sm border border-primary/20" x-text="item.bentuk_akhir"></span>
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-primary">
                                <span x-text="(item.total_stok / 1000).toFixed(1)"></span> Kg
                            </td>
                            <td class="p-4 text-center pr-6">
                                <div class="flex justify-center gap-1">
                                    <button @click="editRoastedBean(item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button @click="openDeleteModal(item)" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Mobile Card List View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
            <template x-for="item in paginatedRoastedBeans" :key="item.id">
                <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <h4 class="font-bold text-primary text-sm" x-text="item.nama_kopi"></h4>
                        <span class="px-2 py-0.5 bg-primary/10 text-primary text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.bentuk_akhir"></span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Total Stok</span>
                            <span class="font-mono font-bold text-primary" x-text="(item.total_stok / 1000).toFixed(1) + ' Kg'"></span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button @click="editRoastedBean(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            Ubah
                        </button>
                        <button @click="openDeleteModal(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                Menampilkan <span x-text="dataRoastedBean.length > 0 ? (roastedBeanPage - 1) * roastedBeanLimit + 1 : 0"></span> - <span x-text="Math.min(roastedBeanPage * roastedBeanLimit, dataRoastedBean.length)"></span> dari <span x-text="dataRoastedBean.length"></span> data
            </span>
            <div class="flex items-center gap-1.5">
                <button 
                    type="button" 
                    @click="roastedBeanPage = Math.max(1, roastedBeanPage - 1)" 
                    :disabled="roastedBeanPage === 1"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-3">Halaman <span x-text="roastedBeanPage"></span> dari <span x-text="totalRoastedBeanPages"></span></span>

                <button 
                    type="button" 
                    @click="roastedBeanPage = Math.min(totalRoastedBeanPages, roastedBeanPage + 1)" 
                    :disabled="roastedBeanPage === totalRoastedBeanPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Selanjutnya</button>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'packaging'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden" style="display: none;">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4 pl-6">Tipe</th>
                        <th class="p-4">Nama Item</th>
                        <th class="p-4">Kapasitas (Gram)</th>
                        <th class="p-4">Satuan</th>
                        <th class="p-4 text-right">Harga Satuan (Rp)</th>
                        <th class="p-4 text-right">Stok</th>
                        <th class="p-4 text-center pr-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedPackaging" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 pl-6 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-accent/10 text-accent text-[10px] font-black rounded-full uppercase tracking-wide shadow-sm border border-accent/20" x-text="item.tipe"></span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-primary group-hover:text-secondary transition-colors" x-text="item.nama_kemasan"></p>
                            </td>
                            <td class="p-4">
                                <span class="text-sm font-mono text-muted-foreground" x-text="item.tipe === 'Stiker' ? '-' : item.kapasitas_gram + 'g'"></span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 bg-muted-foreground/10 text-muted-foreground text-[10px] font-bold rounded-md uppercase tracking-wider border border-border" x-text="item.satuan || 'pcs'"></span>
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-primary">
                                Rp <span x-text="formatRupiah(item.harga_satuan)"></span>
                            </td>
                            <td class="p-4 text-right font-mono font-bold" :class="item.stok_pcs < 50 ? 'text-red-500' : 'text-primary'">
                                <span x-text="item.stok_pcs"></span> <span x-text="item.satuan || 'pcs'" class="text-xs"></span>
                            </td>
                            <td class="p-4 text-center pr-6">
                                <div class="flex justify-center gap-1">
                                    <button @click="editPackaging(item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <button @click="openDeleteModal(item)" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Mobile Card List View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
            <template x-for="item in paginatedPackaging" :key="item.id">
                <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-primary text-sm" x-text="item.nama_kemasan"></h4>
                            <span class="text-[10px] text-muted-foreground mt-0.5 block" x-text="'Kapasitas: ' + (item.tipe === 'Stiker' ? '-' : item.kapasitas_gram + 'g')"></span>
                        </div>
                        <span class="px-2 py-0.5 bg-accent/10 text-accent text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.tipe"></span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Satuan</span>
                            <span class="font-mono text-muted-foreground text-xs uppercase" x-text="item.satuan || 'pcs'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Harga Satuan</span>
                            <span class="font-mono font-bold text-primary" x-text="'Rp ' + formatRupiah(item.harga_satuan)"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-[10px] text-muted-foreground block">Stok Saat Ini</span>
                            <span class="font-mono font-bold" :class="item.stok_pcs < 50 ? 'text-red-500' : 'text-primary'" x-text="item.stok_pcs + ' ' + (item.satuan || 'pcs')"></span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button @click="editPackaging(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            Ubah
                        </button>
                        <button @click="openDeleteModal(item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            Hapus
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                Menampilkan <span x-text="dataPackaging.length > 0 ? (packagingPage - 1) * packagingLimit + 1 : 0"></span> - <span x-text="Math.min(packagingPage * packagingLimit, dataPackaging.length)"></span> dari <span x-text="dataPackaging.length"></span> data
            </span>
            <div class="flex items-center gap-1.5">
                <button 
                    type="button" 
                    @click="packagingPage = Math.max(1, packagingPage - 1)" 
                    :disabled="packagingPage === 1"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-3">Halaman <span x-text="packagingPage"></span> dari <span x-text="totalPackagingPages"></span></span>

                <button 
                    type="button" 
                    @click="packagingPage = Math.min(totalPackagingPages, packagingPage + 1)" 
                    :disabled="packagingPage === totalPackagingPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none"
                >Selanjutnya</button>
            </div>
        </div>
    </div>

    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="isModalOpen = false" x-transition.opacity></div>
        <div class="relative bg-card w-full max-w-xl sm:max-w-2xl p-6 sm:p-8 rounded-2xl shadow-2xl border border-border/50 m-2 sm:m-4" 
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-8 scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
             x-transition:leave-end="opacity-0 translate-y-8 scale-95">
            
            <div class="flex justify-between items-center mb-6 border-b border-border/50 pb-4">
                <h2 class="text-xl font-heading font-black text-primary uppercase tracking-wide" x-text="modalTitle"></h2>
                <button @click="isModalOpen = false" class="text-muted-foreground hover:bg-muted p-1.5 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div x-show="activeTab === 'biaya'" class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Biaya</label>
                    <input type="text" x-model="formBiaya.nama" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Penyusutan Mesin" />
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Kategori</label>
                        <select x-model="formBiaya.kategori" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                            <option value="Bahan Baku">Bahan Baku</option>
                            <option value="Overhead">Overhead</option>
                            <option value="Tenaga Kerja">Tenaga Kerja</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Satuan</label>
                        <input type="text" x-model="formBiaya.satuan" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Tabung / Shift" />
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Harga (Rp)</label>
                    <input type="text" 
                           :value="window.formatRupiahString(formBiaya.harga)" 
                           @input="formBiaya.harga = window.parseRupiahString($event.target.value)" 
                           class="w-full bg-background border-2 border-border/80 rounded-xl px-4 py-3 text-xl font-mono font-black text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all placeholder:text-muted/50 placeholder:text-base placeholder:font-sans" 
                           placeholder="Ketik nominal..." />
                </div>
            </div>

            <div x-show="activeTab === 'greenbean'" class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Biji Mentah</label>
                    <input type="text" x-model="formGreenBean.nama_biji" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Arabika Ijen" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Asal Kopi</label>
                    <input type="text" x-model="formGreenBean.asal_kopi" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Banyuwangi" />
                </div>
                <p class="text-[10px] text-muted-foreground italic mt-2">*Stok dan harga beli dilacak dinamis per tanggal pembelian di menu Gudang.</p>
            </div>

            <div x-show="activeTab === 'roastedbean'" class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Produk Jadi</label>
                    <input type="text" x-model="formRoastedBean.nama_kopi" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Kopi Arabika Ijen" />
                </div>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Bentuk Akhir</label>
                    <input type="text" x-model="formRoastedBean.bentuk_akhir" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Biji Utuh / Bubuk Kasar" />
                </div>
                <p class="text-[10px] text-muted-foreground italic mt-2">*Stok produk jadi otomatis bertambah dari hasil Produksi Roasting.</p>
            </div>

            <div x-show="activeTab === 'packaging'" class="space-y-5">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Tipe Kemasan</label>
                        <select x-model="formPackaging.tipe" @change="if (formPackaging.tipe === 'Stiker') { formPackaging.kapasitas_gram = 0; } if (formPackaging.tipe !== 'Lainnya') { formPackaging.custom_tipe = ''; }" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                            <template x-for="type in packagingTypeOptions" :key="type">
                                <option :value="type" x-text="type"></option>
                            </template>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Satuan Baru</label>
                        <select x-model="formPackaging.satuan" @change="if (formPackaging.satuan !== 'Lainnya') { formPackaging.custom_satuan = ''; }" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all cursor-pointer">
                            <template x-for="unit in packagingUnitOptions" :key="unit">
                                <option :value="unit" x-text="unit"></option>
                            </template>
                        </select>
                    </div>
                </div>
                
                <div x-show="formPackaging.tipe === 'Lainnya'" class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Tipe Kemasan Baru</label>
                    <input type="text" x-model="formPackaging.custom_tipe" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Kantong Kertas" />
                </div>

                <div x-show="formPackaging.satuan === 'Lainnya'" class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Satuan Baru</label>
                    <input type="text" x-model="formPackaging.custom_satuan" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: lembar / roll / box" />
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Nama Item</label>
                    <input type="text" x-model="formPackaging.nama_kemasan" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all" placeholder="Contoh: Pouch Hitam 200g" />
                </div>
                
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Kapasitas (Gram)</label>
                        <input type="number" min="0" max="10000" onwheel="this.blur()" x-model="formPackaging.kapasitas_gram" placeholder="Isi 0 jika non-pouch (stiker, kresek, dll)" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-mono font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Tambah Stok Awal</label>
                        <input type="number" min="0" max="1000000" onwheel="this.blur()" x-model="formPackaging.stok_pcs" class="w-full bg-background border border-border/60 rounded-xl px-4 py-3 text-sm font-mono font-bold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" placeholder="Ketik jumlah..." />
                    </div>
                </div>

                <div class="bg-primary/5 border border-primary/20 rounded-xl p-5 space-y-4">
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Kalkulator Pembantu Harga Satuan</p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-muted-foreground uppercase">Total Pembelian (Rp)</label>
                            <input type="text" 
                                   :value="window.formatRupiahString(formPackaging.harga_total_pembelian)" 
                                   @input="formPackaging.harga_total_pembelian = window.parseRupiahString($event.target.value)" 
                                   class="w-full bg-background border border-border/60 rounded-xl px-4 py-2.5 text-sm font-mono font-medium text-primary focus:outline-none focus:ring-2 focus:ring-primary/50" 
                                   placeholder="Total Bayar..." />
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-bold text-muted-foreground uppercase">Jumlah Qty Beli</label>
                            <input type="number" min="1" max="1000000" onwheel="this.blur()" x-model="formPackaging.jumlah_qty_pembelian" class="w-full bg-background border border-border/60 rounded-xl px-4 py-2.5 text-sm font-mono font-medium text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" placeholder="Jml Barang..." />
                        </div>
                    </div>
                    <div class="space-y-1.5 pt-3 border-t border-primary/10">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-widest">Harga Satuan Rill (Rp)</label>
                        <input type="text" 
                               :value="window.formatRupiahString(formPackaging.harga_satuan)" 
                               @input="formPackaging.harga_satuan = window.parseRupiahString($event.target.value)" 
                               class="w-full bg-white border border-border/60 rounded-xl px-4 py-3 text-lg font-mono font-black text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all placeholder:text-muted/40 placeholder:text-sm placeholder:font-sans" 
                               placeholder="Bisa diketik manual..." />
                        <span class="text-[9px] font-bold text-muted-foreground">*Terisi otomatis jika kalkulator diisi. Tetap bisa diedit manual.</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button @click="isModalOpen = false" class="flex-1 bg-muted text-muted-foreground hover:bg-muted/80 py-3.5 rounded-xl font-black text-sm uppercase tracking-widest transition-colors">
                    Batal
                </button>
                <button @click="saveData()" class="flex-1 bg-primary text-primary-foreground hover:bg-primary/90 py-3.5 rounded-xl font-black text-sm uppercase tracking-widest transition-all shadow-[0_8px_20px_rgba(200,80,50,0.15)] hover:-translate-y-0.5 active:translate-y-0">
                    Simpan Data
                </button>
            </div>
        </div>
    </div>

    <div x-show="isDeleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="isDeleteModalOpen = false"></div>
        <div x-show="isDeleteModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-95" @click.stop class="relative bg-card w-full max-w-lg rounded-2xl border border-border/50 shadow-2xl p-6 z-10">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start justify-between mb-4">
                <div>
                    <h3 class="text-xl font-heading font-bold text-primary">Konfirmasi Hapus</h3>
                    <p class="text-sm text-muted-foreground mt-2">Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <button @click="isDeleteModalOpen = false" class="self-start p-2 rounded-xl text-muted-foreground hover:bg-muted transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="rounded-xl bg-muted/30 border border-border/60 p-4 mb-6">
                <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Item yang akan dihapus:</p>
                <p class="text-base font-bold text-primary mt-1" x-text="itemToDelete ? getDeleteLabel(itemToDelete) : '-' "></p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button @click="isDeleteModalOpen = false" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-muted text-muted-foreground hover:bg-muted/80 font-bold transition-colors">Batal</button>
                <button @click="confirmDelete()" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-red-600 text-white hover:bg-red-700 font-bold transition-all shadow-md">Ya, Hapus Item</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('masterData', () => ({
            activeTab: 'biaya',
            isModalOpen: false,
            isDeleteModalOpen: false,
            itemToDelete: null,
            modalTitle: '',
            
            // Inisialisasi angka diubah menjadi string kosong ('') agar placeholder form langsung terlihat
            formBiaya: { id: null, nama: '', kategori: 'Overhead', satuan: '', harga: '' },
            formGreenBean: { id: null, nama_biji: '', asal_kopi: '' },
            formRoastedBean: { id: null, nama_kopi: '', bentuk_akhir: '' },
            formPackaging: { id: null, tipe: 'Pouch Alumunium', custom_tipe: '', nama_kemasan: '', kapasitas_gram: '', satuan: 'pcs', custom_satuan: '', harga_satuan: '', harga_total_pembelian: '', jumlah_qty_pembelian: '', stok_pcs: '' },

            dataBiaya: [
                { id: 1, nama: 'Gas Elpiji 3Kg', kategori: 'Overhead', satuan: 'Tabung', harga: 20000 },
                { id: 2, nama: 'Listrik Mesin', kategori: 'Overhead', satuan: 'Kwh', harga: 1500 },
                { id: 3, nama: 'Upah Roaster', kategori: 'Tenaga Kerja', satuan: 'Batch', harga: 15000 }
            ],
            dataGreenBean: [],
            dataRoastedBean: [],
            dataPackaging: [],

            // Pagination States
            biayaPage: 1,
            biayaLimit: 10,
            get totalBiayaPages() {
                return Math.ceil(this.dataBiaya.length / this.biayaLimit) || 1;
            },
            get paginatedBiaya() {
                this.biayaPage = Math.min(Math.max(1, this.biayaPage), this.totalBiayaPages);
                const start = (this.biayaPage - 1) * this.biayaLimit;
                return this.dataBiaya.slice(start, start + this.biayaLimit);
            },

            greenBeanPage: 1,
            greenBeanLimit: 10,
            get totalGreenBeanPages() {
                return Math.ceil(this.dataGreenBean.length / this.greenBeanLimit) || 1;
            },
            get paginatedGreenBeans() {
                this.greenBeanPage = Math.min(Math.max(1, this.greenBeanPage), this.totalGreenBeanPages);
                const start = (this.greenBeanPage - 1) * this.greenBeanLimit;
                return this.dataGreenBean.slice(start, start + this.greenBeanLimit);
            },

            roastedBeanPage: 1,
            roastedBeanLimit: 10,
            get totalRoastedBeanPages() {
                return Math.ceil(this.dataRoastedBean.length / this.roastedBeanLimit) || 1;
            },
            get paginatedRoastedBeans() {
                this.roastedBeanPage = Math.min(Math.max(1, this.roastedBeanPage), this.totalRoastedBeanPages);
                const start = (this.roastedBeanPage - 1) * this.roastedBeanLimit;
                return this.dataRoastedBean.slice(start, start + this.roastedBeanLimit);
            },

            packagingPage: 1,
            packagingLimit: 10,
            get totalPackagingPages() {
                return Math.ceil(this.dataPackaging.length / this.packagingLimit) || 1;
            },
            get paginatedPackaging() {
                this.packagingPage = Math.min(Math.max(1, this.packagingPage), this.totalPackagingPages);
                const start = (this.packagingPage - 1) * this.packagingLimit;
                return this.dataPackaging.slice(start, start + this.packagingLimit);
            },

            init() {
                this.fetchData();
                this.$watch('formPackaging.harga_total_pembelian', () => this.calculateHargaSatuan());
                this.$watch('formPackaging.jumlah_qty_pembelian', () => this.calculateHargaSatuan());
            },

            calculateHargaSatuan() {
                const total = Number(this.formPackaging.harga_total_pembelian) || 0;
                const qty = Number(this.formPackaging.jumlah_qty_pembelian) || 0;
                if (qty > 0) {
                    this.formPackaging.harga_satuan = Math.round(total / qty);
                }
            },

            async fetchData() {
                try {
                    const [gbRes, rbRes, biayaRes, pkgRes] = await Promise.all([
                        fetch('{{ url('/internal-api/master/green-beans') }}'),
                        fetch('{{ url('/internal-api/master/roasted-beans') }}'),
                        fetch('{{ url('/internal-api/master/biaya') }}'),
                        fetch('{{ url('/internal-api/master/packagings') }}')
                    ]);
                    if (gbRes.ok) this.dataGreenBean = await gbRes.json();
                    if (rbRes.ok) this.dataRoastedBean = await rbRes.json();
                    if (biayaRes.ok) this.dataBiaya = await biayaRes.json();
                    if (pkgRes.ok) this.dataPackaging = await pkgRes.json();
                } catch (e) {
                    console.error('Failed to fetch data:', e);
                }
            },

            getTabName() {
                if(this.activeTab === 'biaya') return 'Biaya';
                if(this.activeTab === 'greenbean') return 'Green Bean';
                if(this.activeTab === 'packaging') return 'Kemasan';
                return 'Roasted Bean';
            },

            get packagingTypeOptions() {
                const baseTypes = ['Pouch Alumunium', 'Stiker'];
                const customTypes = [...new Set(this.dataPackaging
                    .map(item => item.tipe)
                    .filter(type => type && !baseTypes.includes(type) && type !== 'Lainnya'))];

                return [...baseTypes, ...customTypes, 'Lainnya'];
            },

            get packagingUnitOptions() {
                const baseUnits = ['pcs', 'gram', 'pack'];
                const customUnits = [...new Set(this.dataPackaging
                    .map(item => item.satuan)
                    .filter(unit => unit && !baseUnits.includes(unit) && unit !== 'Lainnya'))];

                return [...baseUnits, ...customUnits, 'Lainnya'];
            },

            openModal() {
                this.modalTitle = 'Tambah Master ' + this.getTabName();
                if(this.activeTab === 'biaya') this.formBiaya = { id: null, nama: '', kategori: 'Overhead', satuan: '', harga: '' };
                if(this.activeTab === 'greenbean') this.formGreenBean = { id: null, nama_biji: '', asal_kopi: '' };
                if(this.activeTab === 'roastedbean') this.formRoastedBean = { id: null, nama_kopi: '', bentuk_akhir: '' };
                if(this.activeTab === 'packaging') this.formPackaging = { id: null, tipe: 'Pouch Alumunium', custom_tipe: '', nama_kemasan: '', kapasitas_gram: '', satuan: 'pcs', custom_satuan: '', harga_satuan: '', harga_total_pembelian: '', jumlah_qty_pembelian: '', stok_pcs: '' };
                this.isModalOpen = true;
            },

            editBiaya(item) {
                this.modalTitle = 'Edit Komponen Biaya';
                this.formBiaya = { ...item };
                this.isModalOpen = true;
            },

            editGreenBean(item) {
                this.modalTitle = 'Edit Data Kopi Mentah';
                this.formGreenBean = { ...item };
                this.isModalOpen = true;
            },

            editRoastedBean(item) {
                this.modalTitle = 'Edit Produk Jadi';
                this.formRoastedBean = { ...item };
                this.isModalOpen = true;
            },

            editPackaging(item) {
                this.modalTitle = 'Edit Master Kemasan';
                const isCustomType = item.tipe && !['Pouch Alumunium', 'Stiker'].includes(item.tipe);
                const isCustomUnit = item.satuan && !['pcs', 'gram', 'pack'].includes(item.satuan);

                this.formPackaging = {
                    id: item.id,
                    tipe: isCustomType ? 'Lainnya' : item.tipe,
                    custom_tipe: isCustomType ? item.tipe : '',
                    nama_kemasan: item.nama_kemasan,
                    kapasitas_gram: item.kapasitas_gram ?? 0,
                    satuan: isCustomUnit ? 'Lainnya' : (item.satuan || 'pcs'),
                    custom_satuan: isCustomUnit ? item.satuan : '',
                    harga_satuan: item.harga_satuan,
                    harga_total_pembelian: item.harga_total_pembelian ?? '',
                    jumlah_qty_pembelian: item.jumlah_qty_pembelian ?? '',
                    stok_pcs: item.stok_pcs ?? '',
                };
                this.isModalOpen = true;
            },

            getDeleteLabel(item) {
                if(this.activeTab === 'biaya') return `${item.nama} (${item.kategori})`;
                if(this.activeTab === 'greenbean') return `${item.nama_biji} - ${item.asal_kopi}`;
                if(this.activeTab === 'roastedbean') return `${item.nama_kopi} - ${item.bentuk_akhir}`;
                return `${item.nama_kemasan} (${item.tipe})`;
            },

            openDeleteModal(item) {
                this.itemToDelete = item;
                this.isDeleteModalOpen = true;
            },

            async confirmDelete() {
                if(!this.itemToDelete) return;

                let url = '';
                if(this.activeTab === 'biaya') url = '{{ url('/internal-api/master/biaya') }}/' + this.itemToDelete.id;
                if(this.activeTab === 'greenbean') url = '{{ url('/internal-api/master/green-beans') }}/' + this.itemToDelete.id;
                if(this.activeTab === 'roastedbean') url = '{{ url('/internal-api/master/roasted-beans') }}/' + this.itemToDelete.id;
                if(this.activeTab === 'packaging') url = '{{ url('/internal-api/master/packagings') }}/' + this.itemToDelete.id;

                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if(res.ok) {
                        this.fetchData();
                        this.isDeleteModalOpen = false;
                        this.itemToDelete = null;
                    } else {
                        alert(data.message || 'Gagal menghapus data.');
                    }
                } catch(e) {
                    alert('Terjadi kesalahan jaringan atau sistem.');
                }
            },

            async saveData() {
                if(this.activeTab === 'greenbean') {
                    const method = this.formGreenBean.id ? 'PUT' : 'POST';
                    const url = this.formGreenBean.id ? '{{ url('/internal-api/master/green-beans') }}/' + this.formGreenBean.id : '{{ url('/internal-api/master/green-beans') }}';
                    const res = await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify(this.formGreenBean)
                    });
                    if(res.ok) this.fetchData();
                } else if(this.activeTab === 'roastedbean') {
                    const method = this.formRoastedBean.id ? 'PUT' : 'POST';
                    const url = this.formRoastedBean.id ? '{{ url('/internal-api/master/roasted-beans') }}/' + this.formRoastedBean.id : '{{ url('/internal-api/master/roasted-beans') }}';
                    const res = await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify(this.formRoastedBean)
                    });
                    if(res.ok) this.fetchData();
                } else if(this.activeTab === 'biaya') {
                    const method = this.formBiaya.id ? 'PUT' : 'POST';
                    const url = this.formBiaya.id ? '{{ url('/internal-api/master/biaya') }}/' + this.formBiaya.id : '{{ url('/internal-api/master/biaya') }}';
                    const res = await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify(this.formBiaya)
                    });
                    if(res.ok) this.fetchData();
                } else if(this.activeTab === 'packaging') {
                    const method = this.formPackaging.id ? 'PUT' : 'POST';
                    const url = this.formPackaging.id ? '{{ url('/internal-api/master/packagings') }}/' + this.formPackaging.id : '{{ url('/internal-api/master/packagings') }}';
                    const customTipe = this.formPackaging.tipe === 'Lainnya' ? this.formPackaging.custom_tipe.trim() : this.formPackaging.tipe;
                    const customSatuan = this.formPackaging.satuan === 'Lainnya' ? this.formPackaging.custom_satuan.trim() : this.formPackaging.satuan;

                    if (this.formPackaging.tipe === 'Lainnya' && !customTipe) {
                        alert('Nama tipe kemasan wajib diisi ketika memilih Lainnya.');
                        return;
                    }
                    if (this.formPackaging.satuan === 'Lainnya' && !customSatuan) {
                        alert('Nama satuan baru wajib diisi ketika memilih Lainnya.');
                        return;
                    }

                    const payload = {
                        ...this.formPackaging,
                        tipe: customTipe,
                        satuan: customSatuan,
                        kapasitas_gram: Number(this.formPackaging.kapasitas_gram || 0),
                        stok_pcs: Number(this.formPackaging.stok_pcs || 0),
                    };
                    delete payload.custom_tipe;
                    delete payload.custom_satuan;

                    const res = await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                        body: JSON.stringify(payload)
                    });

                    if(res.ok) {
                        await this.fetchData();
                        this.isModalOpen = false;
                    } else {
                        const data = await res.json().catch(() => ({}));
                        alert(data.message || 'Gagal menyimpan data kemasan.');
                    }

                    return;
                }
                this.isModalOpen = false;
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            }
        }));
    });
</script>
@endpush
@endsection