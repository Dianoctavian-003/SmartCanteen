@extends('layouts.app')
@section('title', 'Dashboard Kasir - SmartKantin')
@section('nav', 'kasir')
@section('nav-active', 'beranda')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-1 flex items-center justify-between">
        <div>
            <p class="text-muted text-[13px]">Kasir Kantin Pusat</p>
            <h1 class="text-[20px] font-extrabold tracking-tight">Halo, {{ auth()->user()->name }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="SK.toast('info','Belum ada notifikasi baru')"
                    class="h-11 w-11 grid place-items-center rounded-2xl bg-white border border-line shadow-soft active:scale-95 transition">
                <i class="mdi mdi-bell-outline text-xl"></i>
            </button>
            <form action="{{ route('kasir.logout') }}" method="POST" data-confirm="Keluar dari akun?" data-confirm-icon="warning" data-confirm-ok="Ya, keluar">
                @csrf
                <button class="h-11 w-11 grid place-items-center rounded-2xl bg-white border border-line shadow-soft active:scale-95 transition">
                    <i class="mdi mdi-logout text-xl text-muted"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="px-5 mt-4">
        <div class="rounded-2xl p-5 text-white shadow-cta" style="background:linear-gradient(135deg,#E11C2A,#F0414E);">
            <div class="flex items-center justify-between">
                <p class="text-white/85 text-[14px]">Total Pemasukan Hari Ini</p>
                <span class="text-[11px] font-bold bg-white/20 rounded-full px-3 py-1">Hari ini</span>
            </div>
            <p class="text-[34px] font-extrabold mt-1 tracking-tight">@rp($stats['todayTotal'])</p>
            <p class="flex items-center gap-1 mt-1 text-white/90 text-[13px] font-semibold">
                <i class="mdi mdi-arrow-{{ $stats['growth'] >= 0 ? 'up' : 'down' }}"></i>
                {{ $stats['growth'] >= 0 ? '+' : '' }}{{ str_replace('.', ',', (string) $stats['growth']) }}% <span class="text-white/70 font-normal">dibanding kemarin</span>
            </p>
        </div>
    </div>

    <div class="px-5 mt-3.5 grid grid-cols-3 gap-3">
        @php
            $row = [
                [$stats['todayCount'], 'Transaksi'],
                [$stats['activeTenants'], 'Tenant aktif'],
                [\App\Support\Money::compact($stats['average']), 'Rata-rata'],
            ];
        @endphp
        @foreach ($row as [$value, $label])
            <div class="bg-white rounded-2xl p-3.5 shadow-card text-center">
                <p class="text-[20px] font-extrabold leading-tight">{{ $value }}</p>
                <p class="text-muted text-[12px] mt-0.5">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="px-5 mt-4">
        <div class="bg-white rounded-2xl p-5 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-[16px]">Pemasukan 7 Hari</h2>
                <span class="text-muted text-[12px]">dalam juta</span>
            </div>
            <div class="mt-5 flex items-end justify-between gap-2 h-40">
                @foreach ($chart as $bar)
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                        <div class="w-full rounded-t-lg {{ $bar['isToday'] ? 'bg-brand' : 'bg-brand-light' }}"
                             style="height: {{ max(6, $bar['pct']) }}%"></div>
                        <span class="text-[11px] {{ $bar['isToday'] ? 'text-brand font-bold' : 'text-muted' }}">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="px-5 mt-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-extrabold text-[18px]">Tenant Teratas</h2>
            <a href="{{ route('kasir.report') }}" class="text-brand font-bold text-[14px]">Lihat laporan</a>
        </div>
        @if ($topTenant)
            <div class="flex items-center gap-3.5 bg-white rounded-2xl p-4 shadow-card">
                <img src="{{ asset($topTenant->logo) }}" class="h-12 w-12 rounded-2xl object-cover bg-appbg shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-[16px] truncate">{{ $topTenant->name }}</h3>
                    <p class="text-muted text-[13px]">{{ $topTenant->today_count }} transaksi</p>
                </div>
                <span class="font-extrabold text-[17px] text-brand">{{ \App\Support\Money::compact((int) $topTenant->today_total) }}</span>
            </div>
        @endif
    </div>
</div>

<x-bottom-nav role="kasir" active="beranda" />
@endsection
