<x-layouts.public :title="$room->display_name">
    @php
        $pictures = array_merge([$room->photoUrl()], $room->galleryUrls());
        $facilities = array_unique(array_merge($room->amenities ?? [], ['Shared bathroom', 'Water included']));
        $left = $room->slotsLeft();
    @endphp
    <main>
        {{-- ============ Room header (enters once) ============ --}}
        <section class="bg-[#f6f3eb]" data-enter>
            <div class="mx-auto max-w-7xl px-5 pb-14 pt-8 lg:px-8">
                <div data-e style="--d:0"><x-back-link :href="route('rooms.index', ['floor' => $room->floor])" label="Back to the floor plan" /></div>
                <x-flash />
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,.75fr)]">
                    {{-- Photos --}}
                    <div x-data="{ photo: @js($room->photoUrl()) }">
                        <div class="zoom-frame relative rounded-[28px] bg-[#f3f5f2] shadow-[0_25px_70px_rgba(24,55,45,.12)]" data-e="photo" style="--d:1">
                            <img :src="photo" src="{{ $room->photoUrl() }}" alt="{{ $room->display_name }} — {{ $room->type_label }}"
                                 class="h-[320px] w-full sm:h-[500px]" :class="photo.endsWith('.svg') ? 'object-contain' : 'object-cover'">
                            <x-status :style="$room->availabilityStyle()" class="absolute left-5 top-5 !px-3 !py-2 !text-xs">{{ $room->availabilityLabel() }}</x-status>
                        </div>
                        @if (count($pictures) > 1)
                            <div class="mt-3 grid grid-cols-4 gap-3" data-e style="--d:3">
                                @foreach ($pictures as $i => $url)
                                    <button type="button" @click="photo = @js($url)" class="zoom-frame rounded-xl ring-offset-2 transition" :class="photo === @js($url) ? 'ring-2 ring-accent' : 'opacity-75 hover:opacity-100'" aria-label="Show picture {{ $i + 1 }}">
                                        <img src="{{ $url }}" alt="" class="h-20 w-full bg-white object-cover sm:h-24" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Booking card --}}
                    <aside class="rounded-[28px] border border-[#e2e6e0] bg-white p-7 shadow-[0_20px_60px_rgba(24,55,45,.08)] lg:sticky lg:top-24" data-e style="--d:2">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#8a928d]">{{ $room->type_label }} · {{ $room->floor_label }}</p>
                        <h1 class="mt-2 font-serif text-5xl leading-none text-forest">{{ $room->display_name }}</h1>
                        <div class="mt-6 flex items-end gap-2">
                            <span class="text-4xl font-bold tracking-tight text-forest">{{ peso($room->monthly_rent) }}</span>
                            <span class="pb-1 text-sm text-[#7d8781]">/ month{{ $room->type === 'shared' ? ' per person' : '' }}</span>
                        </div>

                        <dl class="mt-6 grid grid-cols-3 gap-2 border-y border-[#ebeee9] py-5 text-center">
                            <div><dt class="text-[11px] text-[#808a84]">Beds</dt><dd class="mt-1 text-lg font-bold text-forest">{{ $room->capacity }}</dd></div>
                            <div class="border-x border-[#ebeee9]"><dt class="text-[11px] text-[#808a84]">Taken</dt><dd class="mt-1 text-lg font-bold text-forest">{{ $room->occupants() }}</dd></div>
                            <div><dt class="text-[11px] text-[#808a84]">Open</dt><dd @class(['mt-1 text-lg font-bold', 'text-[#2f9a77]' => $left > 0, 'text-[#a84638]' => $left === 0])>{{ $left }}</dd></div>
                        </dl>

                        @if ($room->isBookable())
                            <a href="{{ route('applications.create', $room) }}" class="btn btn-primary mt-6 w-full py-4 text-base">Apply for this room <x-icon name="arrow" /></a>
                            <p class="mt-3 text-center text-xs text-[#8a938d]">Takes a few minutes. No payment online.</p>
                        @else
                            <div class="mt-6 rounded-2xl bg-[#f5f6f3] p-5 text-sm text-[#637069]">
                                <p class="font-bold text-forest">This room isn't open for applications right now.</p>
                                @if ($room->status === 'unavailable' && $room->status_note)<p class="mt-1">Under renovation: {{ $room->status_note }}</p>@endif
                                <a href="{{ route('rooms.index') }}" class="link mt-3 inline-block">See open rooms</a>
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </section>

        {{-- ============ About + where it is ============ --}}
        <section class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)]">
                <div>
                    <div class="eyebrow">About this room</div>
                    <h2 class="section-title mt-4 !text-4xl">{{ $room->location_note ?: $room->floor_label }}</h2>
                    <p class="mt-5 leading-7 text-[#68746d]">{{ $room->description ?: 'A bright, well-ventilated room that offers a quiet and comfortable space for studying, working, and resting.' }}</p>

                    <h3 class="mt-9 text-sm font-bold uppercase tracking-[.14em] text-[#7d8781]">What's included</h3>
                    <ul class="mt-4 grid grid-cols-2 gap-3">
                        @foreach ($facilities as $amenity)
                            <li class="flex items-center gap-3 rounded-2xl bg-[#f3f6f2] px-4 py-3 text-sm font-semibold text-[#3d5249]"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-[#2c8068]"><x-icon name="check" :size="15" /></span>{{ $amenity }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-7 flex gap-3 rounded-2xl border border-[#ebe3d2] bg-[#fbf8f1] p-5 text-sm leading-6 text-[#6a6250]"><x-icon name="wallet" class="mt-0.5 shrink-0 text-accent" /><span><strong class="text-forest">Pay at the house.</strong> Rent is paid in person to the owner, never online.</span></p>
                </div>

                @if (\App\Support\FloorPlan::hasPlan($room->floor) && $room->plan_slot)
                    <div>
                        <div class="eyebrow">Where it is</div>
                        <h2 class="section-title mt-4 !text-4xl">Room {{ $room->number }} on the {{ Str::lower($room->floor_label) }}</h2>
                        <div class="mt-6 overflow-x-auto rounded-[28px] border border-[#dfe4df] bg-white p-4 shadow-[0_20px_60px_rgba(24,55,45,.07)] sm:p-6"
                             x-data="{ preview: {{ $room->id }}, numbers: @js($planRooms->mapWithKeys(fn ($r) => [$r->id => $r->number])) }"
                             x-init="$watch('preview', id => { if (id && id !== {{ $room->id }}) window.location = @js(url('/rooms')) + '/' + numbers[id] })">
                            @include('partials.floor-plan', ['floor' => $room->floor, 'roomsBySlot' => $planRooms])
                        </div>
                        <p class="mt-3 text-sm text-[#7d8781]">The orange outline is this room. Tap another room to open it.</p>
                    </div>
                @endif
            </div>
        </section>

        @if ($similar->isNotEmpty())
            <section class="bg-mint py-20">
                <div class="mx-auto max-w-7xl px-5 lg:px-8">
                    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <h2 class="section-title !text-4xl">More open {{ Str::lower($room->type_label) }}s</h2>
                        <a href="{{ route('rooms.index', ['type' => $room->type]) }}" class="link inline-flex items-center gap-1">See all {{ Str::lower($room->type_label) }}s <x-icon name="arrow" :size="16" /></a>
                    </div>
                    <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($similar as $other)
                            @include('public.rooms._card', ['room' => $other])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>
</x-layouts.public>
