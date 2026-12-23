@extends('layouts.app')
@section('title', 'Tambah Menu - SmartKantin')
@section('shell-class', 'bg-white')
@section('nav', 'tenant')
@section('nav-active', 'menu')

@section('content')
<div class="min-h-screen bg-white flex flex-col lg:max-w-2xl lg:mx-auto lg:w-full lg:pt-4">
    <x-statusbar />
    <x-topbar title="Tambah Menu" :back="route('tenant.menu')" />

    <form action="{{ route('tenant.menu.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col px-5">
        @csrf

        <label class="block font-bold text-[15px]">Foto Menu</label>
        <label for="photo" class="mt-2 block rounded-2xl border-2 border-dashed border-line h-44 grid place-items-center cursor-pointer overflow-hidden relative bg-appbg/30">
            <div id="photoPlaceholder" class="text-center text-muted">
                <i class="mdi mdi-image-outline text-4xl"></i>
                <p class="text-[14px] mt-1">Ketuk untuk unggah foto</p>
            </div>
            <img id="photoPreview" class="hidden absolute inset-0 w-full h-full object-contain bg-white" alt="">
            <input type="file" id="photo" name="photo" accept="image/*" class="hidden">
        </label>

        <label class="block mt-5">
            <span class="font-bold text-[15px]">Nama Menu</span>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Mie Ayam Jumbo"
                   class="mt-2 w-full h-[52px] rounded-2xl border border-line px-4 text-[15px] outline-none focus:border-brand transition">
        </label>

        <label class="block mt-4">
            <span class="font-bold text-[15px]">Kategori</span>
            <input type="text" name="category" value="{{ old('category') }}" list="categoryList" placeholder="Makanan / Minuman / Snack"
                   class="mt-2 w-full h-[52px] rounded-2xl border border-line px-4 text-[15px] outline-none focus:border-brand transition">
            <datalist id="categoryList">
                <option value="Makanan"><option value="Minuman"><option value="Snack"><option value="Mie">
            </datalist>
        </label>

        <label class="block mt-4">
            <span class="font-bold text-[15px]">Harga</span>
            <div class="mt-2 flex items-center rounded-2xl border border-line px-4 focus-within:border-brand transition">
                <span class="text-muted text-[15px] mr-1">Rp</span>
                <input type="number" name="price" value="{{ old('price') }}" min="0" placeholder="21000"
                       class="flex-1 h-[52px] bg-transparent outline-none text-[15px]">
            </div>
        </label>

        <label class="block mt-4">
            <span class="font-bold text-[15px]">Deskripsi</span>
            <textarea name="description" rows="3" placeholder="Mie Ayam dengan porsi lebih banyak"
                      class="mt-2 w-full rounded-2xl border border-line px-4 py-3 text-[15px] outline-none focus:border-brand transition resize-none">{{ old('description') }}</textarea>
        </label>

        <div class="mt-5">
            <span class="font-bold text-[15px]">Status Ketersediaan</span>
            <div class="mt-2 flex items-center justify-between rounded-2xl border border-line px-4 py-4">
                <span class="text-[15px]" id="availLabel">Tersedia</span>
                <input type="hidden" name="is_available" id="isAvailable" value="1">
                <button type="button" id="availToggle" aria-label="Toggle ketersediaan"
                        class="relative h-8 w-14 rounded-full transition bg-success">
                    <span class="absolute top-1 h-6 w-6 rounded-full bg-white shadow transition-all left-7"></span>
                </button>
            </div>
        </div>

        <div class="mt-auto py-6">
            <button type="submit" class="w-full bg-brand text-white font-bold text-[17px] rounded-2xl py-4 shadow-cta active:scale-[0.98] transition">
                Simpan Menu
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('photo').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        const img = document.getElementById('photoPreview');
        img.src = url;
        img.classList.remove('hidden');
        document.getElementById('photoPlaceholder').classList.add('hidden');
    });

    const toggle = document.getElementById('availToggle');
    const knob = toggle.querySelector('span');
    const input = document.getElementById('isAvailable');
    const label = document.getElementById('availLabel');
    toggle.addEventListener('click', () => {
        const on = input.value === '1';
        input.value = on ? '0' : '1';
        toggle.classList.toggle('bg-success', !on);
        toggle.classList.toggle('bg-[#D8D8DC]', on);
        knob.classList.toggle('left-7', !on);
        knob.classList.toggle('left-1', on);
        label.textContent = on ? 'Tidak tersedia' : 'Tersedia';
    });
</script>
@endpush
@endsection
