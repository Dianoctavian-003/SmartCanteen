@props(['title' => '', 'back' => null])
<div {{ $attributes->merge(['class' => 'flex items-center gap-4 px-5 pt-1 pb-4']) }}>
    @if($back)
        <a href="{{ $back }}"
           class="grid place-items-center h-11 w-11 rounded-2xl bg-white border border-line shadow-soft active:scale-95 transition shrink-0">
            <i class="mdi mdi-chevron-left text-2xl text-ink"></i>
        </a>
    @endif
    <h1 class="text-[22px] font-extrabold tracking-tight">{{ $title }}</h1>
    @isset($right)
        <div class="ml-auto">{{ $right }}</div>
    @endisset
</div>
