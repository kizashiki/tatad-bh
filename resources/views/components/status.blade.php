@props(['style' => 'status-gray'])
<span {{ $attributes->merge(['class' => 'status '.$style]) }}>{{ $slot }}</span>
