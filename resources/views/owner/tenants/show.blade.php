@php
    $user = $tenancy->user;
    $balance = $tenancy->balance();
@endphp
<x-layouts.portal :title="$user->name">
    <x-back-link :href="route('owner.tenants.index', $tenancy->isActive() ? [] : ['view' => 'past'])" label="Back to tenants" />

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex items-center gap-4">
            <div class="grid h-14 w-14 place-items-center rounded-full bg-[#e2ede7] text-lg font-bold text-[#245e4c]">{{ $user->initials() }}</div>
            <div>
                <p class="text-xs font-bold uppercase tracking-[.15em] text-[#e06a38]">Tenant · {{ $user->tenant_code }}</p>
                <h1 class="mt-1 font-serif text-3xl font-semibold text-forest">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-[#78827c]">{{ $user->email }}{{ $user->phone ? ' · '.$user->phone : '' }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($tenancy->isActive())
                <x-status :style="$tenancy->paymentStyle()" class="!text-xs">{{ $tenancy->paymentStatus() }}</x-status>
            @else
                <x-status style="status-gray" class="!text-xs">Moved out {{ $tenancy->end_date?->format('M j, Y') }}</x-status>
            @endif
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card icon="bed" label="Room" :value="$tenancy->room->display_name" :detail="$tenancy->room->type_label.' · '.$tenancy->room->floor_label" />
        <x-stat-card icon="wallet" label="Current balance" :value="peso(max(0, $balance))" :detail="$balance < 0 ? 'Advance of '.peso(abs($balance)) : 'Rent '.peso($tenancy->monthly_rent).' / month'" :accent="$balance > 0" />
        <x-stat-card icon="calendar" label="Next due date" :value="$tenancy->nextDueDate()?->format('M j, Y') ?? '—'" :detail="'Due every '.$tenancy->due_day.ordinal_suffix($tenancy->due_day)" />
        <x-stat-card icon="receipt" label="Total paid" :value="peso($tenancy->totalPaid())" :detail="$tenancy->monthsBilled().' '.Str::plural('month', $tenancy->monthsBilled()).' billed since '.$tenancy->start_date->format('M Y')" />
    </div>

    <div class="mt-7 grid gap-7 xl:grid-cols-[1.25fr_.75fr]">
        <div class="space-y-7">
            @if ($tenancy->isActive())
                <div id="record-payment" class="panel scroll-mt-24">
                    <div class="panel-head"><div><p class="panel-title">Record walk-in payment</p><p class="panel-copy">Adds to the tenant's payment history right away</p></div></div>
                    <form method="POST" action="{{ route('owner.tenants.payments.store', $tenancy) }}" class="grid gap-5 p-6 sm:grid-cols-2">
                        @csrf
                        <x-field name="amount" label="Amount (₱)" type="number" min="1" step="0.01" :value="$balance > 0 ? $balance : (float) $tenancy->monthly_rent" />
                        <x-field name="paid_on" label="Date paid" type="date" :value="now()->toDateString()" :max="now()->toDateString()" />
                        <x-field name="method" label="Method" type="select" :options="['Walk-in cash', 'GCash', 'Bank transfer', 'Other']" value="Walk-in cash" />
                        <x-field name="receipt_no" label="Receipt no." :required="false" :placeholder="$nextReceipt" hint="Leave blank to auto-number." />
                        <x-field name="notes" label="Notes" :required="false" placeholder="e.g. December rent" class="sm:col-span-2" />
                        <div class="sm:col-span-2"><button type="submit" class="btn btn-primary"><x-icon name="receipt" :size="17" /> Record payment</button></div>
                    </form>
                </div>
            @endif

            <div class="panel">
                <div class="panel-head"><div><p class="panel-title">Payment history</p><p class="panel-copy">{{ $payments->count() }} {{ Str::plural('payment', $payments->count()) }}</p></div></div>
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Receipt</th><th>Method</th><th>Notes</th><th class="text-right">Amount</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($payments as $p)
                                <tr>
                                    <td class="font-semibold text-forest">{{ $p->paid_on->format('M j, Y') }}</td>
                                    <td class="font-mono text-xs">{{ $p->receipt_no }}</td>
                                    <td>{{ $p->method }}</td>
                                    <td class="max-w-[200px] truncate text-xs text-[#7b857f]">{{ $p->notes ?: '—' }}</td>
                                    <td class="text-right font-bold text-forest">{{ peso($p->amount) }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('owner.payments.destroy', $p) }}" data-confirm="Remove payment {{ $p->receipt_no }} of {{ peso($p->amount) }}? The balance will go up.">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[#a84638] hover:opacity-70" title="Remove payment"><x-icon name="trash" :size="15" /></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-sm text-[#78827c]">No payments recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-7">
            @if ($tenancy->isActive())
                <div class="panel" x-data="{ open: {{ $errors->hasAny(['name', 'email', 'room_id', 'monthly_rent', 'due_day']) ? 'true' : 'false' }} }">
                    <button type="button" @click="open = !open" class="panel-head w-full text-left">
                        <div><p class="panel-title">Tenant details</p><p class="panel-copy">Edit contact, room, rent or due day</p></div>
                        <x-icon name="chevron" :size="17" class="text-[#527064] transition-transform" ::class="open && 'rotate-90'" />
                    </button>
                    <form x-show="open" x-collapse x-cloak method="POST" action="{{ route('owner.tenants.update', $tenancy) }}" class="space-y-5 p-6">
                        @csrf @method('PUT')
                        <x-field name="name" label="Full name" :value="$user->name" />
                        <x-field name="email" label="Email" type="email" :value="$user->email" />
                        <x-field name="phone" label="Contact number" :value="$user->phone" :required="false" />
                        <x-field name="room_id" label="Room" type="select" :value="$tenancy->room_id" :options="$rooms->mapWithKeys(fn ($r) => [$r->id => $r->display_name.' · '.$r->type_label.($r->id === $tenancy->room_id ? ' (current)' : ' · '.$r->slotsLeft().' left')])->all()" />
                        <div class="grid grid-cols-2 gap-4">
                            <x-field name="monthly_rent" label="Monthly rent (₱)" type="number" min="0" step="50" :value="(float) $tenancy->monthly_rent" />
                            <x-field name="due_day" label="Due day" type="number" min="1" max="31" :value="$tenancy->due_day" />
                        </div>
                        <p class="hint">Changing the rent recalculates the whole balance from the start date. For a mid-stay rent change, end this stay and add a new one.</p>
                        <button type="submit" class="btn btn-primary btn-sm">Save details</button>
                    </form>
                </div>
            @endif

            <div class="panel">
                <div class="panel-head"><p class="panel-title">Stay information</p></div>
                <dl class="grid gap-4 p-6 text-sm">
                    @foreach ([
                        ['Tenant ID', $user->tenant_code],
                        ['Move-in date', $tenancy->start_date->format('F j, Y')],
                        ['Move-out date', $tenancy->end_date?->format('F j, Y') ?? 'Ongoing'],
                        ['Total billed', peso($tenancy->totalBilled())],
                        ['Source', $tenancy->application ? 'Online application '.$tenancy->application->reference : 'Added by owner'],
                    ] as [$k, $v])
                        <div class="flex justify-between gap-4"><dt class="text-[#78827c]">{{ $k }}</dt><dd class="text-right font-semibold text-forest">{{ $v }}</dd></div>
                    @endforeach
                </dl>
                @if ($tenancy->application)
                    <div class="border-t px-6 py-4 text-xs text-[#78827c]">
                        Emergency contact: <strong class="text-forest">{{ $tenancy->application->emergency_name }}</strong> · {{ $tenancy->application->emergency_contact }}
                    </div>
                @endif
            </div>

            <div class="panel space-y-4 p-6">
                <p class="panel-title">Account actions</p>
                <form method="POST" action="{{ route('owner.tenants.reset-password', $tenancy) }}" data-confirm="Create a new temporary password for {{ $user->name }}? Their current password will stop working.">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm w-full"><x-icon name="key" :size="16" /> Reset password</button>
                </form>
                @if ($tenancy->isActive())
                    <form method="POST" action="{{ route('owner.tenants.end', $tenancy) }}" class="space-y-3 border-t pt-4" data-confirm="Mark {{ $user->name }} as moved out? Their room slot will be freed.">
                        @csrf
                        <x-field name="end_date" label="Move-out date" type="date" :value="now()->toDateString()" />
                        <button type="submit" class="btn btn-danger btn-sm w-full">End stay / move out</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-layouts.portal>
