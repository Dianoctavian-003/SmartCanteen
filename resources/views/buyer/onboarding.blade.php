@extends('layouts.app')
@section('title', 'SmartKantin')
@section('shell-class', 'text-white')
@section('nav', 'full')

@section('content')
<div class="relative min-h-screen flex flex-col"
     style="background:radial-gradient(120% 60% at 50% 0%, #EC2230 0%, #E11C2A 45%, #C5152199 100%), linear-gradient(180deg,#E11C2A,#C81522);">
    <x-statusbar tone="light" />

    <div class="flex-1 flex flex-col items-center justify-center px-8 -mt-10 text-center">
        <div class="h-28 w-28 rounded-3xl bg-white grid place-items-center shadow-[0_18px_40px_rgba(0,0,0,0.25)]">
            <img src="{{ asset('images/brand/logo-app.png') }}" alt="SmartKantin" class="h-20 w-20 object-contain">
        </div>
        <h1 class="mt-7 text-4xl font-extrabold tracking-tight">SmartKantin</h1>
        <p class="mt-3 text-white/85 text-[15px] leading-relaxed max-w-[19rem]">
            Pesan makanan dari semua tenant kantin tanpa antre, cukup scan QR di meja kamu.
        </p>
    </div>

    <div class="px-6 pb-[calc(1.5rem+env(safe-area-inset-bottom))] lg:max-w-sm lg:mx-auto lg:w-full lg:pb-12">
        <a href="{{ route('scan') }}"
           class="block w-full text-center bg-white text-brand font-bold text-[17px] rounded-2xl py-4 shadow-[0_10px_30px_rgba(0,0,0,0.2)] active:scale-[0.98] transition">
            Mulai
        </a>
        <p class="text-center text-white/70 text-[13px] mt-4">Versi 1.0 &middot; SmartKantin</p>
    </div>
</div>
@endsection
