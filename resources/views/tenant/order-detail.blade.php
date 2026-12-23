@extends('layouts.app')
@section('title', 'Detail Pesanan - SmartKantin')
@section('shell-class', 'bg-white')
@section('nav', 'tenant')
@section('nav-active', 'pesanan')

@section('content')
<div class="min-h-screen bg-white flex flex-col lg:max-w-2xl lg:mx-auto lg:w-full lg:pt-4">
    <x-statusbar />
    <x-topbar title="Detail Pesanan" :back="route('tenant.orders')" />

    <div class="flex-1 px-5">

        <div class="bg-brand-light rounded-2xl p-4 flex items-start justify-between">
            <div>
                <h1 class="text-[22px] font-extrabold">#{{ $order->code }}</h1>
                <p class="text-muted text-[13px] mt-0.5">{{ $order->created_at->format('H:i') }} &middot; {{ $order->created_at->translatedFormat('j F Y') }}</p>
            </div>
            <div class="text-right">
                <span class="text-[12px] font-semibold bg-white text-muted px-2 py-1 rounded-md">Meja {{ $order->table_number }}</span>
                <p class="mt-2 font-bold text-[14px] {{ $order->is_paid ? 'text-success' : 'text-brand' }}">
                    {{ $order->is_paid ? 'Sudah dibayar (' . $order->payment_method . ')' : 'Belum dibayar' }}
                </p>
            </div>
        </div>

        <h2 class="font-extrabold text-[16px] mt-5 mb-3">Rincian Pesanan</h2>
        <div class="rounded-2xl border border-line divide-y divide-line">
            @foreach ($order->items as $item)
                <div class="flex items-start gap-3 p-4">
                    <span class="text-brand font-extrabold text-[15px] w-7 shrink-0">{{ $item->qty }}&times;</span>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-[15px] leading-tight">{{ $item->name }}</h3>
                        @if ($item->note)
                            <p class="text-muted text-[12.5px] mt-0.5">Catatan: {{ $item->note }}</p>
                        @endif
                    </div>
                    <span class="font-extrabold text-[15px]">@rp($item->lineTotal())</span>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border border-line p-4 mt-4">
            <div class="flex justify-between text-[14px] text-muted">
                <span>Subtotal</span><span class="text-ink font-semibold">@rp($order->subtotal)</span>
            </div>
            <div class="flex justify-between text-[14px] text-muted mt-1.5">
                <span>Biaya layanan</span><span class="text-ink font-semibold">@rp($order->service_fee)</span>
            </div>
            <div class="border-t border-line mt-3 pt-3 flex justify-between items-center">
                <span class="font-extrabold text-[16px]">Total</span>
                <span class="font-extrabold text-[17px] text-brand">@rp($order->total)</span>
            </div>
        </div>
    </div>

    @if ($order->status === 'new')
        <div class="px-5 pt-4 pb-[calc(1.25rem+env(safe-area-inset-bottom))] border-t border-line mt-5">
            <p class="text-center text-muted text-[13px] mb-3">Perbarui status untuk memberi tahu pembeli</p>
            <form action="{{ route('tenant.orders.accept', $order) }}" method="POST">
                @csrf
                <button class="w-full bg-brand text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">Terima</button>
            </form>
            <form action="{{ route('tenant.orders.reject', $order) }}" method="POST" class="mt-3" data-confirm="Tolak pesanan ini?" data-confirm-text="Pesanan akan ditandai ditolak." data-confirm-icon="warning" data-confirm-ok="Ya, tolak">
                @csrf
                <button class="w-full bg-brand-light text-brand font-bold text-[16px] rounded-2xl py-4 active:scale-[0.98] transition">Tolak</button>
            </form>
        </div>
    @elseif ($order->status === 'preparing')
        <div class="px-5 pt-4 pb-[calc(1.25rem+env(safe-area-inset-bottom))] border-t border-line mt-5">
            <p class="text-center text-muted text-[13px] mb-3">Pesanan sedang disiapkan. Tandai bila sudah siap diambil pembeli.</p>
            <form action="{{ route('tenant.orders.ready', $order) }}" method="POST">
                @csrf
                <button class="w-full bg-brand text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
                    <i class="mdi mdi-bell-ring-outline"></i> Tandai Siap Diambil
                </button>
            </form>
        </div>
    @elseif ($order->status === 'ready')
        <div class="px-5 pt-4 pb-[calc(1.25rem+env(safe-area-inset-bottom))] border-t border-line mt-5">
            <p class="text-center text-muted text-[13px] mb-3">Pesanan siap. Tandai selesai setelah pembeli mengambilnya.</p>
            <form action="{{ route('tenant.orders.done', $order) }}" method="POST">
                @csrf
                <button class="w-full bg-success text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
                    <i class="mdi mdi-check-circle-outline"></i> Tandai Selesai
                </button>
            </form>
        </div>
    @else
        <div class="px-5 pt-4 pb-[calc(1.25rem+env(safe-area-inset-bottom))] border-t border-line mt-5">
            <div class="w-full text-center font-bold text-[15px] rounded-2xl py-4 {{ $order->status === 'rejected' ? 'bg-brand-light text-brand' : 'bg-success-bg text-success' }}">
                <i class="mdi {{ $order->status === 'rejected' ? 'mdi-close-circle' : 'mdi-check-circle' }}"></i>
                Pesanan {{ $order->statusLabel() }}
            </div>
        </div>
    @endif
</div>
@endsection
