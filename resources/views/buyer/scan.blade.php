@extends('layouts.app')
@section('title', 'Scan QR - SmartKantin')
@section('shell-class', 'text-white')
@section('nav', 'full')

@section('content')
<div class="relative min-h-screen flex flex-col"
     style="background:radial-gradient(120% 55% at 50% 0%, #EC2230 0%, #E11C2A 50%, #C51521 100%), linear-gradient(180deg,#E11C2A,#C81522);">
    <x-statusbar tone="light" />

    <div class="px-8 pt-2 text-center">
        <div class="flex items-center justify-center gap-2.5">
            <div class="h-9 w-9 rounded-xl bg-white grid place-items-center">
                <img src="{{ asset('images/brand/logo-app.png') }}" class="h-6 w-6 object-contain" alt="">
            </div>
            <span class="text-2xl font-extrabold tracking-tight">SmartKantin</span>
        </div>
        <p class="mt-2 text-white/85 text-[14px]">Pesan tanpa antre, langsung dari meja</p>
    </div>

    <div class="flex-1 flex flex-col items-center justify-center px-8">

        <div class="relative h-64 w-64 rounded-3xl bg-white/15 grid place-items-center">
            <div class="h-[210px] w-[210px] rounded-2xl bg-white grid place-items-center shadow-[0_12px_30px_rgba(0,0,0,0.18)]">
                <i class="mdi mdi-qrcode text-ink" style="font-size:130px;line-height:1;"></i>
            </div>
            @foreach (['top-3 left-3 border-t-4 border-l-4 rounded-tl-2xl','top-3 right-3 border-t-4 border-r-4 rounded-tr-2xl','bottom-3 left-3 border-b-4 border-l-4 rounded-bl-2xl','bottom-3 right-3 border-b-4 border-r-4 rounded-br-2xl'] as $c)
                <span class="absolute {{ $c }} h-9 w-9 border-white"></span>
            @endforeach
        </div>

        <h2 class="mt-9 text-xl font-extrabold">Scan QR di meja kamu</h2>
        <p class="mt-2 text-center text-white/85 text-[14px] leading-relaxed max-w-[18rem]">
            Arahkan kamera ke kode QR yang tertempel di meja untuk mulai memesan
        </p>
    </div>

    <div class="px-6 pb-[calc(1.5rem+env(safe-area-inset-bottom))] space-y-3 lg:max-w-sm lg:mx-auto lg:w-full lg:pb-12">
        <a href="{{ route('scan.camera') }}"
           class="flex items-center justify-center gap-2 w-full bg-white text-brand font-bold text-[16px] rounded-2xl py-4 shadow-[0_10px_30px_rgba(0,0,0,0.18)] active:scale-[0.98] transition">
            <i class="mdi mdi-camera text-xl"></i> Buka Kamera &amp; Scan
        </a>
        <a href="{{ route('table.input') }}"
           class="block w-full text-center bg-white/15 text-white font-bold text-[16px] rounded-2xl py-4 active:scale-[0.98] transition">
            Masukkan Nomor Meja Manual
        </a>
    </div>
</div>
@endsection
