@extends('layouts.app')
@section('title', 'Beranda - SmartKantin')
@section('nav', 'buyer')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-16 lg:max-w-[1000px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-1 lg:hidden">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-muted text-[13px]">Lokasi Kantin</p>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <i class="mdi mdi-map-marker text-brand text-xl"></i>
                    <h1 class="text-[18px] font-extrabold tracking-tight">Kantin Pusat &mdash; Gedung A</h1>
                </div>
            </div>
            <div class="bg-brand text-white rounded-2xl px-3 py-1.5 text-center leading-none shadow-cta shrink-0">
                <div class="text-[9px] font-bold tracking-wider opacity-90">MEJA</div>
                <div class="text-[20px] font-extrabold mt-0.5">{{ session('table_number', '12') }}</div>
            </div>
        </div>
    </div>

    <form action="{{ route('home') }}" method="GET" class="px-5 mt-4">
        <input type="hidden" name="cat" value="{{ $category }}">
        <div class="flex items-center gap-2.5 bg-[#ECECEF] rounded-2xl px-4 h-12">
            <i class="mdi mdi-magnify text-xl text-muted"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari makanan atau tenant..."
                   class="flex-1 bg-transparent outline-none text-[15px] placeholder:text-muted">
            @if ($search !== '')
                <a href="{{ route('home', ['cat' => $category]) }}"><i class="mdi mdi-close-circle text-lg text-muted"></i></a>
            @endif
        </div>
    </form>

    @php
        $catIcons = ['Semua' => 'silverware-fork-knife', 'Makanan' => 'food-drumstick', 'Minuman' => 'cup', 'Snack' => 'cookie'];
    @endphp
    <div class="mt-4 flex gap-2.5 overflow-x-auto no-scrollbar px-5">
        @foreach ($categories as $cat)
            @php $on = $cat === $category; @endphp
            <a href="{{ route('home', ['cat' => $cat, 'q' => $search]) }}"
               class="flex items-center gap-1.5 shrink-0 rounded-full px-4 h-10 text-[14px] font-bold border transition
                      {{ $on ? 'bg-brand text-white border-brand shadow-cta' : 'bg-white text-ink border-line' }}">
                <i class="mdi mdi-{{ $catIcons[$cat] ?? 'silverware' }} text-base {{ $on ? 'text-white' : 'text-brand' }}"></i>
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="px-5 mt-4">
        <div class="rounded-2xl overflow-hidden shadow-soft">
            <img src="{{ asset('images/banner/spicy-delights.png') }}" alt="Spicy Delights" class="w-full h-36 object-cover">
        </div>
    </div>

    <div class="px-5 mt-5">
        <h2 class="text-[18px] font-extrabold mb-3">Tenant Tersedia</h2>

        <div class="space-y-3 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4">
            @forelse ($tenants as $tenant)
                <a href="{{ route('tenant.show', $tenant) }}"
                   class="flex items-center gap-3.5 bg-white rounded-2xl p-3.5 shadow-card active:scale-[0.99] transition">
                    <img src="{{ asset($tenant->logo) }}" alt="{{ $tenant->name }}"
                         class="h-16 w-16 rounded-2xl object-cover bg-appbg shrink-0">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-[16px] truncate">{{ $tenant->name }}</h3>
                        <p class="text-muted text-[13px] truncate mt-0.5">{{ $tenant->tags }}</p>
                        <div class="flex items-center gap-3 mt-1.5 text-[13px]">
                            <span class="flex items-center gap-1 font-bold text-ink">
                                <i class="mdi mdi-star text-amber-400 text-base"></i>{{ number_format($tenant->rating, 1) }}
                            </span>
                            <span class="flex items-center gap-1 text-muted">
                                <i class="mdi mdi-clock-outline text-base"></i>{{ $tenant->prep_time }}
                            </span>
                        </div>
                    </div>
                    <span class="self-start shrink-0 text-[12px] font-bold px-2.5 py-1 rounded-lg
                                 {{ $tenant->is_open ? 'bg-success-bg text-success' : 'bg-appbg text-muted' }}">
                        {{ $tenant->is_open ? 'Buka' : 'Tutup' }}
                    </span>
                </a>
            @empty
                <div class="text-center py-16 text-muted">
                    <i class="mdi mdi-storefront-search-outline text-5xl"></i>
                    <p class="mt-3 text-[15px]">Tidak ada tenant yang cocok.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
