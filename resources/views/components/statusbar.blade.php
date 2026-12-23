@props(['tone' => 'dark'])

<div class="flex items-center justify-between px-6 pt-3 pb-1 select-none lg:hidden {{ $tone === 'light' ? 'text-white' : 'text-ink' }}">
    <span class="text-[15px] font-bold tracking-tight">9:41</span>
    <div class="flex items-center gap-1.5 text-[17px] leading-none">
        <i class="mdi mdi-signal-cellular-3"></i>
        <i class="mdi mdi-wifi"></i>
        <i class="mdi mdi-battery"></i>
    </div>
</div>
