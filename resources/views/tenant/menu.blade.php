@extends('layouts.app')
@section('title', 'Kelola Menu - SmartKantin')
@section('nav', 'tenant')
@section('nav-active', 'menu')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-2 flex items-center justify-between lg:pt-0">
        <h1 class="text-[22px] font-extrabold tracking-tight">Kelola Menu</h1>
        <a href="{{ route('tenant.menu.create') }}"
           class="flex items-center gap-1 bg-brand text-white font-bold text-[14px] rounded-2xl px-4 py-2.5 shadow-cta active:scale-95 transition">
            <i class="mdi mdi-plus text-lg"></i> Tambah
        </a>
    </div>

    <form action="{{ route('tenant.menu') }}" method="GET" class="px-5 mt-4">
        <div class="flex items-center gap-2.5 bg-white border border-line rounded-2xl px-4 h-12 shadow-soft">
            <i class="mdi mdi-magnify text-xl text-muted"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari menu..."
                   class="flex-1 bg-transparent outline-none text-[15px] placeholder:text-muted">
            @if ($search !== '')
                <a href="{{ route('tenant.menu') }}"><i class="mdi mdi-close-circle text-lg text-muted"></i></a>
            @endif
        </div>
    </form>

    <div class="px-5 mt-4 space-y-3 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4">
        @forelse ($menus as $menu)
            <div class="flex items-center gap-3.5 bg-white rounded-2xl p-3 shadow-card">
                <img src="{{ $menu->photoUrl() }}" class="h-16 w-16 rounded-xl object-cover bg-appbg shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-[15.5px] leading-tight">{{ $menu->name }}</h3>
                    <p class="text-brand font-extrabold text-[15px] mt-1">@rp($menu->price)</p>
                </div>
                <form action="{{ route('tenant.menu.toggle', $menu) }}" method="POST">
                    @csrf
                    <button type="submit" aria-label="Toggle ketersediaan"
                            class="relative h-8 w-14 rounded-full transition {{ $menu->is_available ? 'bg-success' : 'bg-[#D8D8DC]' }}">
                        <span class="absolute top-1 h-6 w-6 rounded-full bg-white shadow transition-all {{ $menu->is_available ? 'left-7' : 'left-1' }}"></span>
                    </button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center text-muted shadow-card mt-4">
                <i class="mdi mdi-food-off-outline text-5xl"></i>
                <p class="mt-3 text-[15px]">{{ $search !== '' ? 'Menu tidak ditemukan.' : 'Belum ada menu. Tambahkan menu pertamamu.' }}</p>
            </div>
        @endforelse
    </div>
</div>

<x-bottom-nav role="tenant" active="menu" />
@endsection
