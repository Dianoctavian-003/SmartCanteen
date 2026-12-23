@extends('layouts.app')
@section('title', 'Pesanan Masuk - SmartKantin')
@section('nav', 'tenant')
@section('nav-active', 'pesanan')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-2 lg:pt-0">
        <h1 class="text-[22px] font-extrabold tracking-tight">Pesanan Masuk</h1>
    </div>

    <div class="px-5 mt-4 space-y-4 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4 lg:items-start">
        @forelse ($orders as $order)
            <div class="bg-white rounded-2xl p-4 shadow-card">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-[17px]">#{{ $order->code }}</span>
                        <span class="text-[12px] font-semibold bg-appbg text-muted px-2 py-0.5 rounded-md">Meja {{ $order->table_number }}</span>
                    </div>
                    <span class="text-muted text-[13px]">{{ $order->created_at->format('H:i') }}</span>
                </div>

                <div class="border-t border-line my-3"></div>

                <div class="space-y-1.5">
                    @foreach ($order->items as $item)
                        <div class="flex justify-between text-[14px]">
                            <span>{{ $item->qty }}&times; {{ $item->name }}</span>
                            <span class="font-bold">@rp($item->lineTotal())</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-line my-3"></div>

                @php
                    $badge = [
                        'new'       => ['Baru', 'bg-brand-light text-brand'],
                        'preparing' => ['Disiapkan', 'bg-[#FDF0DD] text-warn'],
                        'ready'     => ['Siap diambil', 'bg-success-bg text-success'],
                    ][$order->status] ?? [$order->statusLabel(), 'bg-appbg text-muted'];
                @endphp
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-[16px]">Total &middot; @rp($order->total)</span>
                    <span class="text-[12px] font-bold {{ $badge[1] }} px-2.5 py-1 rounded-lg">{{ $badge[0] }}</span>
                </div>

                @if ($order->status === 'new')
                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <form action="{{ route('tenant.orders.reject', $order) }}" method="POST" class="confirm-form"
                              data-title="Tolak pesanan #{{ $order->code }}?" data-icon="warning" data-confirm="Ya, tolak">
                            @csrf
                            <button type="button" class="confirm-btn w-full border border-line bg-white text-ink font-bold rounded-2xl py-3.5 active:scale-[0.98] transition">Tolak</button>
                        </form>
                        <form action="{{ route('tenant.orders.accept', $order) }}" method="POST" class="confirm-form"
                              data-title="Terima pesanan #{{ $order->code }}?" data-icon="question" data-confirm="Ya, terima">
                            @csrf
                            <button type="button" class="confirm-btn w-full bg-brand text-white font-bold rounded-2xl py-3.5 shadow-cta active:scale-[0.98] transition">Terima</button>
                        </form>
                    </div>
                @elseif ($order->status === 'preparing')
                    <form action="{{ route('tenant.orders.ready', $order) }}" method="POST" class="mt-4">
                        @csrf
                        <button class="w-full bg-brand text-white font-bold rounded-2xl py-3.5 shadow-cta active:scale-[0.98] transition">
                            <i class="mdi mdi-bell-ring-outline"></i> Tandai Siap Diambil
                        </button>
                    </form>
                @elseif ($order->status === 'ready')
                    <form action="{{ route('tenant.orders.done', $order) }}" method="POST" class="mt-4">
                        @csrf
                        <button class="w-full bg-success text-white font-bold rounded-2xl py-3.5 shadow-cta active:scale-[0.98] transition">
                            <i class="mdi mdi-check-circle-outline"></i> Tandai Selesai
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center text-muted shadow-card mt-6">
                <i class="mdi mdi-inbox-outline text-5xl"></i>
                <p class="mt-3 text-[15px]">Tidak ada pesanan aktif saat ini.</p>
            </div>
        @endforelse
    </div>
</div>

<x-bottom-nav role="tenant" active="pesanan" />

@push('scripts')
<script>
    document.querySelectorAll('.confirm-form').forEach(form => {
        form.querySelector('.confirm-btn').addEventListener('click', () => {
            Swal.fire({
                title: form.dataset.title, icon: form.dataset.icon,
                showCancelButton: true, reverseButtons: true,
                confirmButtonColor: '#E11C2A', cancelButtonColor: '#9CA3AF',
                confirmButtonText: form.dataset.confirm, cancelButtonText: 'Batal',
                customClass: { popup: '!rounded-3xl' }
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });
</script>
@endpush
@endsection
