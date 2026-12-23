
@extends('layouts.app')
@section('title', $title . ' - SmartKantin')
@section('nav', 'full')

@section('content')
<div class="min-h-screen bg-white lg:flex lg:items-stretch">

    <div class="relative text-white pb-24 lg:w-1/2 lg:pb-0 lg:flex lg:flex-col lg:justify-center"
         style="background:radial-gradient(120% 80% at 80% 0%, #EC2230, #C81522);">
        <x-statusbar tone="light" />
        <div class="px-6 pt-4 pb-2 lg:px-14 lg:pt-0 lg:pb-0 lg:max-w-lg lg:ml-auto lg:mr-8">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-2xl bg-white grid place-items-center shrink-0">
                    <img src="{{ asset('images/brand/logo-app.png') }}" class="h-8 w-8 object-contain" alt="">
                </div>
                <div>
                    <p class="text-[20px] font-extrabold leading-tight">SmartKantin</p>
                    <p class="text-white/85 text-[13px]">{{ $brandSub }}</p>
                </div>
            </div>

            <h1 class="mt-8 text-[32px] font-extrabold tracking-tight">{{ $title }}</h1>
            <p class="text-white/85 text-[14px] mt-1">{{ $subtitle }}</p>
        </div>
    </div>

    <div class="px-5 -mt-12 pb-10 lg:w-1/2 lg:mt-0 lg:px-14 lg:pb-0 lg:flex lg:flex-col lg:justify-center">
        <form action="{{ $action }}" method="POST" class="bg-white rounded-3xl shadow-card px-6 pt-7 pb-6 lg:max-w-md lg:w-full lg:mr-auto lg:shadow-none lg:border lg:border-line">
            @csrf
            <label class="block">
                <span class="font-bold text-[14px]">{{ $idLabel }}</span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ $idPlaceholder }}" autocomplete="username"
                       class="mt-2 w-full h-[52px] rounded-2xl border border-line px-4 text-[15px] outline-none focus:border-brand transition">
            </label>

            <label class="block mt-4">
                <span class="font-bold text-[14px]">Kata Sandi</span>
                <div class="mt-2 flex items-center rounded-2xl border border-line px-4 focus-within:border-brand transition">
                    <input type="password" name="password" id="pwd" placeholder="********" autocomplete="current-password"
                           class="flex-1 h-[52px] bg-transparent outline-none text-[15px]">
                    <button type="button" id="togglePwd" class="text-muted p-1"><i class="mdi mdi-eye-outline text-xl"></i></button>
                </div>
            </label>

            <button type="submit"
                    class="mt-6 w-full bg-brand text-white font-bold text-[16px] rounded-2xl py-3.5 shadow-cta active:scale-[0.98] transition">
                Masuk
            </button>

            @if (! empty($demo))
                <p class="mt-4 text-center text-[12px] text-muted">{{ $demo }}</p>
            @endif
        </form>

        @if (! empty($footer))
            <p class="text-center text-muted text-[13.5px] leading-relaxed mt-6 lg:max-w-md lg:w-full lg:mr-auto">{!! $footer !!}</p>
        @endif
    </div>
</div>

@push('scripts')
<script>
    const pwd = document.getElementById('pwd');
    document.getElementById('togglePwd').addEventListener('click', function () {
        const icon = this.querySelector('i');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'mdi mdi-eye-off-outline text-xl';
            this.classList.add('text-brand');
        } else {
            pwd.type = 'password';
            icon.className = 'mdi mdi-eye-outline text-xl';
            this.classList.remove('text-brand');
        }
    });
</script>
@endpush
@endsection
