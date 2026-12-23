@props(['role' => 'tenant', 'active' => 'beranda'])
@php
    $menus = [
        'tenant' => [
            ['key' => 'beranda',  'label' => 'Beranda',  'icon' => 'home-variant',     'route' => 'tenant.dashboard'],
            ['key' => 'pesanan',  'label' => 'Pesanan',  'icon' => 'bookmark',          'route' => 'tenant.orders'],
            ['key' => 'menu',     'label' => 'Menu',     'icon' => 'card-text',          'route' => 'tenant.menu'],
        ],
        'kasir' => [
            ['key' => 'beranda',   'label' => 'Beranda',   'icon' => 'home-variant', 'route' => 'kasir.dashboard'],
            ['key' => 'transaksi', 'label' => 'Transaksi', 'icon' => 'bookmark',     'route' => 'kasir.transactions'],
            ['key' => 'laporan',   'label' => 'Laporan',   'icon' => 'chart-box',    'route' => 'kasir.report'],
        ],
    ];
    $items = $menus[$role] ?? [];
@endphp
<nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-app z-40 bg-white/95 backdrop-blur border-t border-line shadow-nav lg:hidden">
    <div class="grid grid-cols-3 px-3 pt-2.5 pb-[calc(0.6rem+env(safe-area-inset-bottom))]">
        @foreach($items as $item)
            @php $on = $active === $item['key']; @endphp
            <a href="{{ route($item['route']) }}"
               class="flex flex-col items-center gap-1 py-1 transition active:scale-95 {{ $on ? 'text-brand' : 'text-muted' }}">
                <i class="mdi mdi-{{ $item['icon'] }}{{ $on ? '' : '-outline' }} text-[26px] leading-none"></i>
                <span class="text-[11px] {{ $on ? 'font-bold' : 'font-medium' }}">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
