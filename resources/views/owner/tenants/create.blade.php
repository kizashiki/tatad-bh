<x-layouts.portal title="Add tenant">
    <x-back-link :href="route('owner.tenants.index')" label="Back to tenants" />
    <x-page-heading eyebrow="Occupancy" title="Add tenant" copy="For walk-in tenants who didn't apply online. A login account is created for them automatically." />

    <form method="POST" action="{{ route('owner.tenants.store') }}" class="panel max-w-3xl space-y-6 p-6 sm:p-8"
          x-data="{ rents: @js($rooms->mapWithKeys(fn ($r) => [$r->id => (float) $r->monthly_rent])), room: @js(old('room_id')), rent: @js(old('monthly_rent')) }">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="name" label="Full name" placeholder="Juan Dela Cruz" />
            <x-field name="email" label="Email address" type="email" placeholder="tenant@email.com" hint="Used to log in to the tenant portal." />
            <x-field name="phone" label="Contact number" type="tel" placeholder="09XX XXX XXXX" :required="false" />
            <label class="block">
                <span class="label">Room</span>
                <select name="room_id" x-model="room" @change="rent = rents[room] ?? ''" class="input mt-2 @error('room_id') is-invalid @enderror" required>
                    <option value="">Select a room with space</option>
                    @foreach ($rooms as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }} · {{ $r->type_label }} · {{ $r->slotsLeft() }} {{ Str::plural('slot', $r->slotsLeft()) }} left · {{ peso($r->monthly_rent) }}</option>
                    @endforeach
                </select>
                @error('room_id')<p class="error-text">{{ $message }}</p>@enderror
            </label>
        </div>
        <div class="grid gap-5 border-t pt-6 sm:grid-cols-3">
            <label class="block">
                <span class="label">Monthly rent (₱)</span>
                <input type="number" name="monthly_rent" x-model="rent" min="0" step="50" class="input mt-2" placeholder="Room rate">
                <p class="hint">Defaults to the room's rate.</p>
            </label>
            <x-field name="start_date" label="Start date" type="date" :value="now()->toDateString()" />
            <x-field name="due_day" label="Rent due day" type="number" min="1" max="31" :value="min(30, now()->day)" hint="Day of each month." />
        </div>
        <div class="flex gap-3 border-t pt-6">
            <button type="submit" class="btn btn-primary">Add tenant</button>
            <a href="{{ route('owner.tenants.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</x-layouts.portal>
