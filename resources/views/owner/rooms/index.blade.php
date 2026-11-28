<x-layouts.portal title="Rooms">
    <x-page-heading eyebrow="Property management" title="Rooms" copy="Manage room information, rates, and availability.">
        <x-slot:action><a href="{{ route('owner.rooms.create') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> Add new room</a></x-slot:action>
    </x-page-heading>

    <div class="panel">
        <form method="GET" class="flex flex-col justify-between gap-3 border-b p-4 sm:flex-row">
            <div class="search-box sm:w-72"><x-icon name="search" :size="17" /><input name="q" value="{{ $search }}" placeholder="Search rooms" aria-label="Search rooms"></div>
            <select name="status" class="input sm:w-48" onchange="this.form.submit()" aria-label="Filter by status">
                @foreach (['all' => 'All statuses', 'available' => 'Available', 'occupied' => 'Occupied (full)', 'reserved' => 'Reserved', 'under renovation' => 'Under renovation'] as $k => $label)
                    <option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Room</th><th>Floor</th><th>Type</th><th>Monthly rent</th><th>Occupancy</th><th>Status</th><th>Note</th><th></th></tr></thead>
                    @forelse ($rooms as $r)
                        <tbody x-data="{ editing: {{ $errors->any() && old('room_id') == $r->id ? 'true' : 'false' }}, status: @js(old('room_id') == $r->id ? old('status') : $r->status) }" class="border-t border-[#e8ebe7]">
                        <tr>
                            <td class="font-bold text-forest">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $r->photoUrl() }}" alt="" class="h-9 w-12 rounded-lg object-cover">{{ $r->display_name }}
                                </div>
                            </td>
                            <td class="text-[#626d68]">{{ $r->floor_label }}@if ($r->plan_slot)<span class="ml-1.5 rounded bg-[#eef2ef] px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#527064]" title="{{ \App\Support\FloorPlan::label($r->plan_slot) }}">{{ $r->plan_slot }}</span>@endif</td>
                            <td>{{ $r->type_label }}</td>
                            <td>{{ peso($r->monthly_rent) }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-14 overflow-hidden rounded-full bg-[#e8ebe7]"><div class="h-full rounded-full bg-[#3e8b71]" style="width: {{ $r->capacity ? min(100, $r->occupants() / $r->capacity * 100) : 0 }}%"></div></div>
                                    {{ $r->occupants() }} of {{ $r->capacity }}
                                </div>
                            </td>
                            <td><x-status :style="$r->availabilityStyle()">{{ $r->availabilityLabel() }}</x-status></td>
                            <td class="max-w-[180px] truncate text-xs text-[#8a938d]" title="{{ $r->status_note }}">{{ $r->status_note ?: '—' }}</td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button type="button" @click="editing = !editing" class="font-semibold text-[#33705d]" x-text="editing ? 'Cancel' : 'Status'"></button>
                                    <a href="{{ route('owner.rooms.edit', $r) }}" class="font-semibold text-[#33705d]">Edit</a>
                                </div>
                            </td>
                        </tr>
                        <tr x-show="editing" x-cloak class="bg-[#f5f8f6]">
                            <td colspan="8" class="!whitespace-normal px-5 py-5">
                                <form method="POST" action="{{ route('owner.rooms.update', $r) }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="quick" value="1">
                                    <input type="hidden" name="room_id" value="{{ $r->id }}">
                                    <label class="block sm:w-48">
                                        <span class="label mb-2 block">Room status</span>
                                        <select name="status" x-model="status" class="input">
                                            @foreach (\App\Models\Room::STATUSES as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
                                        </select>
                                    </label>
                                    <label class="block flex-1" x-show="status !== 'available'">
                                        <span class="label mb-2 block" x-text="status === 'unavailable' ? 'What is being renovated? (required)' : 'Note (optional)'"></span>
                                        <input name="status_note" class="input" value="{{ old('room_id') == $r->id ? old('status_note') : $r->status_note }}" placeholder="e.g. Repainting and new ceiling fan" :required="status === 'unavailable'">
                                        @if (old('room_id') == $r->id) @error('status_note')<p class="error-text">{{ $message }}</p>@enderror @endif
                                    </label>
                                    <button type="submit" class="btn btn-primary shrink-0">Save changes</button>
                                </form>
                                <p class="mt-3 text-xs text-[#8a938d]">"Occupied" is shown automatically when a room is full. Rooms under renovation or reserved can't receive new applications.</p>
                            </td>
                        </tr>
                        </tbody>
                    @empty
                        <tbody><tr><td colspan="8" class="text-center text-sm text-[#78827c]">No rooms found.</td></tr></tbody>
                    @endforelse
            </table>
        </div>
    </div>
</x-layouts.portal>
