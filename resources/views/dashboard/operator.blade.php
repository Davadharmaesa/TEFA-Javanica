<div class="space-y-6" x-data="operatorClock()">
    <!-- Header Section (Sesuai Screenshot) -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-border pb-4">
        <div>
            <!-- Green Dot and SISTEM ONLINE -->
            <div class="flex items-center gap-2 mb-1">
                <span class="flex h-3 w-3 relative">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-secondary"></span>
                </span>
                <span class="text-xs font-mono font-bold text-secondary uppercase tracking-widest text-[#526B42]">Sistem Online</span>
            </div>
            <!-- Title -->
            <h1 class="text-3xl font-heading font-black text-primary tracking-tight">Beranda Operator Terminal</h1>
            <!-- Subtitle -->
            <p class="text-muted-foreground font-sans text-sm mt-1">
                Pusat Kendali Mesin Sangrai & Pencatatan Inventaris Barang Jadi.
            </p>
        </div>
        
        <!-- Right side: Realtime Time & Date -->
        <div class="text-left md:text-right">
            <!-- Time -->
            <p class="text-2xl font-mono font-black text-primary" x-text="currentTime">
                {{ \Carbon\Carbon::now()->format('H.i.s') }}
            </p>
            <!-- Date -->
            <p class="text-xs font-bold text-muted-foreground uppercase tracking-widest mt-1">
                {{ Str::upper(\Carbon\Carbon::now()->translatedFormat('l, j F Y')) }}
            </p>
        </div>
    </div>

    <!-- Top Metrics Row -->
    <div class="grid grid-cols-3 gap-2 sm:gap-6">
        <!-- Card 1 -->
        <div class="bg-card rounded-xl p-3 sm:p-6 border border-border shadow-sm flex flex-col justify-between group transition-all hover:shadow-md">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div>
                    <h3 class="text-primary/80 font-bold uppercase tracking-tighter text-[9px] sm:text-xs mb-1 truncate">Biji Mentah</h3>
                    <div class="flex items-baseline gap-1 text-primary">
                        <span class="text-base sm:text-4xl font-mono font-extrabold">{{ $total_stok_biji_mentah }}</span>
                        <span class="text-xs sm:text-lg font-bold font-sans">kg</span>
                    </div>
                </div>
                <div class="hidden sm:block p-2 border border-border text-primary rounded-md shadow-sm bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <div class="hidden sm:flex items-center text-[11px] font-bold uppercase tracking-widest text-secondary mt-2">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>Real-time <span class="text-muted-foreground">dari rak</span></span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-card rounded-xl p-3 sm:p-6 border border-border shadow-sm flex flex-col justify-between group transition-all hover:shadow-md">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div>
                    <h3 class="text-primary/80 font-bold uppercase tracking-tighter text-[9px] sm:text-xs mb-1 truncate">Kopi Matang</h3>
                    <div class="flex items-baseline gap-1 text-primary">
                        <span class="text-base sm:text-4xl font-mono font-extrabold">{{ $total_kopi_matang }}</span>
                        <span class="text-xs sm:text-lg font-bold font-sans">kg</span>
                    </div>
                </div>
                <div class="hidden sm:block p-2 border border-border text-primary rounded-md shadow-sm bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </div>
            </div>
            <div class="hidden sm:flex items-center text-[11px] font-bold uppercase tracking-widest text-secondary mt-2">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>Siap transfer</span>
            </div>
        </div>

        <!-- Card 3: BURNOFF -->
        <div class="bg-card rounded-xl p-3 sm:p-6 border border-border shadow-sm flex flex-col justify-between group transition-all hover:shadow-md">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div>
                    <h3 class="text-primary/80 font-bold uppercase tracking-tighter text-[9px] sm:text-xs mb-1 truncate">Penyusutan</h3>
                    <div class="flex items-baseline gap-1 text-primary ">
                        <span class="text-base sm:text-4xl font-mono font-extrabold">{{ $avg_burnoff }}</span>
                        <span class="text-xs sm:text-lg font-bold font-sans">%</span>
                    </div>
                </div>
                <div class="hidden sm:block p-2 border border-border text-primary rounded-md shadow-sm bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors">
                    <!-- Burnoff Trend Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
            <div class="hidden sm:flex items-center text-[11px] font-bold uppercase tracking-widest text-accent mt-2">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                <span>Kualitas Sangrai</span>
            </div>
        </div>
    </div>

    <!-- Mobile Tab Switcher (Khusus Layar HP < lg) -->
    <div class="lg:hidden flex bg-muted/60 p-1 rounded-xl mb-4 border border-border/60">
        <button type="button" @click="mobileTab = 'overview'" 
                :class="mobileTab === 'overview' ? 'bg-primary text-white shadow-sm' : 'text-muted-foreground hover:text-foreground'" 
                class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Operasional
        </button>
        <button type="button" @click="mobileTab = 'history'" 
                :class="mobileTab === 'history' ? 'bg-primary text-white shadow-sm' : 'text-muted-foreground hover:text-foreground'" 
                class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Histori Roasting ({{ count($recent_logs) }})
        </button>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- Left Side: Warning & Actions -->
        <div x-show="mobileTab === 'overview' || window.innerWidth >= 1024" class="lg:col-span-2 flex flex-col gap-6">
            
            <!-- Warning Box -->
            @if($stok_menipis->isNotEmpty())
                <div class="bg-red-50 dark:bg-[#3d211e] border border-red-200 dark:border-[#612b27] rounded-xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-4 text-red-600">
                        <h3 class="text-xl font-bold">Perhatian Dibutuhkan</h3>
                    </div>

                    <h4 class="text-red-700 font-bold mb-4 text-sm">
                        Stok Menipis (&lt; 5kg)
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($stok_menipis as $item)
                            <div class="bg-white border border-red-100 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-bold">{{ $item['name'] }}</p>
                                    <p class="text-xs uppercase">{{ $item['type'] }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xl font-bold">{{ $item['amount'] }}</span>
                                    <span class="text-sm">{{ $item['unit'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-green-50 dark:bg-[#1f2e1f] border border-green-200 dark:border-[#2e4a2e] rounded-xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-4 text-green-700">
                        <h3 class="text-xl font-bold">Monitor Bahan Baku</h3>
                    </div>

                    <h4 class="text-green-700 font-bold mb-2 text-sm">
                        Kapasitas Produksi Optimal
                    </h4>

                    <div class="bg-white dark:bg-[#1a241a] border border-green-100 rounded-lg p-4 text-center">
                        <p class="font-bold text-green-800">
                            Seluruh jenis kopi di gudang tersedia melimpah!
                        </p>
                        <p class="text-sm text-green-700 mt-1">
                            Siap dieksekusi oleh mesin roasting tanpa batas cadangan minimum.
                        </p>
                    </div>
                </div>
            @endif

            <!-- Quick Actions Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <a href="{{ url('/production') }}" class="bg-card hover:bg-muted border border-border rounded-xl p-5 flex flex-col items-center justify-center gap-3 transition shadow-sm text-primary group">
                    <div class="p-2 border border-border text-primary rounded-md bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors shadow-sm">
                        <!-- Roasting/Flame Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9.879z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold font-sans uppercase tracking-tighter text-center">Roasting Baru</span>
                </a>
                <a href="{{ url('/inventory') }}" class="bg-card hover:bg-muted border border-border rounded-xl p-5 flex flex-col items-center justify-center gap-3 transition shadow-sm text-primary group">
                    <div class="p-2 border border-border text-primary rounded-md bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors shadow-sm">
                        <!-- Box/Warehouse Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <span class="text-xs font-bold font-sans uppercase tracking-tighter text-center">Kelola Gudang</span>
                </a>
                <a href="{{ url('/log-kerja') }}" class="bg-card hover:bg-muted border border-border rounded-xl p-5 flex flex-col items-center justify-center gap-3 transition shadow-sm text-primary group">
                    <div class="p-2 border border-border text-primary rounded-md bg-background group-hover:bg-primary group-hover:text-primary-foreground transition-colors shadow-sm">
                        <!-- Clipboard/History Kerja Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <span class="text-xs font-bold font-sans uppercase tracking-tighter text-center">History Kerja Pekerja</span>
                </a>
            </div>
            
            <!-- Antrean MTO Section -->
            <div class="mt-8 bg-card border border-border shadow-sm rounded-xl overflow-hidden">
                <div class="p-4 border-b border-border bg-muted/20 flex items-center gap-3">
                    <div class="p-1.5 bg-primary/10 text-primary rounded-md shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="font-heading font-bold text-lg text-primary uppercase tracking-tighter">Antrean Pesanan MTO (Pre-Order)</h2>
                </div>
                <div class="p-0 overflow-x-auto">
                    @if(isset($antrean_mto) && $antrean_mto->count() > 0)
                        <table class="w-full text-left border-collapse min-w-max">
                            <thead>
                                <tr class="bg-muted/30 text-[10px] uppercase tracking-widest text-muted-foreground">
                                    <th class="p-3 border-b border-border font-bold">Target Selesai</th>
                                    <th class="p-3 border-b border-border font-bold">Pelanggan</th>
                                    <th class="p-3 border-b border-border font-bold">Pesanan</th>
                                    <th class="p-3 border-b border-border font-bold">Qty</th>
                                    <th class="p-3 border-b border-border font-bold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($antrean_mto as $mto)
                                    <tr class="hover:bg-muted/20 transition-colors group">
                                        <td class="p-3 border-b border-border/50 text-xs font-mono text-primary font-bold">
                                            {{ $mto->tanggal_pesanan ? \Carbon\Carbon::parse($mto->tanggal_pesanan)->format('d M Y') : '-' }}
                                        </td>
                                        <td class="p-3 border-b border-border/50 text-sm font-bold text-primary">{{ $mto->nama_pesanan }}</td>
                                        <td class="p-3 border-b border-border/50 text-sm text-muted-foreground">
                                            {{ $mto->roastedBean->nama_kopi ?? 'Kopi' }}
                                            @if($mto->packaging)
                                                - {{ $mto->packaging->nama_kemasan }}
                                            @endif
                                        </td>
                                        <td class="p-3 border-b border-border/50 text-sm font-bold text-primary">{{ $mto->jumlah_pcs }} Pcs</td>
                                        <td class="p-3 border-b border-border/50 text-right">
                                            @if(strtolower($mto->status_pengiriman) === 'menunggu konfirmasi')
                                                <form action="{{ route('sales.update-status', $mto->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_pengiriman" value="Diproses">
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-orange-500 text-white hover:bg-orange-600 transition-colors shadow-sm" onclick="return confirm('Mulai proses pesanan ini?')">
                                                        Mulai Proses
                                                    </button>
                                                </form>
                                            @elseif(strtolower($mto->status_pengiriman) === 'diproses')
                                                <form action="{{ route('sales.update-status', $mto->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status_pengiriman" value="Siap Diambil">
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-secondary text-secondary-foreground hover:bg-secondary/90 transition-colors shadow-sm" onclick="return confirm('Pesanan ini sudah selesai di-roasting dan siap diambil?')">
                                                        Tandai Selesai
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-8 text-center text-muted-foreground flex flex-col items-center justify-center">
                            <svg class="w-10 h-10 mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm font-bold">Tidak ada antrean MTO</p>
                            <p class="text-xs mt-1">Tim produksi bisa fokus pada penyangraian stok reguler.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Side: History -->
        <div x-show="mobileTab === 'history' || window.innerWidth >= 1024" class="bg-card border border-border rounded-xl shadow-sm p-6 lg:h-full flex flex-col">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-background border border-border text-primary rounded-md shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h2 class="font-heading font-bold text-lg text-primary uppercase tracking-tighter">History Roasting</h2>
                </div>
            </div>
            
            <div class="flex-1 space-y-6 relative">
                @foreach($recent_logs as $log)
                    <div class="relative flex items-start gap-4">
                        <div class="w-10 h-10 bg-card border border-border rounded-full flex items-center justify-center text-primary shrink-0 z-10 shadow-sm relative left-0.5 shadow-sm">
                            <!-- Roasting/Flame Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                                <path d="M9.879 16.121A3 3 0 1012.015 11L11 14H9.879z" />
                            </svg>
                        </div>
                        <div class="pt-0.5 pl-1 pb-1 flex-1">
                            <p class="text-sm font-bold text-primary leading-tight mb-1">{{ $log['type'] }}</p>
                            <p class="text-[13px] text-muted-foreground leading-snug mb-2 font-sans">{{ $log['description'] }}</p>
                            <p class="font-mono text-[10px] uppercase font-bold text-muted-foreground">{{ $log['time'] }} oleh {{ $log['user'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ url('/production') }}" class="w-full mt-4 py-2 text-center text-xs font-bold uppercase tracking-widest text-primary border border-border hover:bg-muted rounded-md transition-all">Buka Lab Produksi</a>
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('operatorClock', () => ({
            mobileTab: 'overview',
            currentTime: '',
            init() {
                this.updateTime();
                setInterval(() => this.updateTime(), 1000);
            },
            updateTime() {
                const now = new Date();
                const pad = (n) => String(n).padStart(2, '0');
                this.currentTime = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
            }
        }));
    });
</script>
@endpush
