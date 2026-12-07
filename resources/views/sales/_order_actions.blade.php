@php
    $isMobile = $isMobile ?? false;
    $isCompleted = $order['status'] === 'Selesai' && ($order['pickup_status'] ?? 'Belum Diambil') === 'Sudah Diambil';
    $isFullySettled = strtolower($order['payment_status']) === 'lunas' && $isCompleted;
    $isPic = Auth::check() && Auth::user()->role === 'PIC';
@endphp

@if(($order['remaining_amount'] ?? 0) > 0)
    <button type="button"
            @click="openPayment({ id: {{ $order['raw_id'] }}, customer: @js($order['customer_name']), total: {{ $order['total_price'] }}, paid: {{ $order['paid_amount'] ?? 0 }}, remaining: {{ $order['remaining_amount'] ?? 0 }}, deadline: @js(($order['payment_deadline'] ?? null)?->format('Y-m-d')) })"
            class="{{ $isMobile ? 'flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#526B42] bg-[#526B42]/5 hover:bg-[#526B42]/10 rounded-lg transition-colors' : 'p-1.5 text-[#526B42] hover:text-[#3d5130] hover:bg-[#526B42]/10 rounded-md transition-colors' }}"
            title="Tambah Pembayaran">
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $isMobile ? 14 : 18 }}" height="{{ $isMobile ? 14 : 18 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 12h8"></path><path d="M12 8v8"></path></svg>
        @if($isMobile)<span>Bayar</span>@endif
    </button>
@endif

@if(!$isCompleted)
    @php
        $nextStatus = match ($order['status']) {
            'Menunggu Konfirmasi' => ['label' => 'Proses', 'status' => 'Diproses', 'pickup' => 'Belum Diambil', 'cls' => 'bg-blue-500/10 text-blue-700 hover:bg-blue-600 hover:text-white border-blue-500/20'],
            'Diproses' => ['label' => 'Siap Diambil', 'status' => 'Siap Diambil', 'pickup' => 'Belum Diambil', 'cls' => 'bg-primary/10 text-primary hover:bg-primary hover:text-primary-foreground border-primary/20'],
            default => ['label' => 'Sudah Diambil', 'status' => 'Selesai', 'pickup' => 'Sudah Diambil', 'cls' => 'bg-green-600/10 text-green-700 hover:bg-green-600 hover:text-white border-green-600/20'],
        };
    @endphp
    <form action="{{ route('sales.update-status', $order['raw_id']) }}" method="POST" class="inline">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status_pengiriman" value="{{ $nextStatus['status'] }}">
        <input type="hidden" name="status_pengambilan" value="{{ $nextStatus['pickup'] }}">
        <button type="submit"
                class="px-2.5 py-1 rounded-lg border text-[10px] font-black uppercase tracking-wider transition-colors whitespace-nowrap {{ $nextStatus['cls'] }}"
                title="Lanjutkan status ke {{ $nextStatus['status'] }}">
            {{ $nextStatus['label'] }}
        </button>
    </form>
@elseif($isFullySettled && !$isPic)
    <span class="px-2 py-1 text-[10px] font-bold text-muted-foreground uppercase tracking-wider">Tuntas</span>
@endif

@if(strtolower($order['payment_status']) !== 'lunas' || $isPic)
    <a href="{{ route('sales.edit', $order['raw_id']) }}"
       class="{{ $isMobile ? 'flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8A6B4E] bg-[#8A6B4E]/5 hover:bg-[#8A6B4E]/10 rounded-lg transition-colors' : 'p-1.5 text-[#8A6B4E] hover:text-[#526B42] hover:bg-[#526B42]/10 rounded-md transition-colors' }}"
       title="Edit Pesanan">
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $isMobile ? 14 : 18 }}" height="{{ $isMobile ? 14 : 18 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
        @if($isMobile)<span>Edit</span>@endif
    </a>
@endif

@if(!$isFullySettled || $isPic)
    <form action="{{ route('sales.destroy', $order['raw_id']) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan ini?');">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="{{ $isMobile ? 'flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-[#8B3A3A] bg-[#8B3A3A]/5 hover:bg-[#8B3A3A]/10 rounded-lg transition-colors' : 'p-1.5 text-[#8B3A3A] hover:text-red-600 hover:bg-red-600/10 rounded-md transition-colors' }}"
                title="Hapus / Batalkan Pesanan">
            <svg xmlns="http://www.w3.org/2000/svg" width="{{ $isMobile ? 14 : 18 }}" height="{{ $isMobile ? 14 : 18 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>@if(!$isMobile)<line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line>@endif</svg>
            @if($isMobile)<span>Batal</span>@endif
        </button>
    </form>
@endif
