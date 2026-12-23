@extends('layouts.app')
@section('title', 'Detail Transaksi - SmartKantin')
@section('nav', 'kasir')
@section('nav-active', 'transaksi')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:max-w-2xl lg:mx-auto lg:w-full lg:pt-4 lg:pb-12">
    <x-statusbar />
    <x-topbar title="Detail Transaksi" :back="route('kasir.transactions')" />

    <div class="px-5">

        <div class="text-center mt-1">
            <div class="mx-auto h-20 w-20 rounded-full bg-success-bg grid place-items-center">
                <div class="h-14 w-14 rounded-full bg-success grid place-items-center">
                    <i class="mdi mdi-check text-white text-3xl"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold mt-3">@rp($order->total)</p>
            <span class="inline-block mt-2 text-[13px] font-bold bg-success-bg text-success px-3 py-1 rounded-full">Pembayaran Berhasil</span>
        </div>

        <div class="bg-white rounded-2xl shadow-card p-4 mt-5 divide-y divide-line">
            <div class="flex justify-between items-center pb-3">
                <span class="text-muted text-[14px]">No. Pesanan</span>
                <span class="font-extrabold text-[16px]">#{{ $order->code }}</span>
            </div>
            <div class="flex justify-between items-center py-3">
                <span class="text-muted text-[14px]">Tenant</span>
                <span class="font-bold text-[15px]">{{ $order->tenant->name }}</span>
            </div>
            <div class="flex justify-between items-center py-3">
                <span class="text-muted text-[14px]">Meja</span>
                <span class="font-bold text-[15px]">No. {{ $order->table_number }}</span>
            </div>
            <div class="flex justify-between items-center py-3">
                <span class="text-muted text-[14px]">Waktu</span>
                <span class="font-bold text-[15px]">{{ $order->created_at->translatedFormat('j M Y, H:i') }}</span>
            </div>
            <div class="flex justify-between items-center pt-3">
                <span class="text-muted text-[14px]">Metode</span>
                <span class="text-[12px] font-bold px-2.5 py-1 rounded-lg {{ $order->payment_method === 'QRIS' ? 'bg-[#E8ECFB] text-[#4361C2]' : 'bg-success-bg text-success' }}">{{ $order->payment_method }}</span>
            </div>
        </div>

        <h2 class="font-extrabold text-[16px] mt-5 mb-3">Rincian Item</h2>
        <div class="bg-white rounded-2xl shadow-card p-4">
            <div class="space-y-2">
                @foreach ($order->items as $item)
                    <div class="flex justify-between text-[14px]">
                        <span>{{ $item->qty }}&times; {{ $item->name }}</span>
                        <span class="font-bold">@rp($item->lineTotal())</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-line mt-3 pt-3 space-y-1.5">
                <div class="flex justify-between text-[14px] text-muted">
                    <span>Biaya layanan</span><span class="text-ink font-semibold">@rp($order->service_fee)</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-extrabold text-[16px]">Total</span>
                    <span class="font-extrabold text-[17px] text-brand">@rp($order->total)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<x-bottom-nav role="kasir" active="transaksi" />
@endsection
