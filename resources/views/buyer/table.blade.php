@extends('layouts.app')
@section('title', 'Input Nomor Meja')
@section('shell-class', 'bg-white')
@section('nav', 'full')

@section('content')
<div class="min-h-screen flex flex-col bg-white">
    <x-statusbar />
    <x-topbar title="Input Nomor Meja" :back="route('scan')" />

    <form action="{{ route('table.set') }}" method="POST" id="tableForm" class="flex-1 flex flex-col px-6 lg:max-w-md lg:mx-auto lg:w-full lg:pt-4">
        @csrf
        <div class="text-center mt-2">
            <div class="mx-auto h-20 w-20 rounded-3xl bg-brand-light grid place-items-center">
                <i class="mdi mdi-table-chair text-4xl text-brand"></i>
            </div>
            <h2 class="mt-5 text-2xl font-extrabold">Masukkan Nomor Meja</h2>
            <p class="mt-2 text-muted text-[14px] leading-relaxed px-2">
                Nomor meja tertera pada stiker di meja kamu. Masukkan agar pesanan diantar ke tempat yang benar.
            </p>
        </div>

        <div class="mt-7">
            <div id="display"
                 class="h-20 rounded-2xl border-2 border-brand grid place-items-center text-3xl font-extrabold tracking-[0.1em] text-ink">
                <span id="displayValue" class="text-muted/40">00</span>
            </div>
            <p class="text-center text-muted text-[13px] mt-2">Contoh: 01 - 50</p>
        </div>
        <input type="hidden" name="table_number" id="tableNumber" value="">

        <div class="grid grid-cols-3 gap-3.5 mt-6">
            @foreach (['1','2','3','4','5','6','7','8','9'] as $n)
                <button type="button" data-key="{{ $n }}"
                        class="numkey h-16 rounded-2xl border border-line bg-white text-2xl font-bold text-ink shadow-soft active:scale-95 active:bg-appbg transition">{{ $n }}</button>
            @endforeach
            <span></span>
            <button type="button" data-key="0"
                    class="numkey h-16 rounded-2xl border border-line bg-white text-2xl font-bold text-ink shadow-soft active:scale-95 active:bg-appbg transition">0</button>
            <button type="button" id="backspace"
                    class="h-16 rounded-2xl grid place-items-center text-2xl text-ink active:scale-95 transition">
                <i class="mdi mdi-backspace-outline"></i>
            </button>
        </div>

        <div class="mt-auto py-6">
            <button type="submit" id="continueBtn"
                    class="w-full bg-brand text-white font-bold text-[17px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition disabled:opacity-40 disabled:shadow-none">
                Lanjutkan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let val = '';
    const dv = document.getElementById('displayValue');
    const hidden = document.getElementById('tableNumber');
    const btn = document.getElementById('continueBtn');

    function render() {
        if (val === '') {
            dv.textContent = '00';
            dv.classList.add('text-muted/40');
            dv.classList.remove('text-ink');
        } else {
            dv.textContent = val;
            dv.classList.remove('text-muted/40');
            dv.classList.add('text-ink');
        }
        hidden.value = val;
        btn.disabled = val === '';
    }
    render();

    document.querySelectorAll('.numkey').forEach(k => k.addEventListener('click', () => {
        if (val.length >= 2) return;
        val += k.dataset.key;
        render();
    }));
    document.getElementById('backspace').addEventListener('click', () => {
        val = val.slice(0, -1);
        render();
    });

    document.getElementById('tableForm').addEventListener('submit', (e) => {
        if (val === '') {
            e.preventDefault();
            SK.toast('error', 'Masukkan nomor meja dulu');
        }
    });
</script>
@endpush
@endsection
