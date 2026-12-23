@extends('layouts.app')
@section('title', 'Pilih Jenis Akses')
@section('shell-class', 'bg-white')
@section('nav', 'full')

@section('content')
<div class="min-h-screen bg-white px-6 pb-10 lg:max-w-lg lg:mx-auto lg:w-full lg:pt-6">
    <x-statusbar />

    <div class="mt-3">
        <span class="inline-block bg-brand text-white text-[11px] font-extrabold tracking-wide px-3 py-1.5 rounded-full">MODE PROTOTYPE</span>
        <h1 class="mt-4 text-[28px] font-extrabold tracking-tight">Pilih Jenis Akses</h1>
        <p class="mt-1 text-muted text-[15px]">Pilih peran untuk mencoba alur aplikasi.</p>
    </div>

    <div class="mt-5 flex gap-3 rounded-2xl border border-[#F3E2B8] bg-[#FFFBEF] p-4">
        <i class="mdi mdi-information-outline text-xl text-warn shrink-0 mt-0.5"></i>
        <p class="text-[13.5px] leading-relaxed text-[#7A5B12]">
            Halaman ini <span class="font-bold">hanya untuk kebutuhan demo/pengujian prototype</span> dan
            <span class="font-bold">tidak akan muncul</span> pada aplikasi sebenarnya. Dibuat untuk mempermudah navigasi antar peran.
        </p>
    </div>

    <div class="mt-6 space-y-3.5">
        @php
            $roles = [
                ['Pembeli', 'Scan QR, pilih menu & pesan', route('scan')],
                ['Admin Tenant', 'Kelola menu & pesanan tenant', route('tenant.login')],
                ['Kasir / Keuangan', 'Pantau transaksi & laporan', route('kasir.login')],
            ];
        @endphp
        @foreach ($roles as [$title, $desc, $url])
            <a href="{{ $url }}"
               class="flex items-center gap-3 rounded-2xl border border-line bg-white p-5 shadow-soft active:scale-[0.99] transition">
                <div class="flex-1">
                    <h3 class="font-bold text-[17px]">{{ $title }}</h3>
                    <p class="text-muted text-[13.5px] mt-0.5">{{ $desc }}</p>
                </div>
                <i class="mdi mdi-chevron-right text-2xl text-muted"></i>
            </a>
        @endforeach
    </div>

    <p class="text-center text-muted text-[13px] mt-12">SmartKantin &middot; Prototype Navigation</p>
</div>
@endsection
