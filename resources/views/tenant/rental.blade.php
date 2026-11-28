<x-layouts.portal title="Rental information">
    <x-page-heading eyebrow="My account" title="Rental information" copy="A summary of your stay, balance, and payments." />

    @if (! $tenancy)
        <div class="panel p-8 text-center text-sm text-[#6b756f]">No rental record found. Please contact the owner.</div>
    @else
        @php $balance = $tenancy->balance(); @endphp
        <div class="grid max-w-6xl gap-7 lg:grid-cols-[1fr_.75fr]">
            <div class="panel">
                <div class="bg-forest p-6 text-white">
                    <p class="text-xs uppercase tracking-widest text-white/50">{{ $tenancy->isActive() ? 'Current accommodation' : 'Past accommodation' }}</p>
                    <p class="mt-2 font-serif text-3xl">{{ $tenancy->room->display_name }}</p>
                    <p class="mt-1 text-sm text-white/60">{{ $tenancy->room->type_label }} · {{ $tenancy->room->floor_label }}</p>
                </div>
                <div class="grid gap-px bg-[#e6e9e5] sm:grid-cols-2">
                    @foreach ([
                        ['Monthly rent', peso($tenancy->monthly_rent)],
                        ['Current balance', peso(max(0, $balance)).($balance < 0 ? ' (advance '.peso(abs($balance)).')' : '')],
                        ['Next due date', $tenancy->nextDueDate()?->format('F j, Y') ?? '—'],
                        ['Payment status', $tenancy->paymentStatus()],
                        ['Move-in date', $tenancy->start_date->format('F j, Y')],
                        [$tenancy->isActive() ? 'Lease arrangement' : 'Move-out date', $tenancy->isActive() ? 'Month-to-month' : $tenancy->end_date?->format('F j, Y')],
                        ['Total billed', peso($tenancy->totalBilled()).' ('.$tenancy->monthsBilled().' '.Str::plural('month', $tenancy->monthsBilled()).')'],
                        ['Total paid', peso($tenancy->totalPaid())],
                    ] as [$k, $v])
                        <div class="bg-white p-6"><p class="text-xs text-[#838d87]">{{ $k }}</p><p class="mt-2 font-bold text-forest">{{ $v }}</p></div>
                    @endforeach
                </div>
            </div>
            <div class="space-y-5">
                <div class="rounded-2xl bg-[#fffbf0] p-6">
                    <x-icon name="wallet" class="text-[#b27b2e]" />
                    <h3 class="mt-4 font-bold text-[#594c37]">Walk-in payment</h3>
                    <p class="mt-2 text-sm leading-6 text-[#786c58]">Please settle your rent directly with the owner at the boarding house. Ask for an official receipt after payment. Your payment will appear below once recorded.</p>
                </div>
                <div class="panel p-6">
                    <h3 class="font-bold text-forest">Need help?</h3>
                    <p class="mt-2 text-sm leading-6 text-[#77827b]">If you have questions about your balance or due date, send the owner a message.</p>
                    <a href="{{ route('tenant.concerns.index') }}" class="btn btn-secondary btn-sm mt-4"><x-icon name="message" :size="16" /> Message owner</a>
                </div>
            </div>
        </div>

        <div class="panel mt-7 max-w-6xl">
            <div class="panel-head"><div><p class="panel-title">Payment history</p><p class="panel-copy">Payments recorded by the owner</p></div></div>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Date paid</th><th>Receipt no.</th><th>Method</th><th>Notes</th><th class="text-right">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($payments as $p)
                            <tr>
                                <td class="font-semibold text-forest">{{ $p->paid_on->format('M j, Y') }}</td>
                                <td class="font-mono text-xs">{{ $p->receipt_no }}</td>
                                <td>{{ $p->method }}</td>
                                <td class="max-w-xs truncate text-xs text-[#7b857f]">{{ $p->notes ?: '—' }}</td>
                                <td class="text-right font-bold text-forest">{{ peso($p->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-sm text-[#78827c]">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-layouts.portal>
