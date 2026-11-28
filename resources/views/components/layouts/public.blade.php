@props(['title' => null])
<x-layouts.base-shell :title="$title">
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[#e7e9e4] bg-cream/95 backdrop-blur">
        <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-5 lg:px-8">
            <a href="{{ route('home') }}" aria-label="Home"><x-logo /></a>
            <nav class="hidden items-center gap-8 md:flex" aria-label="Main">
                <a href="{{ route('home') }}" @class(['nav-link', 'is-active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('rooms.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('rooms.*', 'applications.*')])>Rooms</a>
                <a href="{{ route('home') }}#about" class="nav-link">About</a>
                <a href="{{ route('rules') }}" @class(['nav-link', 'is-active' => request()->routeIs('rules')])>House rules</a>
                <a href="{{ route('home') }}#location" class="nav-link">Location</a>
                <a href="#contact" class="nav-link">Contact</a>
                @auth
                    <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('tenant.dashboard') }}" class="btn btn-secondary"><x-icon name="user" :size="17" /> My portal</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary"><x-icon name="user" :size="17" /> Log in</a>
                @endauth
            </nav>
            <button type="button" class="md:hidden" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
                <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
            </button>
        </div>
        <div x-show="open" x-collapse x-cloak class="border-t bg-white md:hidden">
            <div class="flex flex-col gap-1 px-5 py-4">
                <a class="mobile-link" href="{{ route('home') }}">Home</a>
                <a class="mobile-link" href="{{ route('rooms.index') }}">Available rooms</a>
                <a class="mobile-link" href="{{ route('rules') }}">House rules</a>
                <a class="mobile-link" href="{{ route('home') }}#location">Location &amp; directions</a>
                <a class="mobile-link" href="{{ route('applications.track') }}">Track my application</a>
                <a class="mobile-link" href="{{ route('login') }}">Account login</a>
            </div>
        </div>
    </header>

    {{ $slot }}

    <footer id="contact" class="bg-forest-deep text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 md:grid-cols-[1.3fr_1fr_1fr] lg:px-8">
            <div>
                <x-logo light />
                <p class="mt-5 max-w-sm text-sm leading-6 text-white/65">A safe, comfortable, and convenient home for students and young professionals in the heart of the community.</p>
            </div>
            <div>
                <p class="footer-title">Quick links</p>
                <div class="mt-4 space-y-3 text-sm text-white/65">
                    <a href="{{ route('rooms.index') }}" class="block transition-colors hover:text-white">Available rooms</a>
                    <a href="{{ route('rules') }}" class="block transition-colors hover:text-white">House rules</a>
                    <a href="{{ route('applications.track') }}" class="block transition-colors hover:text-white">Track my application</a>
                    <a href="{{ route('login') }}" class="block transition-colors hover:text-white">Account login</a>
                </div>
            </div>
            <div>
                <p class="footer-title">Contact us</p>
                <div class="mt-4 space-y-3 text-sm text-white/65">
                    <p class="flex items-center gap-2"><x-icon name="phone" :size="15" /> <a href="tel:{{ preg_replace('/\s+/', '', config('tatad.phone')) }}" class="hover:text-white">{{ config('tatad.phone') }}</a></p>
                    <p class="flex items-center gap-2"><x-icon name="mail" :size="15" /> <a href="mailto:{{ config('tatad.email') }}" class="hover:text-white">{{ config('tatad.email') }}</a></p>
                    <p class="flex items-center gap-2"><x-icon name="map" :size="15" /> <a href="{{ route('home') }}#location" class="hover:text-white">{{ config('tatad.address') }}</a></p>
                    <p class="flex items-center gap-2"><x-icon name="clock" :size="15" /> {{ config('tatad.office_hours') }}</p>
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center gap-3 border-t border-white/10 px-5 py-5 sm:flex-row sm:justify-between lg:px-8">
            <p class="text-xs text-white/45">© {{ now()->year }} {{ config('tatad.name') }}. All rights reserved.</p>
            <a href="{{ route('owner.login') }}" class="text-[11px] font-semibold tracking-wide text-white/35 transition-colors hover:text-white/60">Owner / Admin login</a>
        </div>
    </footer>
</x-layouts.base-shell>
