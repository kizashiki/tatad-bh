@php $room = $application->room; @endphp
<x-layouts.portal title="Application review">
    <x-back-link :href="route('owner.applications.index')" label="Return to applications" />
    <x-page-heading eyebrow="Reservations / Applications" title="Application review" copy="Review the applicant and their selected room before making a decision." />

    <div class="grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
        <div class="space-y-6">
            <div class="panel">
                <div class="panel-head">
                    <div><p class="panel-title">Applicant information</p><p class="panel-copy">Received {{ $application->created_at->format('M j, Y · g:i A') }} · Ref {{ $application->reference }}</p></div>
                    <x-status :style="$application->statusStyle()">{{ $application->statusLabel() }}</x-status>
                </div>
                <dl class="grid gap-5 p-6 sm:grid-cols-2">
                    @foreach ([
                        ['Applicant name', $application->full_name],
                        ['Age', $application->age],
                        ['Contact number', $application->contact_number],
                        ['Email address', $application->email],
                        ['Current status', $application->current_status],
                        ['School / Workplace', $application->school_or_work],
                        ['Home address', $application->home_address],
                        ['Preferred move-in date', $application->move_in_date->format('F j, Y')],
                        ['Emergency contact person', $application->emergency_name],
                        ['Emergency contact number', $application->emergency_contact],
                    ] as [$label, $value])
                        <div><dt class="text-xs font-semibold text-[#8a938d]">{{ $label }}</dt><dd class="mt-1 text-sm font-semibold break-words text-forest">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>

            @if ($application->isPending())
                <div class="panel" x-data="{ mode: 'approve' }">
                    <div class="panel-head">
                        <p class="panel-title">Decision</p>
                        <div class="flex gap-1">
                            <button type="button" @click="mode = 'approve'" class="pill-tab" :class="mode === 'approve' && 'is-active'">Approve</button>
                            <button type="button" @click="mode = 'decline'" class="pill-tab" :class="mode === 'decline' && 'is-active'">Decline</button>
                        </div>
                    </div>

                    <form x-show="mode === 'approve'" method="POST" action="{{ route('owner.applications.approve', $application) }}" class="space-y-5 p-6">
                        @csrf
                        @if ($room->isFull())
                            <div class="rounded-xl border border-[#efc8c0] bg-[#fdf1ee] p-4 text-sm text-[#93402f]">{{ $room->display_name }} is full ({{ $room->occupants() }} of {{ $room->capacity }}). You can't approve this until a slot frees up.</div>
                        @endif
                        <p class="text-sm leading-6 text-[#637069]">
                            Approving will {{ $existingUser ? 'link this stay to the existing account for '.$existingUser->email : 'create a tenant account' }}, assign <strong>{{ $room->display_name }}</strong> at <strong>{{ peso($room->monthly_rent) }}/month</strong>, and start billing from the start date below.
                        </p>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="start_date" label="Start date (move-in)" type="date" :value="$application->move_in_date->toDateString()" />
                            <x-field name="due_day" label="Rent due every (day of month)" type="number" min="1" max="31" :value="min(30, $application->move_in_date->day)" hint="Months with fewer days use the last day." />
                        </div>
                        <x-field name="owner_note" label="Message to applicant" type="textarea" rows="3" :required="false" placeholder="e.g. Welcome! Please bring a valid ID on move-in day." hint="Shown on the applicant's status tracker." />
                        <button type="submit" class="btn btn-success" @disabled($room->isFull())>Approve application</button>
                    </form>

                    <form x-show="mode === 'decline'" x-cloak method="POST" action="{{ route('owner.applications.decline', $application) }}" class="space-y-5 p-6" data-confirm="Decline this application?">
                        @csrf
                        <label class="block" for="decline_note">
                            <span class="label">Reason / message to applicant<span class="font-medium text-[#9aa29d]"> (optional)</span></span>
                            <textarea id="decline_note" name="owner_note" rows="3" class="input mt-2" placeholder="e.g. Sorry, the room has been reserved. Room 205 is still available."></textarea>
                            <p class="hint">Shown on the applicant's status tracker.</p>
                        </label>
                        <button type="submit" class="btn btn-danger">Decline application</button>
                    </form>
                </div>
            @else
                <div class="panel p-6 text-sm text-[#637069]">
                    <p>This application was <strong>{{ $application->status }}</strong> on {{ $application->decided_at?->format('F j, Y · g:i A') }}.</p>
                    @if ($application->owner_note)<p class="mt-2">Note: {{ $application->owner_note }}</p>@endif
                    @if ($application->tenancy)
                        <a href="{{ route('owner.tenants.show', $application->tenancy) }}" class="btn btn-secondary btn-sm mt-4">Open tenant record <x-icon name="arrow" :size="15" /></a>
                    @endif
                </div>
            @endif
        </div>

        <div class="panel h-fit">
            <div class="panel-head"><p class="panel-title">Selected room</p><x-status :style="$room->availabilityStyle()">{{ $room->availabilityLabel() }}</x-status></div>
            <img src="{{ $room->photoUrl() }}" alt="{{ $room->display_name }} interior" class="h-44 w-full object-cover">
            <dl class="grid gap-4 p-6 text-sm">
                @foreach ([
                    ['Room', $room->display_name],
                    ['Floor', $room->floor_label],
                    ['Room type', $room->type_label],
                    ['Monthly rent', peso($room->monthly_rent)],
                    ['Occupancy', $room->occupants().' of '.$room->capacity],
                    ['Application date', $application->created_at->format('M j, Y')],
                ] as [$label, $value])
                    <div class="flex justify-between gap-4"><dt class="text-[#78827c]">{{ $label }}</dt><dd class="font-semibold text-forest">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>
    </div>
</x-layouts.portal>
