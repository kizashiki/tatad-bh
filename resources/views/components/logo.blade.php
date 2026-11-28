@props(['light' => false])
<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <div @class(['grid h-10 w-10 place-items-center rounded-xl text-white', 'bg-white/12' => $light, 'bg-forest' => ! $light])>
        <x-icon name="bed" :size="21" />
    </div>
    <div class="text-left">
        <div @class(['text-[15px] font-extrabold tracking-[.08em]', 'text-white' => $light, 'text-forest' => ! $light])>TATAD</div>
        <div @class(['text-[10px] font-semibold tracking-[.16em]', 'text-white/60' => $light, 'text-[#758078]' => ! $light])>BOARDING HOUSE</div>
    </div>
</div>
