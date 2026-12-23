@extends('layouts.app')
@section('title', 'Laporan Keuangan - SmartKantin')
@section('nav', 'kasir')
@section('nav-active', 'laporan')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-2 lg:pt-0">
        <h1 class="text-[22px] font-extrabold tracking-tight">Laporan Keuangan</h1>
    </div>

    <div class="px-5 mt-4">
        <div class="rounded-2xl p-5 text-white shadow-cta" style="background:linear-gradient(135deg,#E11C2A,#C81522);">
            <p class="text-white/85 text-[14px]">Total Pemasukan Kantin &middot; Hari ini</p>
            <p class="text-[32px] font-extrabold mt-1 tracking-tight">@rp($total)</p>
            <div class="grid grid-cols-3 gap-2 mt-4">
                <div>
                    <p class="text-white/70 text-[12px]">Transaksi</p>
                    <p class="font-extrabold text-[17px]">{{ $count }}</p>
                </div>
                <div>
                    <p class="text-white/70 text-[12px]">QRIS</p>
                    <p class="font-extrabold text-[17px]">{{ \App\Support\Money::compact($qris) }}</p>
                </div>
                <div>
                    <p class="text-white/70 text-[12px]">Tunai</p>
                    <p class="font-extrabold text-[17px]">{{ \App\Support\Money::compact($cash) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="px-5 mt-6">
        <h2 class="font-extrabold text-[18px] mb-4">Rincian per Tenant</h2>
        <div class="space-y-5 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-x-8 lg:gap-y-5">
            @foreach ($perTenant as $t)
                <div>
                    <div class="flex justify-between items-baseline">
                        <h3 class="font-extrabold text-[16px]">{{ $t->name }}</h3>
                        <span class="font-extrabold text-[16px]">@rp((int) $t->revenue)</span>
                    </div>
                    <div class="mt-2 h-2.5 rounded-full bg-brand-light overflow-hidden">
                        <div class="h-full rounded-full bg-brand" style="width: {{ max(2, $t->percent) }}%"></div>
                    </div>
                    <div class="flex justify-between items-center mt-1.5 text-[13px] text-muted">
                        <span>{{ $t->trx }} transaksi</span>
                        <span>{{ str_replace('.', ',', (string) $t->percent) }}%</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<x-bottom-nav role="kasir" active="laporan" />
@endsection
