@extends('layouts.app')
@section('title', 'Keranjang - SmartKantin')
@section('shell-class', 'bg-white')
@section('nav', 'full')

@section('content')
<div class="min-h-screen bg-white flex flex-col">
    <x-statusbar />
    <x-topbar title="Keranjang" :back="$tenant ? route('tenant.show', $tenant) : route('home')" />

    @if (! $tenant || count($items) === 0)
        <div class="flex-1 flex flex-col items-center justify-center text-center px-8 py-20">
            <div class="h-20 w-20 rounded-full bg-appbg grid place-items-center">
                <i class="mdi mdi-cart-outline text-4xl text-muted"></i>
            </div>
            <h2 class="mt-5 text-xl font-extrabold">Keranjang masih kosong</h2>
            <p class="mt-2 text-muted text-[14px]">Pilih menu dari tenant favoritmu dulu, yuk.</p>
            <a href="{{ route('home') }}" class="mt-6 bg-brand text-white font-bold rounded-2xl px-6 py-3.5 shadow-cta active:scale-95 transition">
                Cari Tenant
            </a>
        </div>
    @else
        <div class="flex-1 px-5 pb-4 lg:max-w-[960px] lg:mx-auto lg:w-full lg:pt-4 lg:grid lg:grid-cols-3 lg:gap-7 lg:items-start">
          <div class="lg:col-span-2">

            <div class="flex items-center gap-3 bg-brand-light rounded-2xl p-3.5">
                <img src="{{ asset($tenant->logo) }}" class="h-11 w-11 rounded-xl object-cover bg-white" alt="">
                <div>
                    <h3 class="font-bold text-[15px]">{{ $tenant->name }}</h3>
                    <p class="text-muted text-[12.5px]">Meja {{ $tableNumber }} &middot; Makan di tempat</p>
                </div>
            </div>

            <div class="mt-4 divide-y divide-line">
                @foreach ($items as $item)
                    <div class="py-4 flex gap-3.5" id="row-{{ $item['menu_id'] }}">
                        <img src="{{ $item['photo'] }}" class="h-16 w-16 rounded-xl object-cover bg-appbg shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-[15px] leading-tight">{{ $item['name'] }}</h4>
                            <p class="text-brand font-extrabold text-[14px] mt-0.5">@rp($item['price'])</p>
                            <p class="text-muted text-[12.5px] mt-0.5">
                                @if (!empty($item['note']))
                                    Catatan: {{ $item['note'] }}
                                @elseif ($item['qty'] > 1)
                                    {{ $item['qty'] }} &times; @rp($item['price'])
                                @else
                                    Tanpa catatan
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-2 self-center shrink-0">
                            <button type="button" class="qty-btn h-8 w-8 rounded-lg border border-brand text-brand grid place-items-center active:scale-90 transition"
                                    data-id="{{ $item['menu_id'] }}" data-delta="-1">
                                <i class="mdi mdi-minus"></i>
                            </button>
                            <span class="qty-val w-5 text-center font-bold" data-id="{{ $item['menu_id'] }}">{{ $item['qty'] }}</span>
                            <button type="button" class="qty-btn h-8 w-8 rounded-lg border border-brand text-brand grid place-items-center active:scale-90 transition"
                                    data-id="{{ $item['menu_id'] }}" data-delta="1">
                                <i class="mdi mdi-plus"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('tenant.show', $tenant) }}"
               class="block w-full text-center bg-brand-light text-brand font-bold rounded-2xl py-3.5 mt-2 active:scale-[0.99] transition">
                + Tambah pesanan lain
            </a>
          </div>

            <div class="mt-6 lg:mt-0 lg:col-span-1 lg:sticky lg:top-24 lg:bg-white lg:rounded-2xl lg:shadow-card lg:border lg:border-line lg:p-5">
                <h3 class="font-extrabold text-[16px] mb-3">Ringkasan Pembayaran</h3>
                <div class="space-y-2 text-[14px]">
                    <div class="flex justify-between text-muted">
                        <span>Subtotal (<span id="sumCount">{{ $cartCount }}</span> item)</span>
                        <span id="sumSubtotal" class="text-ink font-semibold">@rp($subtotal)</span>
                    </div>
                    <div class="flex justify-between text-muted">
                        <span>Biaya layanan</span>
                        <span class="text-ink font-semibold">@rp($serviceFee)</span>
                    </div>
                </div>
                <div class="border-t border-line mt-3 pt-3 flex justify-between items-center">
                    <span class="font-extrabold text-[17px]">Total</span>
                    <span id="sumTotal" class="font-extrabold text-[19px] text-brand">@rp($total)</span>
                </div>

                <a href="{{ route('checkout.qris') }}"
                   class="hidden lg:flex items-center justify-center gap-1 w-full bg-brand text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta mt-5 active:scale-[0.98] transition">
                    Lanjut ke Pembayaran
                </a>
            </div>
        </div>

        <div class="sticky bottom-0 bg-white border-t border-line px-5 pt-3 pb-[calc(1rem+env(safe-area-inset-bottom))] lg:hidden">
            <a href="{{ route('checkout.qris') }}"
               class="flex items-center justify-center gap-1 w-full bg-brand text-white font-bold text-[16px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
                Lanjut ke Pembayaran &middot; <span id="ctaTotal">@rp($total)</span>
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    const token = document.querySelector('meta[name=csrf-token]').content;

    async function updateQty(id, qty) {
        const res = await fetch('{{ route('cart.update') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ menu_id: id, qty }),
        });
        return res.json();
    }

    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const delta = parseInt(btn.dataset.delta, 10);
            const valEl = document.querySelector(`.qty-val[data-id="${id}"]`);
            let qty = parseInt(valEl.textContent, 10) + delta;

            if (qty <= 0) {
                const ok = await SK.confirm({ title: 'Hapus item ini?', text: 'Item akan dihapus dari keranjang.' });
                if (!ok.isConfirmed) return;
            }

            const data = await updateQty(id, Math.max(0, qty));

            if (qty <= 0) {
                const row = document.getElementById('row-' + id);
                if (row) row.remove();
            } else {
                valEl.textContent = qty;
            }

            document.getElementById('sumCount').textContent = data.count;
            document.getElementById('sumSubtotal').textContent = data.subtotal_label;
            document.getElementById('sumTotal').textContent = data.total_label;
            document.getElementById('ctaTotal').textContent = data.total_label;

            if (data.count === 0) location.reload();
        });
    });
</script>
@endpush
@endsection
