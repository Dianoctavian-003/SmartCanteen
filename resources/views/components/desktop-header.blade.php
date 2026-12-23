
<header class="hidden lg:flex items-center justify-between px-8 h-20 bg-white border-b border-line sticky top-0 z-30">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="h-11 w-11 rounded-2xl bg-brand-light grid place-items-center">
            <img src="{{ asset('images/brand/logo-app.png') }}" class="h-7 w-7 object-contain" alt="">
        </div>
        <div>
            <p class="font-extrabold text-[17px] leading-tight">SmartKantin</p>
            <p class="text-muted text-[12px] flex items-center gap-1">
                <i class="mdi mdi-map-marker text-brand"></i> Kantin Pusat - Gedung A
            </p>
        </div>
    </a>
    <div class="flex items-center gap-3">
        <a href="{{ route('cart') }}"
           class="h-11 w-11 grid place-items-center rounded-2xl bg-appbg hover:bg-line transition">
            <i class="mdi mdi-cart-outline text-xl"></i>
        </a>
        <div class="bg-brand text-white rounded-2xl px-4 py-1.5 text-center leading-none shadow-cta">
            <div class="text-[9px] font-bold tracking-wider opacity-90">MEJA</div>
            <div class="text-[18px] font-extrabold mt-0.5">{{ session('table_number', '12') }}</div>
        </div>
    </div>
</header>
