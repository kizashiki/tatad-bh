<x-layouts.portal title="Applications">
    <x-page-heading eyebrow="Reservations" title="Applications" copy="Review and manage room applications from potential tenants." />

    <div class="panel">
        <div class="flex flex-col justify-between gap-3 border-b p-4 lg:flex-row lg:items-center">
            <div class="flex flex-wrap gap-1">
                @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'declined' => 'Declined', 'all' => 'All'] as $k => $label)
                    @php $n = $k === 'all' ? $counts->sum() : ($counts[$k] ?? 0); @endphp
                    <a href="{{ route('owner.applications.index', ['status' => $k, 'q' => $search ?: null]) }}" @class(['pill-tab', 'is-active' => $status === $k])>{{ $label }} <span class="opacity-60">{{ $n }}</span></a>
                @endforeach
            </div>
            <form method="GET" class="search-box lg:w-80">
                <input type="hidden" name="status" value="{{ $status }}">
                <x-icon name="search" :size="17" />
                <input name="q" value="{{ $search }}" placeholder="Search name, reference, email or room" aria-label="Search applicants">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Applicant</th><th>Reference</th><th>Contact</th><th>Selected room</th><th>Move-in</th><th>Applied</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($applications as $a)
                        <tr>
                            <td class="font-bold text-forest">{{ $a->full_name }}<p class="text-xs font-normal text-[#8a938d]">{{ $a->current_status }} · {{ $a->age }} yrs</p></td>
                            <td class="font-mono text-xs">{{ $a->reference }}</td>
                            <td>{{ $a->contact_number }}<p class="text-xs text-[#8a938d]">{{ $a->email }}</p></td>
                            <td>{{ $a->room->display_name }}</td>
                            <td>{{ $a->move_in_date->format('M j, Y') }}</td>
                            <td>{{ $a->created_at->format('M j') }}</td>
                            <td><x-status :style="$a->statusStyle()">{{ $a->statusLabel() }}</x-status></td>
                            <td class="text-right"><a href="{{ route('owner.applications.show', $a) }}" class="link">Review</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-sm text-[#78827c]">No applications match.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($applications->hasPages())<div class="border-t p-4">{{ $applications->links() }}</div>@endif
    </div>
</x-layouts.portal>
