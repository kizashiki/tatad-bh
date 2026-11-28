@props(['icon', 'label', 'value', 'detail' => null, 'accent' => false, 'href' => null])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif @class([
    'block rounded-2xl border p-5 transition',
    'border-[#d4e4dc] bg-[#eaf3ee]' => $accent,
    'border-[#e0e4df] bg-white' => ! $accent,
    'hover:-translate-y-0.5 hover:shadow-md' => $href,
])>
    <div class="flex items-center gap-3"><div class="icon-tile"><x-icon :name="$icon" /></div><span class="text-sm text-[#727e76]">{{ $label }}</span></div>
    <p class="mt-5 text-2xl font-bold text-forest">{{ $value }}</p>
    @if ($detail)<p class="mt-1 text-xs text-[#838d87]">{{ $detail }}</p>@endif
</{{ $tag }}>
