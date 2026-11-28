<x-layouts.auth title="Tenant login">
    <x-slot:aside>
        <p class="text-sm font-bold uppercase tracking-[.18em] text-[#e9a27f]">Tenant portal</p>
        <h1 class="mt-4 font-serif text-5xl font-semibold leading-tight">Your home away from home, managed online.</h1>
        <p class="mt-5 leading-7 text-white/65">Check your rent, read announcements, and send concerns to the owner — all from one place.</p>
    </x-slot:aside>

    <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-[#d3e4db] bg-[#edf5f0] px-3 py-1.5"><div class="h-2 w-2 rounded-full bg-[#2f8169]"></div><span class="text-[11px] font-bold uppercase tracking-[.14em] text-[#2f8169]">Tenant portal</span></div>
    <div class="mb-8 mt-4">
        <h1 class="font-serif text-4xl font-semibold text-forest">Account Login</h1>
        <p class="mt-3 text-[#6d7871]">Sign in with the email or tenant ID the owner gave you.</p>
    </div>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-field name="login" label="Email or tenant ID" placeholder="you@email.com or TBH-0001" autocomplete="username" autofocus />
        <div x-data="{ show: false }" class="relative">
            <x-field name="password" label="Password" ::type="show ? 'text' : 'password'" type="password" placeholder="Enter your password" autocomplete="current-password" />
            <button type="button" @click="show = !show" class="absolute right-3 top-[38px] text-xs font-semibold text-[#527064]" x-text="show ? 'Hide' : 'Show'"></button>
        </div>
        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2 font-semibold text-[#55645c]"><input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-accent"> Remember me</label>
            <details class="relative text-right">
                <summary class="list-none font-semibold text-[#34745f]">Forgot password?</summary>
                <div class="absolute right-0 z-10 mt-2 w-64 rounded-xl border bg-white p-4 text-left font-normal leading-5 text-[#5f6c64] shadow-lg">Please contact the owner at <strong>{{ config('tatad.phone') }}</strong>. They can give you a new temporary password.</div>
            </details>
        </div>
        <button type="submit" class="btn btn-primary w-full py-3.5">Sign in to tenant portal <x-icon name="arrow" :size="17" /></button>
    </form>
    <div class="mt-8 space-y-2 border-t pt-6 text-center text-sm text-[#748078]">
        <p>Not a tenant yet? <a href="{{ route('rooms.index') }}" class="font-semibold text-[#285f50] underline underline-offset-2">Browse rooms and apply</a></p>
        <p>Are you the owner? <a href="{{ route('owner.login') }}" class="font-semibold text-[#285f50] underline underline-offset-2">Sign in as Owner / Admin</a></p>
    </div>
</x-layouts.auth>
