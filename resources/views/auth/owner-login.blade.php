<x-layouts.auth title="Owner login" variant="owner" photo="images/building.jpg">
    <x-slot:aside>
        <p class="text-sm font-bold uppercase tracking-[.18em] text-[#e9a27f]">Administration</p>
        <h1 class="mt-4 font-serif text-5xl font-semibold leading-tight">Manage rooms, tenants, and your property.</h1>
        <p class="mt-5 leading-7 text-white/60">Full oversight of applications, balances, concerns, and announcements — all in your admin portal.</p>
    </x-slot:aside>

    <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-[#c8d6d0] bg-[#e4eceb] px-3 py-1.5"><div class="h-2 w-2 rounded-full bg-forest"></div><span class="text-[11px] font-bold uppercase tracking-[.14em] text-forest">Admin access</span></div>
    <div class="mb-8 mt-4">
        <p class="text-[11px] font-bold uppercase tracking-[.2em] text-[#758078]">Owner / Administrator</p>
        <h1 class="mt-2 font-serif text-4xl font-semibold text-forest">Admin login</h1>
        <p class="mt-3 text-[#6d7871]">This portal is restricted to the owner and authorised administrators only.</p>
    </div>
    <form method="POST" action="{{ route('owner.login') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Admin email" type="email" placeholder="owner@tatad.com" autocomplete="username" autofocus />
        <x-field name="password" label="Password" type="password" placeholder="Enter admin password" autocomplete="current-password" />
        <label class="flex items-center gap-2 text-xs font-semibold text-[#55645c]"><input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-accent"> Keep me signed in</label>
        <button type="submit" class="btn btn-primary w-full py-3.5">Sign in to admin portal <x-icon name="arrow" :size="17" /></button>
    </form>
    <div class="mt-8 border-t pt-6 text-center text-sm text-[#748078]">Are you a tenant? <a href="{{ route('login') }}" class="font-semibold text-[#285f50] underline underline-offset-2">Go to tenant login</a></div>
</x-layouts.auth>
