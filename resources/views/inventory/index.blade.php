@extends('layouts.app')

@section('title', 'Gudang & Inventory - TEFA Javanica')

@section('content')
<div x-data="gudangData()" class="space-y-6">

    @if(session('success'))
    <div class="p-4 bg-secondary/10 border border-secondary/20 text-secondary rounded-xl font-bold flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0">
            <polyline points="20 6 9 17 4 12" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 bg-red-500/10 border border-red-500/20 text-red-600 rounded-xl font-bold flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 bg-red-500/10 border border-red-500/20 text-red-600 rounded-xl font-bold">
        <div class="flex items-center gap-2 mb-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="shrink-0">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>Terjadi kesalahan pengisian data:</span>
        </div>
        <ul class="list-disc list-inside text-sm font-medium pl-6 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-card p-6 rounded-2xl shadow-sm border border-border/40">
        <div>
            <h1 class="text-2xl font-heading font-bold text-primary flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                    <line x1="12" y1="22.08" x2="12" y2="12" />
                </svg>
                Manajemen Gudang
            </h1>
            <p class="text-sm text-muted-foreground mt-1">Pantau dan kelola stok bahan baku, barang setengah jadi, dan produk siap jual.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <!-- Add Button Dynamic based on Tab -->
            <button @click="openPackModal()" class="bg-primary text-primary-foreground hover:bg-primary/90 px-4 py-2.5 rounded-xl text-sm font-bold shadow-md transition-all flex items-center gap-2 hover:scale-105" x-cloak x-show="activeTab === 'produk'">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m7.5 4.27 9 5.15" />
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    <path d="m3.3 7 8.7 5 8.7-5" />
                    <path d="M12 22V12" />
                </svg>
                Proses Kemas
            </button>
            @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
            <button x-cloak x-show="activeTab === 'produk'" @click="openRestockPackModal()" class="bg-secondary text-secondary-foreground hover:bg-secondary/90 px-4 py-2.5 rounded-xl text-sm font-bold shadow-md transition-all flex items-center gap-2 hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Restok Kemasan
            </button>
            <button x-cloak x-show="activeTab === 'greenbean'" @click="openModal('add', activeTab)" class="bg-secondary text-secondary-foreground hover:bg-secondary/90 px-4 py-2.5 rounded-xl text-sm font-bold shadow-md transition-all flex items-center gap-2 hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span x-text="'Tambah Stok ' + getTabName()"></span>
            </button>
            @endif
        </div>
    </div>

    <!-- Stats Dashboard -->
    <div class="grid grid-cols-3 gap-2 sm:gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-card border border-border/40 rounded-2xl p-2.5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-4 relative overflow-hidden group">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="hidden sm:flex w-14 h-14 rounded-xl bg-primary/10 items-center justify-center text-primary shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <g transform="rotate(-45 12 12)">
                        <rect x="5" y="3" width="14" height="18" rx="7" />
                        <path d="M12 3c-1.5 3 1.5 6 0 9s-1.5 6 0 9" />
                    </g>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-sm font-bold text-muted-foreground uppercase tracking-wider truncate">Green Bean</p>
                <p class="text-sm sm:text-3xl font-black font-mono text-primary truncate">{{ number_format($greenBeans->sum('stok'), 1, ',', '.') }} <span class="text-[10px] sm:text-sm font-medium text-muted-foreground">Kg</span></p>
            </div>
        </div>
        <!-- Stat Card 2 -->
        <div class="bg-card border border-border/40 rounded-2xl p-2.5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-4 relative overflow-hidden group">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-secondary to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="hidden sm:flex w-14 h-14 rounded-xl bg-secondary/10 items-center justify-center text-secondary shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 2v2" />
                    <path d="M14 2v2" />
                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                    <path d="M6 2v2" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-sm font-bold text-muted-foreground uppercase tracking-wider truncate">Roasted Bean</p>
                <p class="text-sm sm:text-3xl font-black font-mono text-primary truncate">
                    {{ $roastingBatches->sum('sisa_stok') / 1000 }}
                    <span class="text-[10px] sm:text-sm font-medium text-muted-foreground">Kg</span>
                </p>
            </div>
        </div>
        <!-- Stat Card 3 -->
        <div class="bg-card border border-border/40 rounded-2xl p-2.5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-4 relative overflow-hidden group">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-accent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="hidden sm:flex w-14 h-14 rounded-xl bg-accent/10 items-center justify-center text-accent shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                    <path d="M3 6h18" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-sm font-bold text-muted-foreground uppercase tracking-wider truncate">Kemasan</p>
                <p class="text-sm sm:text-3xl font-black font-mono text-primary truncate">{{ number_format($finishedGoods->sum('stok'), 0, ',', '.') }} <span class="text-[10px] sm:text-sm font-medium text-muted-foreground">Pcs</span></p>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex overflow-x-auto hide-scrollbar gap-2 p-1 bg-muted/30 rounded-xl border border-border/50">
        <button @click="activeTab = 'greenbean'"
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'greenbean' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                <g transform="rotate(-45 12 12)">
                    <rect x="5" y="3" width="14" height="18" rx="7" />
                    <path d="M12 3c-1.5 3 1.5 6 0 9s-1.5 6 0 9" />
                </g>
            </svg>
            <span class="truncate">Green Bean</span>
        </button>
        <button @click="activeTab = 'roastedbean'"
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'roastedbean' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                <path d="M10 2v2" />
                <path d="M14 2v2" />
                <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                <path d="M6 2v2" />
            </svg>
            <span class="truncate">Roasted Bean</span>
        </button>
        <button @click="activeTab = 'produk'"
            class="flex-1 min-w-0 md:min-w-[150px] py-2.5 px-2 md:py-3 md:px-4 rounded-lg font-bold text-xs md:text-sm transition-all duration-300 flex justify-center items-center gap-2"
            :class="activeTab === 'produk' ? 'bg-card text-primary shadow-sm ring-1 ring-border/50' : 'text-muted-foreground hover:bg-muted/50'">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                <path d="M3 6h18" />
                <path d="M16 10a4 4 0 0 1-8 0" />
            </svg>
            <span class="truncate">Produk Kemasan</span>
        </button>
    </div>

    <!-- Tab Content: Green Bean -->
    <div x-cloak x-show="activeTab === 'greenbean'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden" style="display: none;">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4">Kode Batch</th>
                        <th class="p-4">Nama Biji Mentah</th>
                        <th class="p-4">Asal</th>
                        <th class="p-4">Tanggal Masuk</th>
                        <th class="p-4 text-right">Harga Beli</th>
                        <th class="p-4 text-right">Stok</th>
                        <th class="p-4 text-center">Status</th>
                        @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                        <th class="p-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedGreenBeans" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 whitespace-nowrap">
                                <span class="text-sm font-mono text-muted-foreground" x-text="item.kode"></span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-primary" x-text="item.nama"></p>
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-accent/10 text-accent text-[10px] font-black rounded-full uppercase tracking-wide" x-text="item.kategori"></span>
                            </td>
                            <td class="p-4 text-sm font-mono text-muted-foreground whitespace-nowrap" x-text="item.tanggal_beli"></td>
                            <td class="p-4 text-right font-mono font-bold text-primary whitespace-nowrap">
                                Rp <span x-text="formatRupiah(item.harga_beli)"></span><span class="text-[10px] font-medium text-muted-foreground">/Kg</span>
                            </td>
                            <td class="p-4 text-right font-mono font-bold whitespace-nowrap" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'">
                                <span x-text="item.stok"></span> Kg
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <template x-if="item.stok > 5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-500/10 text-green-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                    </span>
                                </template>
                                <template x-if="item.stok > 0 && item.stok <= 5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500/10 text-yellow-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                    </span>
                                </template>
                                <template x-if="item.stok <= 0">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                    </span>
                                </template>
                            </td>
                            @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-1">
                                    <button @click="openModal('edit', 'greenbean', item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Koreksi Stok Fisik">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>
                                    @if(strtolower(auth()->user()->role) === 'pic')
                                        <form :action="'{{ url('/inventory/green-bean') }}/' + item.id" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data stok Green Bean ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus Stok">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            @endif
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
                        <div>
                            <span class="text-[10px] font-mono text-muted-foreground block" x-text="item.kode"></span>
                            <h4 class="font-bold text-primary text-sm mt-0.5" x-text="item.nama"></h4>
                        </div>
                        <span class="px-2 py-0.5 bg-accent/10 text-accent text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.kategori"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Tanggal Masuk</span>
                            <span class="font-mono font-medium text-foreground" x-text="item.tanggal_beli"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Harga Beli</span>
                            <span class="font-mono font-bold text-primary" x-text="'Rp ' + formatRupiah(item.harga_beli) + '/Kg'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Stok Saat Ini</span>
                            <span class="font-mono font-bold" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'" x-text="item.stok + ' Kg'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Status</span>
                            <template x-if="item.stok > 5">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                </span>
                            </template>
                            <template x-if="item.stok > 0 && item.stok <= 5">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-yellow-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                </span>
                            </template>
                            <template x-if="item.stok <= 0">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                </span>
                            </template>
                        </div>
                    </div>

                    @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                    <div class="flex justify-end gap-2 pt-1">
                        <button @click="openModal('edit', 'greenbean', item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Koreksi
                        </button>
                        @if(strtolower(auth()->user()->role) === 'pic')
                            <form :action="'{{ url('/inventory/green-bean') }}/' + item.id" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data stok Green Bean ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                    @endif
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
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-3 whitespace-nowrap">Halaman <span x-text="greenBeanPage"></span> / <span x-text="totalGreenBeanPages"></span></span>

                <button
                    type="button"
                    @click="greenBeanPage = Math.min(totalGreenBeanPages, greenBeanPage + 1)"
                    :disabled="greenBeanPage === totalGreenBeanPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Selanjutnya</button>
            </div>
        </div>
    </div>

    <!-- Tab Content: Roasted Bean -->
    <div x-cloak x-show="activeTab === 'roastedbean'" x-transition.opacity.duration.300ms class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden" style="display: none;">
        <div class="overflow-x-auto">
            <table class="hidden md:table w-full text-left border-collapse">
                <thead>
                    <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                        <th class="p-4">ID / Kode Batch</th>
                        <th class="p-4">Produk Kopi</th>
                        <th class="p-4">Profil Sangrai</th>
                        <th class="p-4">Tgl & Expire</th>
                        <th class="p-4 text-right">Stok (Kg)</th>
                        <th class="p-4 text-right">Sisa (Gram)</th>
                        <th class="p-4 text-center">Status</th>
                        @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                        <th class="p-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/30">
                    <template x-for="item in paginatedRoastingBatches" :key="item.id">
                        <tr class="hover:bg-muted/10 transition-colors group">
                            <td class="p-4 whitespace-nowrap">
                                <span class="text-sm font-mono text-muted-foreground" x-text="item.kode"></span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-primary" x-text="item.nama"></p>
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-primary/10 text-primary text-[10px] font-black rounded-full uppercase tracking-wide" x-text="item.bentuk"></span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <p class="text-xs font-bold text-muted-foreground">Roast: <span x-text="item.tanggal_roasting"></span></p>
                                <p class="text-xs font-bold text-red-500">Exp: <span x-text="item.tanggal_expire"></span></p>
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-primary whitespace-nowrap">
                                <span x-text="item.stok"></span> Kg
                            </td>
                            <td class="p-4 text-right font-mono font-bold text-yellow-600 whitespace-nowrap">
                                <span x-text="item.sisa_stok"></span> g
                            </td>
                            <td class="p-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold"
                                    :class="item.sisa_stok > 0 ? 'bg-green-500/10 text-green-600' : 'bg-gray-500/10 text-gray-500'">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="item.sisa_stok > 0 ? 'bg-green-600' : 'bg-gray-400'"></span>
                                    <span x-text="item.sisa_stok > 0 ? 'Masuk Gudang' : 'Habis'"></span>
                                </span>
                            </td>
                            @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="openModal('edit', 'roastedbean', item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Edit Stok Batch">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>
                                    <template x-if="item.sisa_stok > 0">
                                        <button @click="clearResidue(item)" class="p-1.5 text-[#526B42] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Selesaikan Batch (Tutup Residu)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                            </svg>
                                        </button>
                                    </template>
                                    <form :action="'{{ url('/inventory/roasted-bean') }}/' + item.id" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data Batch Roasting ini? Total stok Gudang juga akan otomatis berkurang.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors" title="Hapus Batch">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <!-- Mobile Card List View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
            <template x-for="item in paginatedRoastingBatches" :key="item.id">
                <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[10px] font-mono text-muted-foreground block" x-text="item.kode"></span>
                            <h4 class="font-bold text-primary text-sm mt-0.5" x-text="item.nama"></h4>
                        </div>
                        <span class="px-2 py-0.5 bg-primary/10 text-primary text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.bentuk"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs border-y border-border/20 py-2">
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Roast Date</span>
                            <span class="font-mono font-bold text-foreground text-[10px]" x-text="item.tanggal_roasting"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Expired Date</span>
                            <span class="font-mono font-bold text-red-500 text-[10px]" x-text="item.tanggal_expire"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Stok (Kg)</span>
                            <span class="font-mono font-black text-primary" x-text="item.stok"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-foreground block">Sisa (Gram)</span>
                            <span class="font-mono font-black text-yellow-600" x-text="item.sisa_stok + ' g'"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-[10px] text-muted-foreground block">Status</span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Masuk Gudang
                            </span>
                        </div>
                    </div>

                    @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                    <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-border/20">
                        <button @click="openModal('edit', 'roastedbean', item)" class="flex-1 min-w-[70px] inline-flex items-center justify-center gap-1 px-2 py-1.5 text-[11px] font-bold text-[#8A6B4E] bg-[#8A6B4E]/10 hover:bg-[#8A6B4E]/20 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            <span>Koreksi</span>
                        </button>
                        <template x-if="item.sisa_stok > 0">
                            <button @click="clearResidue(item)" class="flex-1 min-w-[95px] inline-flex items-center justify-center gap-1 px-2 py-1.5 text-[11px] font-bold text-[#526B42] bg-[#526B42]/10 hover:bg-[#526B42]/20 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                                <span>Selesaikan</span>
                            </button>
                        </template>
                        <form :action="'{{ url('/inventory/roasted-bean') }}/' + item.id" method="POST" class="flex-1 min-w-[65px] inline-flex" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data Batch Roasting ini? Total stok Gudang juga akan otomatis berkurang.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 text-[11px] font-bold text-[#8B3A3A] bg-[#8B3A3A]/10 hover:bg-[#8B3A3A]/20 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </template>
        </div>

        <!-- Pagination Controls -->
        <div class="px-4 sm:px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-3">
            <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider text-center sm:text-left">
                Menampilkan <span x-text="dataRoastingBatches.length > 0 ? (roastingBatchPage - 1) * roastingBatchLimit + 1 : 0"></span> - <span x-text="Math.min(roastingBatchPage * roastingBatchLimit, dataRoastingBatches.length)"></span> dari <span x-text="dataRoastingBatches.length"></span> data
            </span>
            <div class="flex items-center justify-center sm:justify-end gap-2 flex-wrap">
                <button
                    type="button"
                    @click="roastingBatchPage = Math.max(1, roastingBatchPage - 1)"
                    :disabled="roastingBatchPage === 1"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Sebelumnya</button>

                <span class="text-xs font-mono font-black text-primary px-2 whitespace-nowrap">Halaman <span x-text="roastingBatchPage"></span>/<span x-text="totalRoastingBatchPages"></span></span>

                <button
                    type="button"
                    @click="roastingBatchPage = Math.min(totalRoastingBatchPages, roastingBatchPage + 1)"
                    :disabled="roastingBatchPage === totalRoastingBatchPages"
                    class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Selanjutnya</button>
            </div>
        </div>
    </div>

    <!-- Tab Content: Produk Kemasan -->
    <div x-cloak x-show="activeTab === 'produk'" x-transition.opacity.duration.300ms class="space-y-4" style="display: none;">

        <!-- Sub-tab Switcher: Kopi Siap Jual vs Kemasan Kosong -->
        <div class="flex bg-muted/60 p-1 rounded-xl border border-border/60 max-w-md">
            <button type="button" @click="subTabProduk = 'siapjual'"
                :class="subTabProduk === 'siapjual' ? 'bg-primary text-white shadow-sm' : 'text-muted-foreground hover:text-foreground'"
                class="flex-1 py-2 text-xs md:text-sm font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                Kopi Siap Jual (<span x-text="dataFinishedGoods.length"></span>)
            </button>
            <button type="button" @click="subTabProduk = 'kemasankosong'"
                :class="subTabProduk === 'kemasankosong' ? 'bg-primary text-white shadow-sm' : 'text-muted-foreground hover:text-foreground'"
                class="flex-1 py-2 text-xs md:text-sm font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                Kemasan Kosong (<span x-text="dataProduk.length"></span>)
            </button>
        </div>

        <!-- Tabel Produk Siap Jual -->
        <div x-cloak x-show="subTabProduk === 'siapjual'" class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="hidden md:table w-full text-left border-collapse table-fixed">
                    <colgroup>
                        <col class="w-3/5">
                        <col class="w-1/5">
                        <col class="w-1/5">
                    </colgroup>
                    <thead>
                        <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                            <th class="p-4">Nama Produk (Kopi & Kemasan)</th>
                            <th class="p-4 text-right">Stok (Pcs)</th>
                            <th class="p-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/30">
                        <template x-for="item in paginatedFinishedGoods" :key="item.id">
                            <tr class="hover:bg-muted/10 transition-colors group">
                                <td class="p-4">
                                    <p class="font-bold text-primary" x-text="item.nama"></p>
                                </td>
                                <td class="p-4 text-right font-mono font-bold" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'">
                                    <span x-text="item.stok"></span> <span class="text-xs font-medium text-muted-foreground">Pcs</span>
                                </td>
                                <td class="p-4 text-center">
                                    <template x-if="item.stok > 10">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-500/10 text-green-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                        </span>
                                    </template>
                                    <template x-if="item.stok > 0 && item.stok <= 10">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500/10 text-yellow-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                        </span>
                                    </template>
                                    <template x-if="item.stok <= 0">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                        </span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="dataFinishedGoods.length === 0">
                            <td colspan="3" class="p-8 text-center text-muted-foreground italic">Belum ada Kopi Siap Jual. Gunakan menu 'Proses Kemas'.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Mobile Card List View -->
            <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
                <template x-for="item in paginatedFinishedGoods" :key="item.id">
                    <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm">
                        <div class="flex justify-between items-start">
                            <p class="font-bold text-primary text-sm" x-text="item.nama"></p>
                            <template x-if="item.stok > 10">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                </span>
                            </template>
                            <template x-if="item.stok > 0 && item.stok <= 10">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-yellow-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                </span>
                            </template>
                            <template x-if="item.stok <= 0">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                </span>
                            </template>
                        </div>
                        <div class="border-t border-border/20 pt-2">
                            <span class="text-[10px] text-muted-foreground block">Stok Saat Ini</span>
                            <span class="font-mono font-bold text-sm" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'" x-text="item.stok + ' Pcs'"></span>
                        </div>
                    </div>
                </template>
                <div x-show="dataFinishedGoods.length === 0" class="p-6 text-center text-muted-foreground italic text-xs">
                    Belum ada Kopi Siap Jual. Gunakan menu 'Proses Kemas'.
                </div>
            </div>

            <!-- Pagination Controls -->
            <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                    Menampilkan <span x-text="dataFinishedGoods.length > 0 ? (finishedGoodsPage - 1) * finishedGoodsLimit + 1 : 0"></span> - <span x-text="Math.min(finishedGoodsPage * finishedGoodsLimit, dataFinishedGoods.length)"></span> dari <span x-text="dataFinishedGoods.length"></span> data
                </span>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="finishedGoodsPage = Math.max(1, finishedGoodsPage - 1)"
                        :disabled="finishedGoodsPage === 1"
                        class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Sebelumnya</button>

                    <span class="text-xs font-mono font-black text-primary px-3 whitespace-nowrap">Halaman <span x-text="finishedGoodsPage"></span> / <span x-text="totalFinishedGoodsPages"></span></span>

                    <button
                        type="button"
                        @click="finishedGoodsPage = Math.min(totalFinishedGoodsPages, finishedGoodsPage + 1)"
                        :disabled="finishedGoodsPage === totalFinishedGoodsPages"
                        class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Selanjutnya</button>
                </div>
            </div>
        </div>

        <!-- Tabel Kemasan Kosong -->
        <div x-cloak x-show="subTabProduk === 'kemasankosong'" class="bg-card border border-border/40 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="hidden md:table w-full text-left border-collapse table-fixed">
                    <colgroup>
                        <col class="w-[40%]">
                        <col class="w-[20%]">
                        <col class="w-[14%]">
                        <col class="w-[16%]">
                        @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                        <col class="w-[10%]">
                        @endif
                    </colgroup>
                    <thead>
                        <tr class="bg-muted/30 border-b border-border/50 text-xs uppercase tracking-wider text-muted-foreground font-bold">
                            <th class="p-4">Nama Kemasan Kosong</th>
                            <th class="p-4">Tipe</th>
                            <th class="p-4 text-right">Stok (Pcs)</th>
                            <th class="p-4 text-center">Status</th>
                            @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                            <th class="p-4 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/30">
                        <template x-for="item in paginatedProduk" :key="item.id">
                            <tr class="hover:bg-muted/10 transition-colors group">
                                <td class="p-4">
                                    <p class="font-bold text-primary" x-text="item.nama"></p>
                                </td>
                                <td class="p-4 align-middle">
                                    <span class="inline-block whitespace-nowrap px-2.5 py-1 bg-accent/10 text-accent text-[10px] font-black rounded-full uppercase tracking-wide" x-text="item.tipe"></span>
                                </td>
                                <td class="p-4 text-right font-mono font-bold" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'">
                                    <span x-text="item.stok"></span> <span class="text-xs font-medium text-muted-foreground">Pcs</span>
                                </td>
                                <td class="p-4 text-center">
                                    <template x-if="item.stok > 10">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-500/10 text-green-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                        </span>
                                    </template>
                                    <template x-if="item.stok > 0 && item.stok <= 10">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500/10 text-yellow-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                        </span>
                                    </template>
                                    <template x-if="item.stok <= 0">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                        </span>
                                    </template>
                                </td>
                                @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-1">
                                        <button @click="openModal('edit', 'produk', item)" class="p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors" title="Koreksi Stok Kemasan">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                                @endif
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <!-- Mobile Card List View -->
            <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
                <template x-for="item in paginatedProduk" :key="item.id">
                    <div class="bg-background border border-border/50 rounded-xl p-4 space-y-3 shadow-sm relative group">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2 py-0.5 bg-accent/10 text-accent text-[9px] font-black rounded-full uppercase tracking-wider" x-text="item.tipe"></span>
                                <p class="font-bold text-primary text-sm mt-1" x-text="item.nama"></p>
                            </div>
                            <template x-if="item.stok > 10">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Aman
                                </span>
                            </template>
                            <template x-if="item.stok > 0 && item.stok <= 10">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-yellow-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Menipis
                                </span>
                            </template>
                            <template x-if="item.stok <= 0">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-red-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Habis
                                </span>
                            </template>
                        </div>
                        <div class="border-t border-border/20 pt-2">
                            <span class="text-[10px] text-muted-foreground block">Stok Saat Ini</span>
                            <span class="font-mono font-bold text-sm" :class="item.stok <= 0 ? 'text-red-500' : 'text-primary'" x-text="item.stok + ' Pcs'"></span>
                        </div>
                        @if(auth()->user() && in_array(strtolower(auth()->user()->role), ['pic', 'operator']))
                        <div class="flex justify-end pt-1">
                            <button @click="openModal('edit', 'produk', item)" class="flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                Koreksi
                            </button>
                        </div>
                        @endif
                    </div>
                </template>
            </div>

            <!-- Pagination Controls -->
            <div class="px-6 py-4 border-t border-border/30 bg-muted/10 flex flex-col sm:flex-row justify-between items-center gap-4">
                <span class="text-xs font-bold text-muted-foreground uppercase tracking-wider">
                    Menampilkan <span x-text="dataProduk.length > 0 ? (produkPage - 1) * produkLimit + 1 : 0"></span> - <span x-text="Math.min(produkPage * produkLimit, dataProduk.length)"></span> dari <span x-text="dataProduk.length"></span> data
                </span>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="produkPage = Math.max(1, produkPage - 1)"
                        :disabled="produkPage === 1"
                        class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Sebelumnya</button>

                    <span class="text-xs font-mono font-black text-primary px-3 whitespace-nowrap">Halaman <span x-text="produkPage"></span> / <span x-text="totalProdukPages"></span></span>

                    <button
                        type="button"
                        @click="produkPage = Math.min(totalProdukPages, produkPage + 1)"
                        :disabled="produkPage === totalProdukPages"
                        class="px-3 py-1.5 text-xs font-bold text-primary hover:text-white hover:bg-primary bg-card disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-card disabled:hover:text-primary rounded-lg border border-border/60 transition-all shadow-sm select-none">Selanjutnya</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pengadaan dihapus sesuai permintaan evaluasi -->

    <!-- Modal Tambah/Edit Green Bean -->
    <div x-show="isModalOpen && activeTab === 'greenbean'" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div @click.away="isModalOpen = false" class="bg-card w-full max-w-lg rounded-2xl shadow-xl border border-border/40 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-heading font-bold text-primary" x-text="isEditMode ? 'Edit Green Bean' : 'Tambah Green Bean'"></h2>
                <button @click="isModalOpen = false" class="text-muted-foreground hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form :action="getFormAction()" method="POST" @submit="validateDate($event)">
                @csrf
                <template x-if="isEditMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="space-y-4">
                    <!-- Jika Edit Mode: Hanya Tampilkan Nama (Read-Only) -->
                    <template x-if="isEditMode">
                        <div class="p-4 bg-primary/5 border border-primary/20 rounded-xl mb-4">
                            <p class="text-xs text-primary font-bold uppercase tracking-widest mb-1">Koreksi Stok Kopi</p>
                            <p class="text-lg font-black text-foreground" x-text="formData.nama + ' - ' + formData.kategori"></p>
                        </div>
                    </template>

                    <!-- Jika Tambah Mode: Tampilkan Dropdown Master Data -->
                    <template x-if="!isEditMode">
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Pilih Biji Kopi Mentah</label>
                            <select name="green_bean_id" x-model="formData.green_bean_id" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                                <option value="" disabled selected>Pilih Kopi dari Master Data...</option>
                                <template x-for="bean in masterGreenBeans" :key="bean.id">
                                    <option :value="bean.id" x-text="bean.nama + ' - ' + bean.kategori"></option>
                                </template>
                            </select>
                            <p class="text-xs text-muted-foreground mt-1 italic">*Jika kopi tidak ada, daftarkan dulu di menu Master Data.</p>
                        </div>
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Jumlah Stok (Kg)</label>
                            <input type="number" min="0" max="100000" step="0.01" onwheel="this.blur()" onkeydown="if(event.key==='-'||event.key==='e'){event.preventDefault();}" oninput="if(this.value < 0) this.value = 0" x-model="formData.stok_kg" placeholder="Contoh: 50" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                            <input type="hidden" name="stok_gram" :value="(formData.stok_kg || 0) * 1000">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1" x-text="isEditMode ? 'Tanggal Pembelian Asli' : 'Tanggal Barang Masuk'"></label>
                            <input type="text" name="tanggal_beli" x-model="formData.tanggal_beli" x-ref="datePicker" x-init="flatpickr($refs.datePicker, { dateFormat: 'd/m/Y', allowInput: true, maxDate: 'today' })" placeholder="dd/mm/yyyy" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        </div>
                        <div class="md:col-span-2 space-y-2 mt-2">
                            <label class="block text-sm font-bold text-foreground mb-1">Total Harga Beli / Nota (Rp)</label>
                            <input type="number"
                                min="0"
                                max="1000000000"
                                step="1000"
                                onwheel="this.blur()"
                                onkeydown="if(event.key==='-'||event.key==='e'){event.preventDefault();}"
                                oninput="if(this.value < 0) this.value = 0"
                                name="total_harga"
                                x-model="formData.total_harga"
                                placeholder="Contoh: 150000"
                                required
                                class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all font-mono">

                            <!-- Kalkulasi otomatis harga per kg -->
                            <div class="p-3 bg-muted/30 rounded-xl mt-2 flex justify-between items-center" x-show="formData.stok_kg > 0 && formData.total_harga > 0">
                                <span class="text-xs font-bold text-muted-foreground uppercase">Kalkulasi Harga per Kg</span>
                                <span class="text-lg font-black text-primary">Rp <span x-text="formatRupiah(Math.round(formData.total_harga / formData.stok_kg))"></span> <span class="text-xs text-muted-foreground font-medium">/ Kg</span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl font-bold text-muted-foreground hover:bg-muted/50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#526B42] text-white rounded-xl font-bold hover:bg-[#3f5232] shadow-md transition-all hover:scale-105" x-text="isEditMode ? 'Simpan Perubahan' : 'Simpan Data'"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah/Edit Roasted Bean -->
    <div x-show="isModalOpen && activeTab === 'roastedbean'" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div @click.away="isModalOpen = false" class="bg-card w-full max-w-lg rounded-2xl shadow-xl border border-border/40 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-heading font-bold text-primary" x-text="isEditMode ? 'Edit Roasted Bean' : 'Tambah Roasted Bean'"></h2>
                <button @click="isModalOpen = false" class="text-muted-foreground hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form :action="getFormAction()" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="space-y-4">
                    <div class="p-4 bg-primary/5 border border-primary/20 rounded-xl mb-4">
                        <p class="text-xs text-primary font-bold uppercase tracking-widest mb-1">Detail Batch (Hanya Koreksi Stok)</p>
                        <p class="text-lg font-black text-foreground" x-text="formData.nama + ' - ' + formData.bentuk"></p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Koreksi Stok (Gram)</label>
                            <input type="number" min="0" max="100000000" onwheel="this.blur()" onkeydown="if(event.key==='-'||event.key==='e'){event.preventDefault();}" oninput="if(this.value < 0) this.value = 0" name="total_stok" x-model="formData.stok_raw" placeholder="Contoh: 15000" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Satuan Dasar</label>
                            <input type="text" value="gram" readonly class="w-full bg-muted border border-border rounded-lg px-4 py-2.5 focus:outline-none text-muted-foreground transition-all">
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl font-bold text-muted-foreground hover:bg-muted/50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#526B42] text-white rounded-xl font-bold hover:bg-[#3f5232] shadow-md transition-all hover:scale-105" x-text="isEditMode ? 'Simpan Perubahan' : 'Simpan Data'"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah/Edit Produk Kemasan -->
    <div x-show="isModalOpen && activeTab === 'produk'" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div @click.away="isModalOpen = false" class="bg-card w-full max-w-lg rounded-2xl shadow-xl border border-border/40 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-heading font-bold text-primary" x-text="isEditMode ? 'Edit Produk Kemasan' : 'Tambah Produk Kemasan'"></h2>
                <button @click="isModalOpen = false" class="text-muted-foreground hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form :action="getFormAction()" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="space-y-4">
                    <div class="p-4 bg-primary/5 border border-primary/20 rounded-xl mb-4">
                        <p class="text-xs text-primary font-bold uppercase tracking-widest mb-1">Detail Produk (Hanya Koreksi Stok & HPP)</p>
                        <p class="text-lg font-black text-foreground" x-text="formData.nama + ' - ' + formData.tipe"></p>
                    </div>
                    <!-- We still need to submit nama_kemasan and tipe for validation, so use hidden fields -->
                    <input type="hidden" name="nama_kemasan" x-model="formData.nama">
                    <input type="hidden" name="tipe" x-model="formData.tipe">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Koreksi Stok (Pcs)</label>
                            <input type="number" min="0" max="1000000" onwheel="this.blur()" onkeydown="if(event.key==='-'||event.key==='e'){event.preventDefault();}" oninput="if(this.value < 0) this.value = 0" name="stok_pcs" x-model="formData.stok" placeholder="Contoh: 100" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">HPP / Harga Beli (Rp)</label>
                            <input type="text"
                                :value="window.formatRupiahString(formData.hpp)"
                                @input="formData.hpp = window.parseRupiahString($event.target.value)"
                                placeholder="Contoh: 5.000"
                                required
                                class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                            <input type="hidden" name="harga_satuan" :value="formData.hpp || ''">
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl font-bold text-muted-foreground hover:bg-muted/50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#526B42] text-white rounded-xl font-bold hover:bg-[#3f5232] shadow-md transition-all hover:scale-105" x-text="isEditMode ? 'Simpan Perubahan' : 'Simpan Data'"></button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Proses Pengemasan -->
    <div x-show="isPackModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div @click.away="isPackModalOpen = false" class="bg-card w-full max-w-lg rounded-2xl shadow-xl border border-border/40 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-heading font-bold text-primary flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m7.5 4.27 9 5.15" />
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                    Proses Pengemasan Otomatis
                </h2>
                <button @click="isPackModalOpen = false" class="text-muted-foreground hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-foreground mb-1">Pilih Roasted Bean</label>
                    <select x-model="packForm.roasted_bean_id" class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        <option value=""> Pilih Kopi Matang </option>
                        <template x-for="item in dataRoastedBean.filter(i => i.stok_raw > 0)" :key="item.id">
                            <option :value="item.id" x-text="item.nama + ' (Stok: ' + item.stok_raw + 'g)'"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-foreground mb-1">Pilih Kemasan Pouch (Target)</label>
                    <select x-model="packForm.packaging_id" @change="onPackagingChange" class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        <option value=""> Pilih Jenis Kemasan </option>
                        <template x-for="item in dataProduk.filter(p => p.tipe !== 'Stiker' && p.berat > 0)" :key="item.id">
                            <option :value="item.id" x-text="item.nama + ' (Stok: ' + item.stok + ' Pcs)'"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-foreground mb-1">Pilih Label / Stiker (Opsional)</label>
                    <select x-model="packForm.sticker_id" class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                        <option value=""> Tanpa Stiker </option>
                        <template x-for="item in dataProduk.filter(p => p.tipe === 'Stiker' || p.berat === 0)" :key="item.id">
                            <option :value="item.id" x-text="item.nama + ' (Stok: ' + item.stok + ' Pcs)'"></option>
                        </template>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-foreground mb-1">Stok Diambil (Gram)</label>
                        <input type="number" min="0" max="10000000" onwheel="this.blur()" onkeydown="if(event.key==='-'||event.key==='e'){event.preventDefault();}" oninput="if(this.value < 0) this.value = 0" x-model="packForm.jumlah_stok_digunakan_gram" placeholder="Contoh: 2500" class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-foreground mb-1">Ukuran Pouch (Gram)</label>
                        <input type="number" min="0" readonly x-model="packForm.ukuran_kemasan_gram" placeholder="Otomatis" class="w-full bg-muted border border-border rounded-lg px-4 py-2.5 focus:outline-none text-muted-foreground transition-all cursor-not-allowed">
                    </div>
                </div>

                <!-- Preview Kalkulasi -->
                <div class="mt-4 p-4 bg-muted/30 border border-border/50 rounded-xl flex justify-between items-center" x-show="packForm.jumlah_stok_digunakan_gram > 0 && packForm.ukuran_kemasan_gram > 0">
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-muted-foreground uppercase">Hasil Kemasan</p>
                        <p class="text-xl font-black text-primary"><span x-text="Math.floor(packForm.jumlah_stok_digunakan_gram / packForm.ukuran_kemasan_gram)"></span> <span class="text-sm">Pcs</span></p>
                    </div>
                    <div class="text-center">
                        <p class="text-[10px] font-bold text-muted-foreground uppercase">Sisa Residu</p>
                        <p class="text-xl font-black text-yellow-600"><span x-text="packForm.jumlah_stok_digunakan_gram % packForm.ukuran_kemasan_gram"></span> <span class="text-sm">Gram</span></p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="isPackModalOpen = false" class="px-5 py-2.5 rounded-xl font-bold text-muted-foreground hover:bg-muted/50 transition-colors">Batal</button>
                    <button type="button" @click="submitPackaging" class="px-5 py-2.5 bg-primary text-primary-foreground rounded-xl font-bold hover:bg-primary/90 shadow-md transition-all hover:scale-105" :disabled="isPackLoading">
                        <span x-show="!isPackLoading">Kemas</span>
                        <span x-show="isPackLoading" class="animate-pulse">Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Restok Kemasan Kosong (+ Stok) -->
    <div x-show="isRestockPackModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div @click.away="isRestockPackModalOpen = false" class="bg-card w-full max-w-lg rounded-2xl shadow-xl border border-border/40 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-heading font-bold text-primary flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                    Tambah Stock Kemasan
                </h2>
                <button @click="isRestockPackModalOpen = false" class="text-muted-foreground hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form action="{{ route('inventory.restock-packaging') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-foreground mb-1">Pilih Jenis Kemasan / Stiker</label>
                        <select name="packaging_id" x-model="restockPackForm.packaging_id" @change="onRestockPackagingSelect()" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all">
                            <option value="" disabled selected>Pilih Kemasan dari Master Data...</option>
                            <template x-for="item in dataProduk" :key="item.id">
                                <option :value="item.id" x-text="item.nama + ' (' + item.tipe + ') - Sisa: ' + item.stok + ' pcs'"></option>
                            </template>
                        </select>
                        <p class="text-xs text-muted-foreground mt-1 italic">*Jika jenis kemasan belum ada, daftarkan dulu di menu Master Data.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Jumlah Tambahan (Pcs)</label>
                            <input type="number" min="1" max="1000000" onwheel="this.blur()" name="tambah_stok_pcs" x-model.number="restockPackForm.tambah_stok_pcs" placeholder="Contoh: 100" required class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-foreground mb-1">Total Harga Beli (Rp) <span class="text-red-500">*</span></label>
                            <input type="text" required :value="window.formatRupiahString(restockPackForm.harga_total_pembelian)" @input="restockPackForm.harga_total_pembelian = window.parseRupiahString($event.target.value)" placeholder="Contoh: 150.000" class="w-full bg-background border border-border rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary/50 text-foreground transition-all font-mono">
                            <input type="hidden" name="harga_total_pembelian" :value="restockPackForm.harga_total_pembelian !== '' && restockPackForm.harga_total_pembelian !== null && restockPackForm.harga_total_pembelian !== undefined ? restockPackForm.harga_total_pembelian : ''">
                        </div>
                    </div>
                    <div class="p-3 bg-muted/30 border border-border/40 rounded-xl text-xs space-y-1.5" x-show="restockPackForm.packaging_id">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground font-bold">Stok & HPP Saat Ini:</span>
                            <span class="font-mono font-bold text-foreground" x-text="Number(restockPackForm.stok_saat_ini || 0) + ' Pcs  Rp ' + formatRupiah(Number(restockPackForm.harga_saat_ini || 0)) + '/pcs'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground font-bold">Stok Baru Setelah Ditambah:</span>
                            <span class="font-mono font-black text-secondary" x-text="(Number(restockPackForm.stok_saat_ini || 0) + Number(restockPackForm.tambah_stok_pcs || 0)) + ' Pcs'"></span>
                        </div>
                        <div class="flex justify-between" x-show="restockPackForm.tambah_stok_pcs > 0 && restockPackForm.harga_total_pembelian !== '' && restockPackForm.harga_total_pembelian !== null">
                            <span class="text-muted-foreground font-bold">HPP Rata-Rata Baru (Weighted Avg):</span>
                            <span class="font-mono font-black text-primary" x-text="'Rp ' + formatRupiah(getWeightedAvgPreview()) + ' / Pcs'"></span>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="isRestockPackModalOpen = false" class="px-5 py-2.5 rounded-xl font-bold text-muted-foreground hover:bg-muted/50 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#526B42] text-white rounded-xl font-bold hover:bg-[#3f5232] shadow-md transition-all hover:scale-105">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification Toast -->
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-8 scale-95" x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 transform translate-y-0 scale-100" x-transition:leave-end="opacity-0 transform translate-y-8 scale-95"
        class="fixed bottom-10 right-10 px-6 py-4 rounded-xl shadow-2xl flex items-center space-x-4 z-[100] border border-white/20"
        :class="toast.type === 'success' ? 'bg-[#526B42] text-white shadow-[#526B42]/40' : 'bg-red-600 text-white shadow-red-600/40'">
        <div class="bg-white/20 p-2 rounded-lg">
            <svg x-show="toast.type === 'success'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-white drop-shadow-md">
                <polyline points="20 6 9 17 4 12" />
            </svg>
            <svg x-show="toast.type === 'error'" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-white drop-shadow-md">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <div class="flex flex-col">
            <span class="font-black text-sm uppercase tracking-widest leading-none drop-shadow-sm" x-text="toast.type === 'success' ? 'TRANSMISI DATA SUKSES' : 'TRANSMISI DATA GAGAL'"></span>
            <span class="text-[10px] font-bold opacity-90 mt-1.5 font-mono" x-text="toast.msg"></span>
        </div>
    </div>

</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('gudangData', () => ({
            activeTab: new URLSearchParams(window.location.search).get('tab') || 'greenbean',
            subTabProduk: new URLSearchParams(window.location.search).get('subtab') || 'siapjual',
            isModalOpen: false,
            isRestockPackModalOpen: false,
            restockPackForm: {
                packaging_id: '',
                tambah_stok_pcs: '',
                harga_total_pembelian: '',
                stok_saat_ini: 0
            },
            isEditMode: false,
            editId: null,
            formData: {},

            isPackModalOpen: false,
            isPackLoading: false,
            packForm: {
                roasted_bean_id: '',
                packaging_id: '',
                sticker_id: '',
                jumlah_stok_digunakan_gram: '',
                ukuran_kemasan_gram: ''
            },
            toast: {
                show: false,
                msg: '',
                type: 'success'
            },

            showToast(msg, type = 'success') {
                this.toast = {
                    show: true,
                    msg,
                    type
                };
                setTimeout(() => this.toast.show = false, 4000);
            },

            // Backend Data
            dataGreenBean: @json($greenBeans),
            masterGreenBeans: @json($masterGreenBeans),
            dataRoastedBean: @json($roastedBeans),
            dataRoastingBatches: @json($roastingBatches),
            dataProduk: @json($packagings),
            dataFinishedGoods: @json($finishedGoods ?? []),

            // Pagination States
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

            roastingBatchPage: 1,
            roastingBatchLimit: 10,
            get totalRoastingBatchPages() {
                return Math.ceil(this.dataRoastingBatches.length / this.roastingBatchLimit) || 1;
            },
            get paginatedRoastingBatches() {
                this.roastingBatchPage = Math.min(Math.max(1, this.roastingBatchPage), this.totalRoastingBatchPages);
                const start = (this.roastingBatchPage - 1) * this.roastingBatchLimit;
                return this.dataRoastingBatches.slice(start, start + this.roastingBatchLimit);
            },

            finishedGoodsPage: 1,
            finishedGoodsLimit: 10,
            get totalFinishedGoodsPages() {
                return Math.ceil(this.dataFinishedGoods.length / this.finishedGoodsLimit) || 1;
            },
            get paginatedFinishedGoods() {
                this.finishedGoodsPage = Math.min(Math.max(1, this.finishedGoodsPage), this.totalFinishedGoodsPages);
                const start = (this.finishedGoodsPage - 1) * this.finishedGoodsLimit;
                return this.dataFinishedGoods.slice(start, start + this.finishedGoodsLimit);
            },

            produkPage: 1,
            produkLimit: 10,
            get totalProdukPages() {
                return Math.ceil(this.dataProduk.length / this.produkLimit) || 1;
            },
            get paginatedProduk() {
                this.produkPage = Math.min(Math.max(1, this.produkPage), this.totalProdukPages);
                const start = (this.produkPage - 1) * this.produkLimit;
                return this.dataProduk.slice(start, start + this.produkLimit);
            },

            getTabName() {
                if (this.activeTab === 'greenbean') return 'Green Bean';
                if (this.activeTab === 'roastedbean') return 'Roasted Bean';
                if (this.activeTab === 'finishedgoods') return 'Finished Goods';
                return 'Produk';
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            },

            openModal(mode, tab, item = null) {
                this.activeTab = tab || this.activeTab;
                this.isEditMode = (mode === 'edit');
                if (this.isEditMode && item) {
                    this.editId = item.id;
                    this.formData = {
                        ...item
                    };
                    if (this.activeTab === 'greenbean') {
                        this.formData.stok_kg = (item.stok_raw / 1000) || 0;
                    }
                    if (this.activeTab === 'roastedbean') {
                        this.formData.stok_raw = item.sisa_stok || 0;
                    }
                } else {
                    this.editId = null;
                    this.formData = {};
                }
                this.isModalOpen = true;
            },

            openPackModal() {
                this.isPackModalOpen = true;
                this.packForm = {
                    roasted_bean_id: '',
                    packaging_id: '',
                    sticker_id: '',
                    jumlah_stok_digunakan_gram: '',
                    ukuran_kemasan_gram: ''
                };
            },

            openRestockPackModal() {
                this.isRestockPackModalOpen = true;
                this.restockPackForm = {
                    packaging_id: '',
                    tambah_stok_pcs: '',
                    harga_total_pembelian: '',
                    stok_saat_ini: 0,
                    harga_saat_ini: 0
                };
            },

            onRestockPackagingSelect() {
                const selected = this.dataProduk.find(p => p.id == this.restockPackForm.packaging_id);
                this.restockPackForm.stok_saat_ini = selected ? Number(selected.stok || 0) : 0;
                this.restockPackForm.harga_saat_ini = selected ? Number(selected.hpp || 0) : 0;
            },

            getWeightedAvgPreview() {
                const stokLama = Number(this.restockPackForm.stok_saat_ini || 0);
                const hargaLama = Number(this.restockPackForm.harga_saat_ini || 0);
                const tambahan = Number(this.restockPackForm.tambah_stok_pcs || 0);
                const totalBeliBaru = Number(this.restockPackForm.harga_total_pembelian || 0);
                const totalStok = stokLama + tambahan;
                if (totalStok <= 0) return 0;
                return Math.round(((stokLama * hargaLama) + totalBeliBaru) / totalStok);
            },

            onPackagingChange() {
                if (!this.packForm.packaging_id) {
                    this.packForm.ukuran_kemasan_gram = '';
                    return;
                }
                // Find the selected packaging from dataProduk
                const selected = this.dataProduk.find(p => p.id == this.packForm.packaging_id);
                if (selected && selected.berat) {
                    this.packForm.ukuran_kemasan_gram = selected.berat;
                }
            },

            async submitPackaging() {
                if (!this.packForm.roasted_bean_id || !this.packForm.packaging_id || !this.packForm.jumlah_stok_digunakan_gram || !this.packForm.ukuran_kemasan_gram) {
                    this.showToast('Gagal: Semua kolom form harus diisi.', 'error');
                    return;
                }

                this.isPackLoading = true;
                try {
                    const res = await fetch('{{ url('/internal-api/pengemasan/process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(this.packForm)
                    });

                    const data = await res.json();

                    if (res.ok) {
                        this.isPackModalOpen = false;
                        const qty = data.data.hasil_kemasan_pcs;
                        this.showToast(`Berhasil! ${qty} kemasan ditambahkan. Sisa residu: ${data.data.sisa_gram_dicatat} gram.`, 'success');
                        setTimeout(() => {
                            const url = new URL(window.location.href);
                            url.searchParams.set('tab', 'produk');
                            window.location.href = url.toString();
                        }, 2500);
                    } else {
                        this.showToast('Gagal: ' + data.message, 'error');
                    }
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan.', 'error');
                } finally {
                    this.isPackLoading = false;
                }
            },

            validateDate(event) {
                if (this.activeTab === 'greenbean' && this.formData.tanggal_beli) {
                    const parts = this.formData.tanggal_beli.split('/');
                    if (parts.length === 3) {
                        const day = parseInt(parts[0], 10);
                        const month = parseInt(parts[1], 10) - 1;
                        const year = parseInt(parts[2], 10);

                        const inputDate = new Date(year, month, day);
                        const today = new Date();
                        today.setHours(23, 59, 59, 999);

                        if (inputDate > today) {
                            event.preventDefault();
                            this.showToast('Tanggal tidak boleh melebihi hari ini!', 'error');
                            return false;
                        }
                    }
                }
                return true;
            },

            getFormAction() {
                let base = '';
                if (this.activeTab === 'greenbean') base = '{{ url('/inventory/green-bean') }}';
                if (this.activeTab === 'roastedbean') base = '{{ url('/inventory/roasted-bean') }}';
                if (this.activeTab === 'produk') base = '{{ url('/inventory/packaging') }}';

                if (this.isEditMode && this.editId) return base + '/' + this.editId;
                return base;
            },

            async clearResidue(item) {
                if (!confirm(`Apakah Anda yakin ingin membuang sisa stok ${item.sisa_stok}g dari batch ini? (Tindakan ini akan dicatat sebagai penyusutan).`)) {
                    return;
                }

                try {
                    const res = await fetch('{{ url('/internal-api/pengemasan/clear-residue') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            batch_id: item.id,
                            roasted_bean_id: item.roasted_bean_id || item.id
                        })
                    });

                    const data = await res.json();
                    if (res.ok) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message || 'Terjadi kesalahan.');
                    }
                } catch (e) {
                    alert('Terjadi kesalahan jaringan.');
                }
            }
        }));
    });
</script>
@endpush
@endsection