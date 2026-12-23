@extends('layouts.app')
@section('title', $tenant->name . ' - SmartKantin')
@section('nav', 'buyer')

@section('content')
@php
    $cartTotal = \App\Support\Cart::total();
    $cartCount = \App\Support\Cart::count();
    $banner = $tenant->banner ? asset($tenant->banner) : asset('images/banner/tenant-makanan.svg');
    $brandedBanner = $tenant->banner && str_ends_with($tenant->banner, '.svg');
@endphp
<div class="min-h-screen bg-appbg pb-28 lg:pb-20">

    <div class="relative text-white lg:rounded-3xl lg:overflow-hidden lg:mt-6 lg:mx-2">
        <img src="{{ $banner }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        @unless ($brandedBanner)
            <div class="absolute inset-0" style="background:linear-gradient(180deg, rgba(193,21,33,0.55), rgba(193,21,33,0.92));"></div>
        @else
            <div class="absolute inset-0" style="background:linear-gradient(180deg, rgba(193,21,33,0) 40%, rgba(160,16,24,0.45));"></div>
        @endunless

        <div class="relative">
            <x-statusbar tone="light" />
            <div class="flex items-center justify-between px-5 pt-1">
                <a href="{{ route('home') }}" class="h-10 w-10 grid place-items-center rounded-full bg-white/20 backdrop-blur active:scale-95 transition">
                    <i class="mdi mdi-chevron-left text-2xl"></i>
                </a>
                <button type="button" onclick="SK.toast('success','Ditambahkan ke favorit')"
                        class="h-10 w-10 grid place-items-center rounded-full bg-white/20 backdrop-blur active:scale-95 transition">
                    <i class="mdi mdi-heart-outline text-xl"></i>
                </button>
            </div>

            <div class="px-5 pt-4 pb-6 flex items-center gap-3.5">
                <img src="{{ asset($tenant->logo) }}" alt="" class="h-16 w-16 rounded-2xl object-cover bg-white shrink-0">
                <div class="min-w-0">
                    <h1 class="text-[22px] font-extrabold tracking-tight truncate">{{ $tenant->name }}</h1>
                    <p class="text-white/85 text-[13px] truncate">{{ $tenant->tags }}</p>
                    <div class="flex items-center gap-3 mt-1 text-[13px] font-semibold">
                        <span class="flex items-center gap-1"><i class="mdi mdi-star text-amber-300"></i>{{ number_format($tenant->rating, 1) }}</span>
                        <span class="flex items-center gap-1 text-white/85"><i class="mdi mdi-clock-outline"></i>{{ $tenant->prep_time }}</span>
                        <span class="flex items-center gap-1 text-white/85"><span class="h-1.5 w-1.5 rounded-full bg-green-300"></span>{{ $tenant->is_open ? 'Buka' : 'Tutup' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-5 -mt-3 relative lg:mt-6">
        <div class="bg-appbg rounded-t-3xl pt-5 lg:rounded-none">
            <h2 class="text-[18px] font-extrabold mb-3">Menu</h2>
            <div class="space-y-3 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4">
                @foreach ($tenant->menus as $menu)
                    <div class="flex items-center gap-3.5 bg-white rounded-2xl p-3 shadow-card">
                        <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->name }}"
                             class="h-[72px] w-[72px] rounded-xl object-cover bg-appbg shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-[15.5px] leading-tight">{{ $menu->name }}</h3>
                            <p class="text-muted text-[12.5px] mt-0.5 line-clamp-2">{{ $menu->description }}</p>
                            <p class="text-brand font-extrabold text-[15px] mt-1">@rp($menu->price)</p>
                        </div>
                        <button type="button" class="add-btn h-9 w-9 shrink-0 self-end rounded-xl bg-brand text-white grid place-items-center shadow-cta active:scale-90 transition"
                                data-id="{{ $menu->id }}">
                            <i class="mdi mdi-plus text-xl"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div id="cartBar" class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-app z-40 px-4 pb-[calc(1rem+env(safe-area-inset-bottom))] pt-2 {{ $cartCount ? '' : 'hidden' }}">
    <a href="{{ route('cart') }}" class="flex items-center justify-between bg-brand text-white rounded-2xl pl-5 pr-2 py-2 shadow-cta">
        <div class="leading-tight">
            <div class="text-[12px] text-white/80"><span id="barCount">{{ $cartCount }}</span> item</div>
            <div id="barTotal" class="font-extrabold text-[16px]">@rp($cartTotal)</div>
        </div>
        <span class="flex items-center gap-1.5 bg-white/20 rounded-xl px-4 py-2.5 font-bold text-[14px]">
            Lihat Keranjang <i class="mdi mdi-arrow-right"></i>
        </span>
    </a>
</div>

@push('scripts')
<script>
    const token = document.querySelector('meta[name=csrf-token]').content;
    document.querySelectorAll('.add-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            try {
                const res = await fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ menu_id: btn.dataset.id }),
                });
                const data = await res.json();
                document.getElementById('barCount').textContent = data.count;
                document.getElementById('barTotal').textContent = data.total_label;
                document.getElementById('cartBar').classList.remove('hidden');
                SK.toast('success', (data.added || 'Menu') + ' ditambahkan');
            } catch (e) {
                SK.toast('error', 'Gagal menambah ke keranjang');
            }
        });
    });
</script>
@endpush
@endsection
