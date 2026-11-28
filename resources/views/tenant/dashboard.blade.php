@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
@endphp
<x-layouts.portal title="Dashboard">
    <x-page-heading :eyebrow="now()->format('l, F j')" :title="$greeting.', '.$user->firstName()" copy="Here's what is happening with your stay." />

    @if (! $tenancy)
        <div class="panel p-8 text-center text-[#6b756f]">
            <p class="font-bold text-forest">No room assigned yet</p>
            <p class="mt-2 text-sm">Your account is not linked to a room. Please contact the owner at {{ config('tatad.phone') }}.</p>
        </div>
    @else
        @php
            $balance = $tenancy->balance();
            $due = $tenancy->nextDueDate();
            $days = $tenancy->daysUntilDue();
        @endphp
        <div class="grid gap-5 md:grid-cols-3">
            <x-stat-card icon="bed" label="Current room" :value="$tenancy->room->display_name" :detail="$tenancy->room->type_label.' · '.$tenancy->room->floor_label" />
            <x-stat-card icon="wallet" label="Current balance" :value="peso(max(0, $balance))" :detail="$balance > 0 ? 'Payment status: '.$tenancy->paymentStatus() : 'You are fully paid. Thank you!'" accent />
            <x-stat-card icon="calendar" label="Next due date" :value="$due ? $due->format('F j, Y') : '—'"
                :detail="$days === null ? '' : ($days < 0 ? abs($days).' '.Str::plural('day', abs($days)).' overdue' : ($days === 0 ? 'Due today' : $days.' '.Str::plural('day', $days).' remaining'))" />
        </div>

        @unless ($tenancy->isActive())
            <div class="mt-6 rounded-2xl border border-[#e0e4df] bg-white p-4 text-sm text-[#637069]">Your stay ended on <strong>{{ $tenancy->end_date?->format('F j, Y') }}</strong>. You can still view your records.</div>
        @endunless

        <div class="mt-7 grid gap-7 xl:grid-cols-[1.2fr_.8fr]">
            <div class="panel">
                <div class="panel-head">
                    <div><p class="panel-title">Rental overview</p><p class="panel-copy">Your current rental details</p></div>
                    <a href="{{ route('tenant.rental') }}" class="link">View details</a>
                </div>
                <div class="grid gap-5 p-6 sm:grid-cols-2">
                    @foreach ([
                        ['Monthly rent', peso($tenancy->monthly_rent)],
                        ['Payment status', $tenancy->paymentStatus()],
                        ['Move-in date', $tenancy->start_date->format('F j, Y')],
                        ['Rent due every', $tenancy->due_day.ordinal_suffix($tenancy->due_day).' of the month'],
                    ] as [$k, $v])
                        <div class="kv"><p class="k">{{ $k }}</p><p class="v">{{ $v }}</p></div>
                    @endforeach
                </div>
                <div class="mx-6 mb-6 rounded-xl border border-[#eadfc8] bg-[#fffbf0] p-4 text-sm leading-6 text-[#766242]"><strong>Payment reminder:</strong> Payments are made in person directly to the owner. Always ask for your official receipt.</div>
            </div>

            <div class="panel">
                <div class="panel-head"><div><p class="panel-title">Recent announcements</p><p class="panel-copy">Latest updates from the owner</p></div></div>
                <div class="divide-y divide-[#e8ebe7] px-6">
                    @forelse ($announcements as $a)
                        <div class="py-4">
                            <div class="flex justify-between gap-3">
                                <p class="flex items-center gap-2 text-sm font-bold text-forest">@if($a->is_pinned)<x-icon name="pin" :size="14" class="text-accent" />@endif{{ $a->title }}</p>
                                <p class="shrink-0 text-[11px] text-[#929993]">{{ $a->created_at->format('M j') }}</p>
                            </div>
                            <p class="mt-1 line-clamp-1 text-xs text-[#77827b]">{{ $a->body }}</p>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-[#77827b]">No announcements yet.</p>
                    @endforelse
                </div>
                <a href="{{ route('tenant.announcements') }}" class="link mx-6 mb-5 inline-block">View all announcements</a>
            </div>
        </div>
    @endif

    <div class="mt-7">
        <h2 class="mb-4 font-bold text-forest">Quick actions</h2>
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ([
                [route('tenant.concerns.index'), 'message', 'Message owner', $openConcerns ? $openConcerns.' open '.Str::plural('concern', $openConcerns) : 'Send an inquiry or concern'],
                [route('tenant.rental'), 'receipt', 'Payment history', 'See your receipts and balance'],
                [route('tenant.rules'), 'shield', 'House rules', 'Review boarding house rules'],
            ] as [$href, $icon, $heading, $copy])
                <a href="{{ $href }}" class="flex items-center gap-4 rounded-2xl border border-[#e0e4df] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="icon-tile"><x-icon :name="$icon" /></div>
                    <div><p class="font-bold text-forest">{{ $heading }}</p><p class="mt-1 text-xs text-[#818a84]">{{ $copy }}</p></div>
                    <x-icon name="chevron" class="ml-auto text-[#adb4af]" :size="17" />
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.portal>
