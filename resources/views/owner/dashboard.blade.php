<x-layouts.portal title="Owner dashboard">
    <x-page-heading :eyebrow="now()->format('F j, Y')" title="Dashboard overview" copy="Welcome back. Here's today's boarding house summary.">
        <x-slot:action>
            <a href="{{ route('owner.tenants.create') }}" class="btn btn-secondary"><x-icon name="plus" :size="17" /> Add tenant</a>
            <a href="{{ route('owner.rooms.index') }}" class="btn btn-primary"><x-icon name="bed" :size="17" /> Manage rooms</a>
        </x-slot:action>
    </x-page-heading>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card icon="bed" label="Total rooms" :value="$totalRooms" :detail="$availableRooms.' '.Str::plural('room', $availableRooms).' open for booking'" :href="route('owner.rooms.index')" />
        <x-stat-card icon="users" label="Active tenants" :value="$activeTenants" :detail="$occupancyRate.'% occupancy rate'" :href="route('owner.tenants.index')" />
        <x-stat-card icon="file" label="Pending applications" :value="$pendingCount" :detail="$pendingCount ? 'Requires your review' : 'All caught up'" :accent="$pendingCount > 0" :href="route('owner.applications.index')" />
        <x-stat-card icon="wallet" label="Outstanding balance" :value="peso($outstanding)" :detail="$owingCount.' '.Str::plural('tenant', $owingCount).' with balance'.($overdueCount ? ' · '.$overdueCount.' overdue' : '')" :href="route('owner.tenants.index', ['payment' => 'overdue'])" />
    </div>

    @if ($openConcerns)
        <a href="{{ route('owner.concerns.index') }}" class="mt-5 flex items-center gap-3 rounded-2xl border border-[#eadfc8] bg-[#fffbf0] p-4 text-sm text-[#766242] transition hover:shadow-sm">
            <x-icon name="message" class="text-[#b27b2e]" />
            <span class="flex-1"><strong>{{ $openConcerns }} open tenant {{ Str::plural('concern', $openConcerns) }}</strong> waiting for a response.</span>
            <x-icon name="chevron" :size="17" />
        </a>
    @endif

    <div class="mt-7 grid gap-7 xl:grid-cols-[1.1fr_.9fr]">
        <div class="panel">
            <div class="panel-head">
                <div><p class="panel-title">Recent applications</p><p class="panel-copy">New room reservation requests</p></div>
                <a href="{{ route('owner.applications.index', ['status' => 'all']) }}" class="link">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Applicant</th><th>Room</th><th>Date</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($recentApplications as $a)
                            <tr>
                                <td class="font-semibold text-forest">{{ $a->full_name }}</td>
                                <td>{{ $a->room->number }}</td>
                                <td>{{ $a->created_at->format('M j') }}</td>
                                <td><x-status :style="$a->statusStyle()">{{ $a->statusLabel() }}</x-status></td>
                                <td class="text-right"><a href="{{ route('owner.applications.show', $a) }}" class="link">Review</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-sm text-[#78827c]">No applications yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel" x-data="{ expanded: null }">
            <div class="panel-head"><div><p class="panel-title">Upcoming due dates</p><p class="panel-copy">Click a row to view tenant details</p></div></div>
            <div class="divide-y">
                @forelse ($upcoming as $t)
                    @php $status = $t->paymentStatus(); @endphp
                    <div>
                        <button type="button" @click="expanded = expanded === {{ $t->id }} ? null : {{ $t->id }}" :class="expanded === {{ $t->id }} && 'bg-[#f3f8f5]'" class="flex w-full items-center gap-3 px-6 py-4 text-left transition hover:bg-[#f8faf8]">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#e4eee8] text-xs font-bold text-[#245d4b]">{{ $t->user->initials() }}</div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-forest">{{ $t->user->name }}</p>
                                <p class="text-xs text-[#8a928d]">{{ $t->room->display_name }} · Due {{ $t->nextDueDate()?->format('M j') }}</p>
                            </div>
                            <x-status :style="$t->paymentStyle()">{{ $status }}</x-status>
                            <p class="w-20 shrink-0 text-right text-sm font-bold text-forest">{{ peso(max(0, $t->balance())) }}</p>
                            <span class="shrink-0 text-[#527064] transition-transform" :class="expanded === {{ $t->id }} && 'rotate-90'"><x-icon name="chevron" :size="16" /></span>
                        </button>
                        <div x-show="expanded === {{ $t->id }}" x-collapse x-cloak>
                            <div class="border-t border-[#edf1ec] bg-[#f7faf8] px-6 py-5">
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ([
                                        ['Room', $t->room->display_name.' · '.$t->room->floor_label],
                                        ['Room type', $t->room->type_label],
                                        ['Monthly rent', peso($t->monthly_rent)],
                                        ['Rent started', $t->start_date->format('M j, Y')],
                                        ['Next due date', $t->nextDueDate()?->format('M j, Y')],
                                        ['Current balance', peso(max(0, $t->balance()))],
                                    ] as [$k, $v])
                                        <div class="rounded-xl bg-white px-4 py-3 shadow-sm">
                                            <p class="text-[10px] font-bold uppercase tracking-[.12em] text-[#8a938d]">{{ $k }}</p>
                                            <p class="mt-1 text-sm font-bold text-forest">{{ $v }}</p>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 flex flex-wrap gap-3">
                                    <a href="{{ route('owner.tenants.show', $t) }}#record-payment" class="btn btn-primary btn-sm"><x-icon name="receipt" :size="16" /> Record payment</a>
                                    <a href="{{ route('owner.tenants.show', $t) }}" class="btn btn-secondary btn-sm">Open tenant</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-[#78827c]">No active tenants yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.portal>
