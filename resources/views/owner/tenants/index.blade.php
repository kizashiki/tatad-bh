<x-layouts.portal title="Tenants">
    <x-page-heading eyebrow="Occupancy" title="Tenants" copy="Manage tenant records, room assignments, and balances.">
        <x-slot:action><a href="{{ route('owner.tenants.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add tenant</a></x-slot:action>
    </x-page-heading>

    <div class="mb-6 flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
        <div class="flex flex-wrap gap-1">
            <a href="{{ route('owner.tenants.index') }}" @class(['pill-tab', 'is-active' => $view === 'active' && $payment === 'all'])>Current <span class="opacity-60">{{ $counts['active'] }}</span></a>
            @foreach (['overdue' => 'Overdue', 'due-soon' => 'Due soon', 'upcoming' => 'Upcoming', 'paid' => 'Paid'] as $k => $label)
                <a href="{{ route('owner.tenants.index', ['payment' => $k]) }}" @class(['pill-tab', 'is-active' => $view === 'active' && $payment === $k])>{{ $label }}</a>
            @endforeach
            <a href="{{ route('owner.tenants.index', ['view' => 'past']) }}" @class(['pill-tab', 'is-active' => $view === 'past'])>Past tenants <span class="opacity-60">{{ $counts['past'] }}</span></a>
        </div>
        <form method="GET" class="search-box lg:w-80">
            @if ($view === 'past')<input type="hidden" name="view" value="past">@endif
            @if ($payment !== 'all')<input type="hidden" name="payment" value="{{ $payment }}">@endif
            <x-icon name="search" :size="17" />
            <input name="q" value="{{ $search }}" placeholder="Search name, email, tenant ID or room" aria-label="Search tenants">
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($tenancies as $t)
            @php $balance = $t->balance(); @endphp
            <a href="{{ route('owner.tenants.show', $t) }}" class="panel block p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div class="grid h-11 w-11 place-items-center rounded-full bg-[#e2ede7] text-sm font-bold text-[#245e4c]">{{ $t->user->initials() }}</div>
                    <div class="min-w-0">
                        <h2 class="truncate font-bold text-forest">{{ $t->user->name }}</h2>
                        <p class="text-xs text-[#8a938d]">{{ $t->room->display_name }} · {{ $t->user->tenant_code }}</p>
                    </div>
                    @if ($t->isActive())
                        <x-status :style="$t->paymentStyle()" class="ml-auto">{{ $t->paymentStatus() }}</x-status>
                    @else
                        <x-status style="status-gray" class="ml-auto">Moved out</x-status>
                    @endif
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3 border-t pt-4 text-xs">
                    <div><span class="text-[#828c86]">Current balance</span><p class="mt-1 text-sm font-bold text-forest">{{ peso(max(0, $balance)) }}</p></div>
                    <div class="text-right">
                        <span class="text-[#828c86]">{{ $t->isActive() ? 'Next due' : 'Moved out' }}</span>
                        <p class="mt-1 text-sm font-bold text-forest">{{ $t->isActive() ? $t->nextDueDate()?->format('M j, Y') : $t->end_date?->format('M j, Y') }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="panel p-8 text-center text-sm text-[#78827c] sm:col-span-2 xl:col-span-3">No tenants match.</div>
        @endforelse
    </div>
</x-layouts.portal>
