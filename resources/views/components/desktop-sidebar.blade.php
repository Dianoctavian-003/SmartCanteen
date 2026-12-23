@props(['role' => 'tenant', 'active' => 'beranda'])
@php
    $menus = [
        'tenant' => [
            ['key' => 'beranda', 'label' => 'Beranda', 'icon' => 'home-variant', 'route' => 'tenant.dashboard'],
            ['key' => 'pesanan', 'label' => 'Pesanan', 'icon' => 'bookmark',     'route' => 'tenant.orders'],
            ['key' => 'menu',    'label' => 'Menu',    'icon' => 'card-text',     'route' => 'tenant.menu'],
        ],
        'kasir' => [
            ['key' => 'beranda',   'label' => 'Beranda',   'icon' => 'home-variant', 'route' => 'kasir.dashboard'],
            ['key' => 'transaksi', 'label' => 'Transaksi', 'icon' => 'bookmark',     'route' => 'kasir.transactions'],
            ['key' => 'laporan',   'label' => 'Laporan',   'icon' => 'chart-box',    'route' => 'kasir.report'],
        ],
    ];
    $items       = $menus[$role] ?? [];
    $logoutRoute = $role === 'kasir' ? 'kasir.logout' : 'tenant.logout';
    $subtitle    = $role === 'kasir' ? 'Panel Kasir & Keuangan' : 'Panel Admin Tenant';
@endphp

<aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 lg:sticky lg:top-0 lg:h-screen bg-white border-r border-line">
    <div class="flex items-center gap-3 px-6 h-20 border-b border-line">
        <div class="h-11 w-11 rounded-2xl bg-brand-light grid place-items-center shrink-0">
            <img src="{{ asset('images/brand/logo-app.png') }}" class="h-7 w-7 object-contain" alt="">
        </div>
        <div class="min-w-0">
            <p class="font-extrabold text-[17px] leading-tight">SmartKantin</p>
            <p class="text-muted text-[12px] truncate">{{ $subtitle }}</p>
        </div>
    </div>

    <nav class="flex-1 px-3 py-5 space-y-1">
        @foreach ($items as $item)
            @php $on = $active === $item['key']; @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-2xl px-4 py-3 font-bold text-[15px] transition
                      {{ $on ? 'bg-brand text-white shadow-cta' : 'text-muted hover:bg-appbg hover:text-ink' }}">
                <i class="mdi mdi-{{ $item['icon'] }}{{ $on ? '' : '-outline' }} text-[22px]"></i>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="px-3 pb-5">
        <form action="{{ route($logoutRoute) }}" method="POST" data-confirm="Keluar dari akun?" data-confirm-icon="warning" data-confirm-ok="Ya, keluar">
            @csrf
            <button class="w-full flex items-center gap-3 rounded-2xl px-4 py-3 font-bold text-[15px] text-muted hover:bg-brand-light hover:text-brand transition">
                <i class="mdi mdi-logout text-[22px]"></i> Keluar
            </button>
        </form>
    </div>
</aside>
