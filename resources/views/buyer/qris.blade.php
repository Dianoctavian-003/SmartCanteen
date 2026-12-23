@extends('layouts.app')
@section('title', 'Bayar dengan QRIS')
@section('nav', 'full')

@section('content')
<div class="min-h-screen bg-appbg flex flex-col">
    <x-statusbar />
    <x-topbar title="Bayar dengan QRIS" :back="route('cart')" />

    <div class="flex-1 px-5 lg:max-w-md lg:mx-auto lg:w-full lg:pt-2">
        <div class="text-center mt-1">
            <p class="text-muted text-[14px]">Selesaikan dalam</p>
            <p id="countdown" class="text-4xl font-extrabold text-brand mt-1 tracking-tight">05:00</p>
        </div>

        <div class="bg-white rounded-3xl shadow-card p-6 mt-5 text-center">
            <p class="font-bold text-[17px]"><span class="text-brand">QRIS</span> <span class="text-muted">&middot;</span> SmartKantin</p>
            <div class="mt-4 mx-auto w-56 h-56 rounded-2xl border border-line grid place-items-center bg-white overflow-hidden p-2">
                <img src="{{ asset('images/brand/qris-v2.png') }}" alt="QRIS SmartKantin" class="w-full h-full object-contain">
            </div>
            <p class="text-muted text-[14px] mt-5">Total Pembayaran</p>
            <p class="text-3xl font-extrabold mt-1">@rp($total)</p>
        </div>

        <div class="mt-5 rounded-2xl border border-[#F3E2B8] bg-[#FFFBEF] p-4">
            <p class="font-bold text-[14px] text-[#7A5B12] mb-2">Cara bayar:</p>
            <ol class="space-y-1.5 text-[13.5px] text-[#7A5B12]/90">
                <li>1. Buka aplikasi e-wallet / m-banking</li>
                <li>2. Pilih menu Scan QRIS, arahkan ke kode di atas</li>
                <li>3. Konfirmasi &amp; selesaikan pembayaran</li>
            </ol>
        </div>
    </div>

    <div class="px-5 pt-3 pb-[calc(1.25rem+env(safe-area-inset-bottom))] lg:max-w-md lg:mx-auto lg:w-full lg:pb-10">
        <form action="{{ route('checkout.pay') }}" method="POST" id="payForm">
            @csrf
            <button type="button" id="payBtn"
                    class="w-full bg-brand text-white font-bold text-[17px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
                Saya Sudah Bayar
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let secs = 300;
    const cd = document.getElementById('countdown');
    const t = setInterval(() => {
        secs--;
        const m = String(Math.floor(secs / 60)).padStart(2, '0');
        const s = String(secs % 60).padStart(2, '0');
        cd.textContent = `${m}:${s}`;
        if (secs <= 0) { clearInterval(t); cd.textContent = '00:00'; }
    }, 1000);

    document.getElementById('payBtn').addEventListener('click', () => {
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: 'Pastikan pembayaran QRIS sudah berhasil sebelum melanjutkan.',
            icon: 'question', showCancelButton: true, reverseButtons: true,
            confirmButtonColor: '#E11C2A', cancelButtonColor: '#9CA3AF',
            confirmButtonText: 'Ya, sudah bayar', cancelButtonText: 'Belum',
            customClass: { popup: '!rounded-3xl' }
        }).then(r => { if (r.isConfirmed) document.getElementById('payForm').submit(); });
    });
</script>
@endpush
@endsection
