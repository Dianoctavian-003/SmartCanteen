@extends('layouts.app')
@section('title', 'Transaksi - SmartKantin')
@section('nav', 'kasir')
@section('nav-active', 'transaksi')

@section('content')
<div class="min-h-screen bg-appbg pb-28 lg:pb-12 lg:max-w-[940px] lg:mx-auto lg:px-2 lg:pt-6">
    <x-statusbar />

    <div class="px-5 pt-2 lg:pt-0">
        <h1 class="text-[22px] font-extrabold tracking-tight">Transaksi</h1>
    </div>

    <form action="{{ route('kasir.transactions') }}" method="GET" class="px-5 mt-4">
        <div class="flex items-center gap-2.5 bg-white border border-line rounded-2xl px-4 h-12 shadow-soft">
            <i class="mdi mdi-magnify text-xl text-muted"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. pesanan / tenant..."
                   class="flex-1 bg-transparent outline-none text-[15px] placeholder:text-muted">
            @if ($search !== '')
                <a href="{{ route('kasir.transactions') }}"><i class="mdi mdi-close-circle text-lg text-muted"></i></a>
            @endif
        </div>
    </form>

    <div class="px-5 mt-3">
        <div class="flex items-center justify-between bg-brand-light rounded-2xl px-4 py-3.5">
            <div>
                <p class="text-muted text-[13px]">{{ $todayCount }} transaksi &middot; hari ini</p>
                <p class="text-brand font-extrabold text-[20px] mt-0.5">@rp($todayTotal)</p>
            </div>
            <i class="mdi mdi-chart-box text-brand text-2xl"></i>
        </div>
    </div>

    <div class="px-5 mt-4 space-y-3 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-4">
        @forelse ($transactions as $trx)
            <a href="{{ route('kasir.transactions.show', $trx) }}"
               class="flex items-center gap-3.5 bg-white rounded-2xl p-3.5 shadow-card active:scale-[0.99] transition">
                <img src="{{ asset($trx->tenant->logo) }}" class="h-12 w-12 rounded-2xl object-cover bg-appbg shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-[16px]">#{{ $trx->code }}</span>
                        <span class="text-[11px] font-semibold bg-appbg text-muted px-2 py-0.5 rounded-md">Meja {{ $trx->table_number }}</span>
                    </div>
                    <p class="text-muted text-[13px] mt-0.5 truncate">{{ $trx->tenant->name }} &middot; {{ $trx->created_at->format('H:i') }}</p>
                </div>
                <span class="font-extrabold text-[16px]">@rp($trx->total)</span>
            </a>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center text-muted shadow-card mt-4">
                <i class="mdi mdi-receipt-text-outline text-5xl"></i>
                <p class="mt-3 text-[15px]">{{ $search !== '' ? 'Transaksi tidak ditemukan.' : 'Belum ada transaksi hari ini.' }}</p>
            </div>
        @endforelse
    </div>

    @if ($transactions->hasPages())
        <div class="px-5 mt-5 flex items-center justify-between gap-3">
            @if ($transactions->onFirstPage())
                <span class="flex-1 text-center rounded-2xl border border-line bg-white text-muted/50 font-bold py-3">Sebelumnya</span>
            @else
                <a href="{{ $transactions->previousPageUrl() }}" class="flex-1 text-center rounded-2xl border border-line bg-white text-ink font-bold py-3 active:scale-[0.98] transition">Sebelumnya</a>
            @endif

            <span class="text-muted text-[13px] shrink-0 font-semibold">Hal {{ $transactions->currentPage() }}/{{ $transactions->lastPage() }}</span>

            @if ($transactions->hasMorePages())
                <a href="{{ $transactions->nextPageUrl() }}" class="flex-1 text-center rounded-2xl bg-brand text-white font-bold py-3 shadow-cta active:scale-[0.98] transition">Berikutnya</a>
            @else
                <span class="flex-1 text-center rounded-2xl border border-line bg-white text-muted/50 font-bold py-3">Berikutnya</span>
            @endif
        </div>
        <p class="px-5 mt-2 text-center text-muted text-[12px]">
            Menampilkan {{ $transactions->firstItem() }}-{{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi hari ini
        </p>
    @endif
</div>

<x-bottom-nav role="kasir" active="transaksi" />
@endsection
