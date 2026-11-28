@props(['title'])
@php
    $user = auth()->user();
    $isOwner = $user->isOwner();

    if ($isOwner) {
        $pendingApps = \App\Models\Application::where('status', 'pending')->count();
        $openConcerns = \App\Models\Concern::where('status', 'open')
            ->whereHas('messages', fn ($q) => $q->whereNull('read_at')->where('user_id', '!=', $user->id))
            ->count();
        $nav = [
            ['owner.dashboard', 'owner.dashboard', 'home', 'Dashboard', 0],
            ['owner.rooms.index', 'owner.rooms.*', 'bed', 'Rooms', 0],
            ['owner.applications.index', 'owner.applications.*', 'file', 'Applications', $pendingApps],
            ['owner.tenants.index', 'owner.tenants.*', 'users', 'Tenants', 0],
            ['owner.concerns.index', 'owner.concerns.*', 'message', 'Concerns', $openConcerns],
            ['owner.announcements.index', 'owner.announcements.*', 'bell', 'Announcements', 0],
            ['owner.rules.index', 'owner.rules.*', 'shield', 'House rules', 0],
        ];
        $subtitle = 'Owner / Admin';
    } else {
        $tenancy = $user->activeTenancy;
        $unread = \App\Models\ConcernMessage::whereHas('concern', fn ($q) => $q->where('user_id', $user->id))
            ->where('user_id', '!=', $user->id)->whereNull('read_at')->count();
        $nav = [
            ['tenant.dashboard', 'tenant.dashboard', 'home', 'Dashboard', 0],
            ['tenant.rental', 'tenant.rental', 'file', 'Rental information', 0],
            ['tenant.concerns.index', 'tenant.concerns.*', 'message', 'Messages & concerns', $unread],
            ['tenant.announcements', 'tenant.announcements', 'bell', 'Announcements', 0],
            ['tenant.rules', 'tenant.rules', 'shield', 'House rules', 0],
        ];
        $subtitle = 'Tenant'.($tenancy ? ' · '.$tenancy->room->display_name : '');
    }
@endphp
<x-layouts.base-shell :title="$title" body-class="bg-[#f4f6f3]">
    <div x-data="{ open: false }" class="min-h-screen lg:flex">
        <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-black/30 lg:hidden"></div>
        <aside :class="{ 'translate-x-0!': open }" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-sidebar p-5 text-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}"><x-logo light /></a>
                <button type="button" class="lg:hidden" @click="open = false" aria-label="Close menu"><x-icon name="close" /></button>
            </div>
            <div class="mt-10 text-[10px] font-bold uppercase tracking-[.18em] text-white/35">{{ $isOwner ? 'Management' : 'Tenant menu' }}</div>
            <nav class="mt-3 space-y-1 overflow-y-auto" aria-label="Portal">
                @foreach ($nav as [$route, $pattern, $icon, $label, $badge])
                    <a href="{{ route($route) }}" @class(['portal-link', 'is-active' => request()->routeIs($pattern)])>
                        <x-icon :name="$icon" :size="19" />{{ $label }}
                        @if ($badge)<span class="ml-auto rounded-full bg-accent px-2 py-0.5 text-[10px] font-bold text-white">{{ $badge }}</span>@endif
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto space-y-1 border-t border-white/10 pt-4">
                <a href="{{ route('password.edit') }}" @class(['portal-link', 'is-active' => request()->routeIs('password.*')])><x-icon name="key" :size="18" />Change password</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="portal-link"><x-icon name="logout" :size="18" />Log out</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-[#e0e4df] bg-white/95 px-5 backdrop-blur lg:px-8">
                <button type="button" class="lg:hidden" @click="open = true" aria-label="Open menu"><x-icon name="menu" /></button>
                <div class="hidden text-sm text-[#7b857f] sm:block">{{ $isOwner ? 'Owner Administration' : 'Tenant Portal' }}</div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-bold text-forest">{{ $user->name }}</p>
                        <p class="text-[11px] text-[#89928c]">{{ $subtitle }}</p>
                    </div>
                    <div class="grid h-10 w-10 place-items-center rounded-full bg-[#e7efe9] text-sm font-bold text-[#23634f]">{{ $user->initials() }}</div>
                </div>
            </header>
            <main class="p-5 sm:p-8">
                @if ($user->must_change_password && ! request()->routeIs('password.*'))
                    <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-[#eadfc8] bg-[#fffbf0] p-4 text-sm text-[#766242] sm:flex-row sm:items-center">
                        <x-icon name="key" class="shrink-0 text-[#b27b2e]" />
                        <p class="flex-1"><strong>You are using a temporary password.</strong> Please set your own password to keep your account secure.</p>
                        <a href="{{ route('password.edit') }}" class="btn btn-primary btn-sm">Change password</a>
                    </div>
                @endif
                <x-flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.base-shell>
