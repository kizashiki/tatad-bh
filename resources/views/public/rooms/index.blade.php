@php
    $roomData = $rooms->mapWithKeys(fn ($r) => [$r->id => [
        'id' => $r->id,
        'number' => $r->number,
        'name' => $r->display_name,
        'floor' => $r->floor,
        'floorLabel' => $r->floor_label,
        'type' => $r->type,
        'typeLabel' => $r->type_label,
        'rent' => peso($r->monthly_rent),
        'status' => $r->availabilityLabel(),
        'style' => $r->availabilityStyle(),
        'bookable' => $r->isBookable(),
        'photo' => $r->photoUrl(),
        'url' => route('rooms.show', $r),
    ]]);
    $floorLabels = $floors->mapWithKeys(fn ($f) => [$f => \App\Models\Room::floorLabel($f)]);
@endphp
<x-layouts.public title="Available rooms">
    @php
        $openCount = $rooms->filter->isBookable()->count();
        $fromRent = $rooms->where('status', '!=', 'unavailable')->min('monthly_rent');
        $typeOptions = ['all' => 'All rooms', 'single' => 'Single rooms', 'shared' => 'Shared rooms'];
    @endphp
    <main class="min-h-[70vh]"
          x-data="roomBrowser(@js($roomData), @js($floorLabels), {{ $floor }}, @js($type), @js($typeOptions))">
        {{-- ============ Header (enters once) ============ --}}
        <section class="bg-[#f6f3eb]" data-enter>
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 pb-12 pt-14 lg:flex-row lg:items-end lg:justify-between lg:px-8">
                <div class="max-w-3xl">
                    <div class="eyebrow" data-e style="--d:0">Find your space</div>
                    <h1 class="mt-4 font-serif text-5xl leading-[1.04] tracking-[-.03em] text-forest sm:text-6xl" data-e style="--d:1">Pick your room <span class="italic text-accent">on the plan.</span></h1>
                    <p class="section-copy mt-4" data-e style="--d:2">Every room in the house, floor by floor. Green means open now. Tap a room to see its rent and details.</p>
                </div>
                @unless ($rooms->isEmpty())
                    <dl class="grid grid-cols-3 gap-3 sm:min-w-[420px]" data-e style="--d:3">
                        <div class="rounded-2xl bg-white p-4 shadow-[0_8px_24px_rgba(24,55,45,.06)]"><dt class="text-[11px] font-semibold text-[#7d8781]">Open now</dt><dd class="mt-1 flex items-center gap-2 text-2xl font-bold text-forest"><span class="live-dot"></span>{{ $openCount }}</dd></div>
                        <div class="rounded-2xl bg-white p-4 shadow-[0_8px_24px_rgba(24,55,45,.06)]"><dt class="text-[11px] font-semibold text-[#7d8781]">Rooms</dt><dd class="mt-1 text-2xl font-bold text-forest">{{ $rooms->count() }}</dd></div>
                        <div class="rounded-2xl bg-white p-4 shadow-[0_8px_24px_rgba(24,55,45,.06)]"><dt class="text-[11px] font-semibold text-[#7d8781]">From / month</dt><dd class="mt-1 text-2xl font-bold text-forest">{{ $fromRent ? peso($fromRent) : '—' }}</dd></div>
                    </dl>
                @endunless
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-12 lg:px-8">
            <x-flash />

            @if ($rooms->isEmpty())
                <div class="rounded-2xl border border-dashed border-[#cdd5cf] bg-[#f8faf8] p-10 text-center text-[#6b756f]">No rooms have been listed yet. Please check back soon.</div>
            @else
            {{-- ============ Controls: floor + type (sliding segmented pills) ============ --}}
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="seg" role="tablist" aria-label="Floor" style="--n: {{ $floors->count() }}; --i: {{ $floors->search($floor) }}" :style="'--n: {{ $floors->count() }}; --i: ' + floorIndex()">
                    <span class="seg-thumb" aria-hidden="true"></span>
                    @foreach ($floors as $f)
                        <button type="button" role="tab" @class(['seg-btn', 'is-on' => $f === $floor]) :aria-selected="floor === {{ $f }}" :class="floor === {{ $f }} && 'is-on'" @click="selectFloor({{ $f }})">
                            <span class="seg-badge">{{ \App\Models\Room::floorBadge($f) }}</span>{{ \App\Models\Room::floorLabel($f) }}
                        </button>
                    @endforeach
                </div>
                <div class="seg seg-light" role="radiogroup" aria-label="Room type" style="--n: 3; --i: {{ array_search($type, array_keys($typeOptions)) }}" :style="'--n: 3; --i: ' + Object.keys(types).indexOf(type)">
                    <span class="seg-thumb" aria-hidden="true"></span>
                    @foreach ($typeOptions as $key => $label)
                        <button type="button" role="radio" @class(['seg-btn', 'is-on' => $key === $type]) :aria-checked="type === '{{ $key }}'" :class="type === '{{ $key }}' && 'is-on'" @click="type = '{{ $key }}'; syncUrl()">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            {{-- ============ Floor plan + preview ============ --}}
            <div class="mb-16 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">
                <div class="min-w-0 rounded-[28px] border border-[#dfe4df] bg-white p-4 shadow-[0_20px_60px_rgba(24,55,45,.07)] sm:p-6">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                        <p class="font-serif text-2xl text-forest" x-text="floors[floor]">{{ \App\Models\Room::floorLabel($floor) }}</p>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] font-semibold text-[#5f6c64]">
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded-sm border-2 border-[#3e8b71] bg-[#dff0e8]"></i> Available</span>
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded-sm border-2 border-[#9ca49f] bg-[#e9ece9]"></i> Full or reserved</span>
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded-sm border-2 border-[#c9634f] bg-[repeating-linear-gradient(45deg,#fbe7e2_0_3px,#eab3a6_3px_5px)]"></i> Under renovation</span>
                        </div>
                    </div>
                    <div class="-mx-1 overflow-x-auto px-1 pb-1">
                        @foreach ($floors as $f)
                            <div x-show="floor === {{ $f }}" @if ($f !== $floor) x-cloak @endif>
                                @if (\App\Support\FloorPlan::hasPlan($f))
                                    @include('partials.floor-plan', [
                                        'floor' => $f,
                                        'roomsBySlot' => $rooms->where('floor', $f)->whereNotNull('plan_slot')->keyBy('plan_slot'),
                                    ])
                                @else
                                    <p class="py-16 text-center text-sm text-[#7c8780]">No floor plan for this floor yet. See the room list below.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:sticky lg:top-24">
                    {{-- Re-created for each room, so it slides in every time a new room is picked. --}}
                    <template x-for="r in (previewRoom ? [previewRoom] : [])" :key="r.id">
                        <div class="preview-in overflow-hidden rounded-[24px] border border-[#dce1dc] bg-white shadow-[0_20px_50px_rgba(25,61,49,.12)]">
                            <a :href="r.url" class="zoom-frame block" tabindex="-1"><img :src="r.photo" alt="" class="h-44 w-full bg-[#f3f5f2] object-cover"></a>
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-[.14em] text-[#8a938d]" x-text="r.floorLabel + ' · ' + r.typeLabel"></p>
                                        <h2 class="mt-1 font-serif text-3xl text-forest" x-text="r.name"></h2>
                                    </div>
                                    <span class="status" :class="r.style" x-text="r.status"></span>
                                </div>
                                <p class="mt-4 flex items-end gap-1.5 border-t border-[#e8ebe7] pt-4"><span class="text-2xl font-bold text-forest" x-text="r.rent"></span><span class="pb-0.5 text-sm text-[#7d8781]">/ month</span></p>
                                <a :href="r.url" class="btn btn-primary mt-5 w-full">View room <x-icon name="arrow" :size="17" /></a>
                            </div>
                        </div>
                    </template>
                    <div x-show="!previewRoom" class="grid min-h-72 place-items-center rounded-[24px] border border-dashed border-[#cdd5cf] bg-[#f8faf8] p-7 text-center">
                        <div>
                            <div class="hint-tap mx-auto grid h-14 w-14 place-items-center rounded-full bg-[#e7efe9] text-[#34705c]"><x-icon name="bed" /></div>
                            <p class="mt-4 font-bold text-forest">Tap a room on the plan</p>
                            <p class="mt-2 text-xs leading-5 text-[#7c8780]">Its rent, type and status show up here.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ Room cards ============ --}}
            <div class="mb-7 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <h2 class="font-serif text-3xl text-forest" x-text="types[type] + ' on ' + floors[floor]">{{ $typeOptions[$type] }} on {{ \App\Models\Room::floorLabel($floor) }}</h2>
                <p class="text-sm text-[#6b756f]"><span class="font-bold text-forest" x-text="visibleRooms.filter(r => r.bookable).length"></span> of <span x-text="visibleRooms.length"></span> open now</p>
            </div>
            <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($rooms as $room)
                    <div x-show="isVisible({{ $room->id }})" x-transition.opacity.duration.300ms>
                        @include('public.rooms._card', ['room' => $room])
                    </div>
                @endforeach
            </div>
            <p x-show="visibleRooms.length === 0" x-cloak class="rounded-2xl border border-dashed border-[#cdd5cf] bg-[#f8faf8] p-8 text-center text-sm text-[#6b756f]">No rooms of this type on this floor. Try another floor or room type.</p>
            @endif
        </section>
    </main>

    <script>
        function roomBrowser(rooms, floors, floor, type, types) {
            return {
                rooms, floors, floor, type, types,
                preview: null,
                floorIndex() { return Object.keys(this.floors).indexOf(String(this.floor)); },
                get floorRooms() { return Object.values(this.rooms).filter(r => r.floor === this.floor); },
                get visibleRooms() { return this.floorRooms.filter(r => this.matches(r)); },
                get previewRoom() { return this.preview ? this.rooms[this.preview] : null; },
                matches(r) { return this.type === 'all' || r.type === this.type; },
                isVisible(id) { const r = this.rooms[id]; return r.floor === this.floor && this.matches(r); },
                selectFloor(f) { this.floor = f; this.preview = null; this.syncUrl(); },
                syncUrl() {
                    const url = new URL(window.location);
                    url.searchParams.set('floor', this.floor);
                    this.type === 'all' ? url.searchParams.delete('type') : url.searchParams.set('type', this.type);
                    history.replaceState(null, '', url);
                },
            };
        }
    </script>
</x-layouts.public>
