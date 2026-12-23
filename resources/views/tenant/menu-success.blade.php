@extends('layouts.app')
@section('title', 'Menu Ditambahkan - SmartKantin')
@section('shell-class', 'bg-white')
@section('nav', 'tenant')
@section('nav-active', 'menu')

@section('content')
<div class="min-h-screen bg-white flex flex-col lg:max-w-lg lg:mx-auto lg:w-full">
    <x-statusbar />

    <div class="flex-1 flex flex-col items-center justify-center px-6 text-center -mt-6">
        <div class="h-24 w-24 rounded-full bg-success-bg grid place-items-center">
            <div class="h-16 w-16 rounded-full bg-success grid place-items-center">
                <i class="mdi mdi-check text-white text-4xl"></i>
            </div>
        </div>
        <h1 class="mt-6 text-2xl font-extrabold">Menu Berhasil Ditambahkan</h1>
        <p class="mt-2 text-muted text-[14px] leading-relaxed max-w-[20rem]">
            Menu baru kamu sudah tampil dan siap dipesan oleh pembeli melalui aplikasi.
        </p>

        <div class="mt-7 w-full flex items-center gap-3.5 rounded-2xl border border-line p-3.5 shadow-soft text-left">
            <img src="{{ $menu->photoUrl() }}" class="h-14 w-14 rounded-xl object-cover bg-appbg shrink-0" alt="">
            <div class="flex-1 min-w-0">
                <h3 class="font-bold text-[16px] truncate">{{ $menu->name }}</h3>
                <p class="text-brand font-extrabold text-[15px] mt-0.5">@rp($menu->price)</p>
            </div>
            <span class="text-[12px] font-bold bg-success-bg text-success px-2.5 py-1 rounded-lg shrink-0">Aktif</span>
        </div>
    </div>

    <div class="px-5 pt-3 pb-[calc(1.25rem+env(safe-area-inset-bottom))] space-y-3">
        <a href="{{ route('tenant.dashboard') }}"
           class="block w-full text-center bg-brand text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
            Kembali ke Beranda
        </a>
        <a href="{{ route('tenant.menu.create') }}"
           class="block w-full text-center border border-line bg-white text-ink font-bold text-[16px] rounded-2xl py-4 active:scale-[0.98] transition">
            Tambah Menu Lagi
        </a>
    </div>
</div>
@endsection
