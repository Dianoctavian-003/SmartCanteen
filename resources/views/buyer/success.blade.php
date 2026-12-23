@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')
@section('shell-class', 'bg-white')
@section('nav', 'full')

@section('content')
<div class="min-h-screen bg-white flex flex-col">
    <x-statusbar />

    <div class="flex-1 px-5 pt-4 lg:max-w-lg lg:mx-auto lg:w-full">

        <div class="text-center">
            <div class="mx-auto h-24 w-24 rounded-full bg-success-bg grid place-items-center">
                <div class="h-16 w-16 rounded-full bg-success grid place-items-center">
                    <i class="mdi mdi-check text-white text-4xl"></i>
                </div>
            </div>
            <h1 class="mt-5 text-2xl font-extrabold">Pembayaran Berhasil!</h1>
            <p class="mt-1.5 text-muted text-[14px]">Pesanan kamu sudah diteruskan ke tenant</p>
        </div>

        <div class="mt-6 bg-brand-light rounded-2xl p-5 flex items-center justify-between">
            <div>
                <p class="text-brand/80 text-[12.5px] font-bold">Nomor Pesanan</p>
                <p class="text-brand text-[28px] font-extrabold leading-tight">#{{ $order->code }}</p>
            </div>
            <div class="text-right">
                <p class="text-brand/80 text-[12.5px] font-bold">Meja</p>
                <p class="text-brand text-[28px] font-extrabold leading-tight">{{ $order->table_number }}</p>
            </div>
        </div>
        <p class="text-center text-muted text-[13px] mt-2.5">Tunjukkan nomor ini saat mengambil pesanan</p>

        @php
            $statusBadge = [
                'new'       => ['mdi-timer-sand', '&plusmn; 12 mnt'],
                'preparing' => ['mdi-timer-sand', '&plusmn; 12 mnt'],
                'ready'     => ['mdi-bell-ring', 'Siap diambil'],
                'done'      => ['mdi-check-circle', 'Selesai'],
                'rejected'  => ['mdi-close-circle', 'Ditolak'],
            ][$order->status] ?? ['mdi-timer-sand', '&plusmn; 12 mnt'];
        @endphp
        <div class="mt-6 flex items-center justify-between">
            <h2 class="font-extrabold text-[17px]">Status Pesanan</h2>
            <span class="flex items-center gap-1 text-brand font-bold text-[14px]"><i class="mdi {{ $statusBadge[0] }} text-base"></i>{!! $statusBadge[1] !!}</span>
        </div>
        @unless (in_array($order->status, ['done', 'rejected']))
            <p class="text-muted text-[12px] mt-1 flex items-center gap-1"><i class="mdi mdi-autorenew mdi-spin text-sm"></i> Status diperbarui otomatis</p>
        @endunless

        <div class="mt-4">
            @php
                if ($order->status === 'rejected') {
                    $steps = [
                        ['done', 'Pembayaran diterima', $order->created_at->format('H:i') . ' &middot; ' . $order->payment_method],
                        ['active', 'Pesanan ditolak tenant', 'Mohon maaf, pesanan tidak dapat diproses saat ini.'],
                    ];
                } else {
                    $stage  = ['new' => 1, 'preparing' => 1, 'ready' => 2, 'done' => 3][$order->status] ?? 1;
                    $isDone = $order->status === 'done';
                    $defs = [
                        ['Pembayaran diterima', $order->created_at->format('H:i') . ' &middot; ' . $order->payment_method],
                        ['Sedang disiapkan', 'Tenant ' . $order->tenant->name . ' sedang menyiapkan pesananmu'],
                        ['Siap diambil', 'Pesanan siap, silakan ambil di tenant ' . $order->tenant->name],
                        ['Selesai', 'Pesanan sudah diambil. Selamat menikmati!'],
                    ];
                    $steps = [];
                    foreach ($defs as $i => [$t, $d]) {
                        $state = $i < $stage ? 'done' : ($i === $stage ? ($isDone ? 'done' : 'active') : 'pending');
                        $steps[] = [$state, $t, $d];
                    }
                }
            @endphp
            @foreach ($steps as $i => [$state, $title, $desc])
                <div class="flex gap-3.5">
                    <div class="flex flex-col items-center">
                        @if ($state === 'done')
                            <div class="h-8 w-8 rounded-full bg-success grid place-items-center text-white"><i class="mdi mdi-check text-lg"></i></div>
                        @elseif ($state === 'active')
                            <div class="h-8 w-8 rounded-full bg-brand grid place-items-center text-white font-bold text-[14px]">{{ $i + 1 }}</div>
                        @else
                            <div class="h-8 w-8 rounded-full bg-appbg border border-line grid place-items-center text-muted font-bold text-[14px]">{{ $i + 1 }}</div>
                        @endif
                        @if (! $loop->last)
                            <span class="w-0.5 flex-1 min-h-[34px] {{ $state === 'done' ? 'bg-success' : 'bg-line' }}"></span>
                        @endif
                    </div>
                    <div class="pb-5 pt-0.5">
                        <h3 class="font-bold text-[15px] {{ $state === 'active' ? 'text-brand' : ($state === 'pending' ? 'text-muted' : 'text-ink') }}">{{ $title }}</h3>
                        <p class="text-muted text-[12.5px] mt-0.5">{!! $desc !!}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-2 rounded-2xl border border-line p-4">
            <h3 class="font-extrabold text-[15px] mb-3">Detail Pesanan</h3>
            <div class="space-y-2">
                @foreach ($order->items as $item)
                    <div class="flex justify-between text-[14px]">
                        <span class="text-ink">{{ $item->qty }}&times; {{ $item->name }}</span>
                        <span class="font-bold">@rp($item->lineTotal())</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-line mt-3 pt-3 flex justify-between items-center">
                <span class="font-extrabold text-[16px]">Total Dibayar</span>
                <span class="font-extrabold text-[17px] text-brand">@rp($order->total)</span>
            </div>
        </div>
    </div>

    <div class="px-5 pt-3 pb-[calc(1.25rem+env(safe-area-inset-bottom))] lg:max-w-lg lg:mx-auto lg:w-full lg:pb-10">
        <a href="{{ route('home') }}"
           class="block w-full text-center border border-line bg-white text-ink font-bold text-[16px] rounded-2xl py-4 active:scale-[0.98] transition">
            Kembali ke Beranda
        </a>
    </div>
</div>

@push('scripts')
<script>
    @unless (in_array($order->status, ['done', 'rejected']))
        setTimeout(function () { window.location.reload(); }, 4000);
    @endunless
</script>
@endpush
@endsection
