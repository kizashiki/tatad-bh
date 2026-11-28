@props(['title', 'variant' => 'tenant', 'photo' => 'images/building.jpg'])
@php $owner = $variant === 'owner'; @endphp
<x-layouts.base-shell :title="$title">
    <div class="grid min-h-screen lg:grid-cols-[.9fr_1.1fr]">
        <div @class(['relative hidden overflow-hidden lg:block', 'bg-[#1a2e28]' => $owner, 'bg-[#14392f]' => ! $owner])>
            <img src="{{ asset($photo) }}" alt="" @class(['absolute inset-0 h-full w-full object-cover', 'opacity-20' => $owner, 'opacity-35' => ! $owner])>
            <div @class(['absolute inset-0 bg-gradient-to-t to-transparent', 'from-[#111f1b] via-[#1a2e28]/60' => $owner, 'from-[#12382f] via-[#14392f]/45' => ! $owner])></div>
            <div class="relative flex h-full flex-col justify-between p-12">
                <a href="{{ route('home') }}"><x-logo light /></a>
                <div class="max-w-md text-white">{{ $aside }}</div>
            </div>
        </div>
        <div @class(['flex items-center justify-center px-5 py-12', 'bg-[#f7f6f2]' => $owner, 'bg-cream' => ! $owner])>
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-block lg:hidden"><x-logo /></a>
                <div><x-back-link :href="route('home')" label="Back to website" /></div>
                <x-flash />
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layouts.base-shell>
