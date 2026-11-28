@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-start gap-3 rounded-2xl border border-[#cfe5da] bg-[#eef7f2] p-4 text-sm text-[#22604d]">
        <x-icon name="check" class="mt-0.5 shrink-0" :size="18" />
        <div class="flex-1">{{ session('success') }}</div>
        <button type="button" @click="show = false" class="text-[#5f8f7d] hover:text-[#22604d]" aria-label="Dismiss"><x-icon name="close" :size="16" /></button>
    </div>
@endif
@if (session('error'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#efc8c0] bg-[#fdf1ee] p-4 text-sm text-[#93402f]">
        <x-icon name="alert" class="mt-0.5 shrink-0" :size="18" />
        <div class="flex-1">{{ session('error') }}</div>
    </div>
@endif
@if (session('credentials'))
    @php $cred = session('credentials'); @endphp
    <div class="mb-6 rounded-2xl border border-[#eadfc8] bg-[#fffbf0] p-5 text-sm text-[#5f4f33]">
        <div class="flex items-center gap-2 font-bold text-[#594c37]"><x-icon name="key" :size="18" /> Tenant login details — give these to {{ $cred['name'] }}</div>
        <dl class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl bg-white px-4 py-3"><dt class="text-[10px] font-bold uppercase tracking-[.12em] text-[#9a8a6c]">Tenant ID</dt><dd class="mt-1 font-mono font-bold">{{ $cred['code'] }}</dd></div>
            <div class="rounded-xl bg-white px-4 py-3"><dt class="text-[10px] font-bold uppercase tracking-[.12em] text-[#9a8a6c]">Email</dt><dd class="mt-1 font-bold break-all">{{ $cred['email'] }}</dd></div>
            <div class="rounded-xl bg-white px-4 py-3"><dt class="text-[10px] font-bold uppercase tracking-[.12em] text-[#9a8a6c]">Temporary password</dt><dd class="mt-1 font-mono font-bold">{{ $cred['password'] }}</dd></div>
        </dl>
        <p class="mt-3 text-xs text-[#86755a]">This password is shown only once. The tenant will be asked to change it after their first login.</p>
    </div>
@endif
