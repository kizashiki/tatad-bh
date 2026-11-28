@props(['href' => null, 'label' => 'Back'])
<a href="{{ $href ?? url()->previous() }}" {{ $attributes->merge(['class' => 'mb-7 inline-flex items-center gap-2 text-sm font-semibold text-[#53665c] hover:text-forest']) }}>
    <x-icon name="arrow-left" :size="17" />{{ $label }}
</a>
