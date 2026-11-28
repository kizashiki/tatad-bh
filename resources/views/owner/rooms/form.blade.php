@php $editing = $room->exists; @endphp
<x-layouts.portal :title="$editing ? 'Edit '.$room->display_name : 'Add room'">
    <x-back-link :href="route('owner.rooms.index')" label="Back to rooms" />
    <x-page-heading eyebrow="Property management" :title="$editing ? 'Edit '.$room->display_name : 'Add new room'" :copy="$editing ? 'Update room details, rate, photo and availability.' : 'New rooms appear on the public website right away.'" />

    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('owner.rooms.update', $room) : route('owner.rooms.store') }}"
          x-data="{
              status: @js(old('status', $room->status)),
              preview: null,
              floor: @js((int) old('floor', $room->floor)),
              slot: @js(old('plan_slot', $room->plan_slot) ?? ''),
              slots: @js(\App\Support\FloorPlan::allSlotOptions()),
              taken: @js($takenSlots),
          }"
          class="grid max-w-6xl gap-7 lg:grid-cols-[1fr_340px]">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="panel space-y-6 p-6 sm:p-8">
            <div class="grid gap-5 sm:grid-cols-3">
                <x-field name="number" label="Room number" :value="$room->number" placeholder="e.g. 1 or 27" hint="Shown as “Room 1”." />
                <label class="block">
                    <span class="label">Floor</span>
                    <select name="floor" x-model.number="floor" @change="slot = ''" class="input mt-2" required>
                        @foreach (range(1, 6) as $f)<option value="{{ $f }}">{{ \App\Models\Room::floorLabel($f) }}</option>@endforeach
                    </select>
                    @error('floor')<p class="error-text">{{ $message }}</p>@enderror
                </label>
                <x-field name="type" label="Room type" type="select" :value="$room->type" :options="\App\Models\Room::TYPES" />
            </div>
            <label class="block">
                <span class="label">Position on floor plan</span>
                <select name="plan_slot" x-model="slot" class="input mt-2" :disabled="!slots[floor]">
                    <option value="">Not shown on the floor plan</option>
                    <template x-for="(label, key) in (slots[floor] || {})" :key="key">
                        <option :value="key" :selected="slot === key" :disabled="taken[floor] && taken[floor][key]"
                                x-text="label + (taken[floor] && taken[floor][key] ? ' — used by Room ' + taken[floor][key] : '')"></option>
                    </template>
                </select>
                @error('plan_slot')<p class="error-text">{{ $message }}</p>@enderror
                <p class="hint" x-show="slots[floor]">Each spot is named after the room number in the floor plan sketch. <a href="{{ route('rooms.index') }}" target="_blank" class="underline">See the plan</a></p>
                <p class="hint" x-show="!slots[floor]" x-cloak>This floor has no floor plan yet, so the room only appears in the room list.</p>
            </label>
            <div class="grid gap-5 sm:grid-cols-3">
                <x-field name="capacity" label="Capacity (persons)" type="number" min="1" max="12" :value="$room->capacity" :hint="$editing ? 'Currently '.$room->occupants().' occupant(s).' : 'Single rooms are usually 1.'" />
                <x-field name="monthly_rent" label="Monthly rent (₱)" type="number" min="0" step="50" :value="$room->monthly_rent ? (float) $room->monthly_rent : null" placeholder="3500" :hint="$editing ? 'Changing this affects new tenants only.' : null" />
                <x-field name="location_note" label="Location note" :value="$room->location_note" placeholder="e.g. Garden side" :required="false" />
            </div>
            <x-field name="description" label="Description" type="textarea" :value="$room->description" :required="false" placeholder="A bright, well-ventilated room..." rows="4" />
            <x-field name="amenities" label="Amenities" :value="implode(', ', $room->amenities ?? [])" :required="false" placeholder="Single bed, Study table, Wi-Fi" hint="Separate with commas." />

            <div class="grid gap-5 border-t pt-6 sm:grid-cols-[200px_1fr]">
                <label class="block">
                    <span class="label">Availability</span>
                    <select name="status" x-model="status" class="input mt-2">
                        @foreach (\App\Models\Room::STATUSES as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
                    </select>
                </label>
                <div x-show="status !== 'available'" x-cloak>
                    <label class="block">
                        <span class="label" x-text="status === 'unavailable' ? 'What is being renovated? (required)' : 'Note (optional)'"></span>
                        <input name="status_note" value="{{ old('status_note', $room->status_note) }}" class="input mt-2" placeholder="e.g. Repainting and new ceiling fan" :required="status === 'unavailable'">
                    </label>
                    @error('status_note')<p class="error-text">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t pt-6">
                <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Add room' }}</button>
                <a href="{{ route('owner.rooms.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </div>

        <div class="space-y-5">
            <div class="panel">
                <div class="panel-head"><p class="panel-title">Room photo</p></div>
                <img :src="preview || @js($room->photoUrl())" src="{{ $room->photoUrl() }}" alt="" class="h-48 w-full object-cover">
                <div class="space-y-3 p-5">
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-[#55645c] file:mr-3 file:rounded-lg file:border-0 file:bg-[#e8f1ec] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-[#286550]"
                           @change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null">
                    <p class="hint">JPG, PNG or WebP, up to 4 MB. If empty, a drawing that matches the room type is shown (1 bed, 2 beds, or bunk beds).</p>
                    @error('photo')<p class="error-text">{{ $message }}</p>@enderror
                    @if ($editing && $room->photo_path)
                        <label class="flex items-center gap-2 text-xs font-semibold text-[#55645c]"><input type="checkbox" name="remove_photo" value="1" class="h-4 w-4 accent-accent"> Remove uploaded photo</label>
                    @endif
                </div>
            </div>
            @if ($editing)
                <div class="panel p-5">
                    <p class="panel-title">Danger zone</p>
                    <p class="mt-2 text-xs leading-5 text-[#78827c]">Rooms with tenant history can't be deleted. Mark them Under renovation instead.</p>
                </div>
            @endif
        </div>
    </form>

    @if ($editing)
        <form method="POST" action="{{ route('owner.rooms.destroy', $room) }}" data-confirm="Delete {{ $room->display_name }}? This cannot be undone." class="mt-4 max-w-6xl">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"><x-icon name="trash" :size="15" /> Delete room</button>
        </form>
    @endif
</x-layouts.portal>
