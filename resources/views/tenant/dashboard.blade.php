@extends('layouts.app')
@section('title', 'Dashboard Tenant - SmartKantin')
@section('nav', 'tenant')
@section('nav-active', 'beranda')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-1 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset($tenant->logo) }}" class="h-12 w-12 rounded-2xl object-cover bg-white" alt="">
            <div>
                <p class="text-muted text-[13px]">Selamat datang,</p>
                <h1 class="text-[19px] font-extrabold tracking-tight leading-tight">{{ $tenant->name }}</h1>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="SK.toast('info','Belum ada notifikasi baru')"
                    class="h-11 w-11 grid place-items-center rounded-2xl bg-white border border-line shadow-soft active:scale-95 transition">
                <i class="mdi mdi-bell-outline text-xl"></i>
            </button>
            <form action="{{ route('tenant.logout') }}" method="POST" data-confirm="Keluar dari akun?" data-confirm-icon="warning" data-confirm-ok="Ya, keluar">
                @csrf
                <button class="h-11 w-11 grid place-items-center rounded-2xl bg-white border border-line shadow-soft active:scale-95 transition">
                    <i class="mdi mdi-logout text-xl text-muted"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="px-5 mt-5">
        <form action="{{ route('tenant.status.toggle') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between bg-brand-light rounded-2xl p-4">
                <div>
                    <h2 class="font-extrabold text-[16px]">Status Toko</h2>
                    <p class="flex items-center gap-1.5 mt-0.5 font-bold text-[14px] {{ $tenant->is_open ? 'text-success' : 'text-brand' }}">
                        <span class="h-2 w-2 rounded-full {{ $tenant->is_open ? 'bg-success' : 'bg-brand' }}"></span>
                        {{ $tenant->is_open ? 'Sedang Buka' : 'Tutup' }}
                    </p>
                </div>
                <button type="submit" aria-label="Toggle status toko"
                        class="relative h-8 w-14 rounded-full transition {{ $tenant->is_open ? 'bg-success' : 'bg-brand' }}">
                    <span class="absolute top-1 h-6 w-6 rounded-full bg-white shadow transition-all {{ $tenant->is_open ? 'left-7' : 'left-1' }}"></span>
                </button>
            </div>
        </form>
    </div>

    @php
        $cards = [
            ['cash', 'bg-success-bg', 'text-success', \App\Support\Money::compact($stats['revenue']), 'Pendapatan hari ini', 'text-ink'],
            ['receipt-text', 'bg-brand-light', 'text-brand', $stats['orders'], 'Pesanan hari ini', 'text-ink'],
            ['timer-sand', 'bg-[#FDF0DD]', 'text-warn', $stats['pending'], 'Perlu diproses', 'text-warn'],
            ['silverware-fork-knife', 'bg-[#E8ECFB]', 'text-[#4361C2]', $stats['menus'], 'Menu aktif', 'text-ink'],
        ];
    @endphp
    <div class="px-5 mt-4 grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        @foreach ($cards as [$icon, $tint, $itext, $value, $label, $vcolor])
            <div class="bg-white rounded-2xl p-4 shadow-card">
                <div class="h-11 w-11 rounded-xl {{ $tint }} grid place-items-center">
                    <i class="mdi mdi-{{ $icon }} text-xl {{ $itext }}"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold {{ $vcolor }}">{{ $value }}</p>
                <p class="text-muted text-[13px] mt-0.5">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="px-5 mt-6">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-extrabold text-[18px]">Pesanan Perlu Diproses</h2>
            <a href="{{ route('tenant.orders') }}" class="text-brand font-bold text-[14px]">Lihat semua</a>
        </div>

        <div class="space-y-3 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4">
            @forelse ($pendingOrders as $order)
                <a href="{{ route('tenant.orders.show', $order) }}" class="block bg-white rounded-2xl p-4 shadow-card active:scale-[0.99] transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-[16px]">#{{ $order->code }}</span>
                            <span class="text-[12px] font-semibold bg-appbg text-muted px-2 py-0.5 rounded-md">Meja {{ $order->table_number }}</span>
                        </div>
                        <span class="text-[12px] font-bold bg-brand-light text-brand px-2.5 py-1 rounded-lg">Baru</span>
                    </div>
                    <p class="text-muted text-[13.5px] mt-2 truncate">
                        {{ $order->items->map(fn ($i) => ($i->qty > 1 ? $i->qty.'× ' : '').$i->name)->implode(' · ') }}
                    </p>
                    <p class="text-brand font-extrabold text-[16px] mt-1">@rp($order->total)</p>
                </a>
            @empty
                <div class="bg-white rounded-2xl p-8 text-center text-muted shadow-card">
                    <i class="mdi mdi-check-circle-outline text-4xl text-success"></i>
                    <p class="mt-2 text-[14px]">Tidak ada pesanan yang perlu diproses.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<x-bottom-nav role="tenant" active="beranda" />
@endsection
