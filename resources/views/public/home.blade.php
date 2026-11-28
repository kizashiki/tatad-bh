<x-layouts.public>
    <main>
        {{-- ============ Hero (enters once on load) ============ --}}
        <section class="relative overflow-hidden bg-[#f6f3eb]" data-enter>
            <div class="mx-auto grid min-h-[calc(100svh-76px)] max-w-7xl items-center gap-10 px-5 py-16 lg:grid-cols-[1.02fr_.98fr] lg:px-8">
                <div class="relative z-10 max-w-2xl">
                    <div class="eyebrow" data-e style="--d:0"><span class="h-2 w-2 rounded-full bg-accent"></span> Your home away from home</div>
                    <h1 class="mt-6 font-serif text-5xl font-semibold leading-[1.06] tracking-[-.035em] text-forest sm:text-6xl lg:text-[72px]">
                        <span class="block" data-e style="--d:1">Comfortable living,</span>
                        <span class="block italic text-accent" data-e style="--d:2">made simple.</span>
                    </h1>
                    <p class="mt-7 max-w-xl text-lg leading-8 text-[#5f6c64]" data-e style="--d:3">Affordable, well-maintained rooms in a welcoming community. Find your space and send your reservation request online.</p>
                    <div class="mt-9 flex flex-wrap gap-3" data-e style="--d:4">
                        <a href="{{ route('rooms.index') }}" class="btn btn-primary">Browse rooms <x-icon name="arrow" :size="17" /></a>
                        <a href="{{ route('login') }}" class="btn btn-secondary">Account Login</a>
                    </div>
                    <div class="mt-12 flex flex-wrap gap-7 text-sm font-medium text-[#52635a]" data-e style="--d:5">
                        @foreach (['Safe & secure', 'Convenient location', 'Responsive owner'] as $point)
                            <span class="flex items-center gap-2"><x-icon name="check" class="text-[#2f816a]" :size="18" />{{ $point }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="relative lg:pl-8">
                    <div class="absolute -left-4 -top-4 h-36 w-36 rounded-full border border-[#d8cdb6]" data-e="pop" style="--d:6"></div>
                    <div class="zoom-frame relative rounded-[32px] shadow-[0_25px_80px_rgba(24,55,45,.18)]" data-e="photo" style="--d:1">
                        <img src="{{ asset('images/building.jpg') }}" alt="Tatad Boarding House building" class="h-[420px] w-full object-cover object-[45%_center] sm:h-[520px]">
                    </div>
                    @if ($startingRent)
                        <div class="absolute -bottom-5 left-1 rounded-2xl bg-white p-4 shadow-xl sm:left-0" data-e="pop" style="--d:7">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 place-items-center rounded-full bg-[#e9f3ef] text-[#24725d]"><x-icon name="check" /></div>
                                <div><p class="text-xs text-[#78827c]">Rooms starting at</p><p class="text-lg font-bold text-forest">{{ peso($startingRent) }} / month</p></div>
                            </div>
                        </div>
                    @endif
                    <div class="absolute -right-2 top-6 hidden rounded-2xl bg-white px-4 py-3 shadow-xl sm:block" data-e="pop" style="--d:8">
                        <p class="flex items-center gap-2 text-xs text-[#78827c]"><span class="live-dot"></span> Available now</p>
                        <p class="text-lg font-bold text-forest">{{ $availableCount }} {{ Str::plural('room', $availableCount) }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ Why choose ============ --}}
        <section id="about" class="mx-auto max-w-7xl px-5 py-24 lg:px-8">
            <div class="text-center">
                <div class="eyebrow justify-center">Why choose Tatad</div>
                <h2 class="section-title mt-4">Everything you need to feel at home</h2>
                <p class="section-copy mx-auto mt-4">Simple, practical living with the essentials taken care of.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['shield', 'Safe & secure', 'A peaceful environment with secure entrances and an attentive on-site owner.'],
                    ['home', 'Comfortable spaces', 'Clean, well-ventilated rooms designed for restful and practical everyday living.'],
                    ['message', 'Easy communication', 'Send concerns and stay updated with announcements through your tenant portal.'],
                ] as [$icon, $heading, $copy])
                    <div class="feature-card">
                        <div class="icon-tile"><x-icon :name="$icon" /></div>
                        <h3 class="mt-5 text-lg font-bold text-forest">{{ $heading }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#6a756e]">{{ $copy }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============ Statement moment: words light up while this section crosses the screen ============ --}}
        @php
            $statement = [
                [$roomCount.' rooms', true], ['on', false], [$floorCount.' floors.', true],
                ['Rent', false], ['from', false], [$startingRent ? peso($startingRent) : 'a fair price', true], ['a', false], ['month,', false],
                ['shown', false], ['on', false], ['every', false], ['room.', false],
                ['Apply', false], ['online', false], ['and', false], ['track', false], ['your', false], ['request', false], ['any', false], ['time.', false],
            ];
        @endphp
        <section class="bg-[#f6f3eb]" data-statement>
            <div class="mx-auto flex min-h-[90svh] max-w-6xl items-center px-5 py-24 lg:px-8">
                <h2 class="font-serif text-[clamp(2.4rem,6vw,5rem)] leading-[1.08] tracking-[-.02em]" aria-label="{{ collect($statement)->pluck(0)->join(' ') }}">
                    @foreach ($statement as [$word, $accent])
                        <span aria-hidden="true" @class(['statement-word', 'is-accent italic' => $accent])>{{ $word }}</span>
                    @endforeach
                </h2>
            </div>
        </section>

        {{-- ============ How it works ============ --}}
        <section class="mx-auto max-w-7xl px-5 py-24 lg:px-8">
            <div class="max-w-2xl">
                <div class="eyebrow">How renting works</div>
                <h2 class="section-title mt-4">Three steps from browsing to moving in</h2>
            </div>
            <div class="steps relative mt-14 grid gap-5 md:grid-cols-3">
                <div class="absolute left-[16%] right-[16%] top-[27px] hidden h-0.5 bg-[#e3e7e2] md:block">
                    <div class="step-line h-full bg-accent"></div>
                </div>
                @foreach ([
                    ['Pick a room', 'Open the floor plan, tap a room and see its rent, beds and amenities.', route('rooms.index'), 'See the floor plan'],
                    ['Send your application', 'Fill in one short form. You get a reference number to track your request.', route('applications.track'), 'Track an application'],
                    ['Move in', 'Once the owner approves, you get a tenant account for bills, notices and concerns.', route('rules'), 'Read the house rules'],
                ] as $n => [$heading, $copy, $href, $cta])
                    <div class="relative">
                        <div class="relative z-10 grid h-14 w-14 place-items-center rounded-2xl bg-forest font-serif text-2xl text-white shadow-[0_10px_30px_rgba(23,63,53,.25)]">{{ $n + 1 }}</div>
                        <h3 class="mt-6 text-xl font-bold text-forest">{{ $heading }}</h3>
                        <p class="mt-2 max-w-xs text-sm leading-6 text-[#6a756e]">{{ $copy }}</p>
                        <a href="{{ $href }}" class="link mt-4 inline-flex items-center gap-1">{{ $cta }} <x-icon name="arrow" :size="15" /></a>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ============ Floor plan preview ============ --}}
        @if ($planRooms->isNotEmpty())
            <section class="bg-mint py-24">
                <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-[.8fr_1.2fr] lg:px-8">
                    <div>
                        <div class="eyebrow">Live floor plan</div>
                        <h2 class="section-title mt-4">See every room before you visit</h2>
                        <p class="section-copy mt-4">Green rooms are open now. Tap one to see its rent and details, or switch floors on the rooms page.</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('rooms.index') }}" class="btn btn-primary">Open the floor plan <x-icon name="arrow" :size="17" /></a>
                        </div>
                    </div>
                    <div class="overflow-x-auto rounded-[28px] border border-[#d5ddd7] bg-white p-5 shadow-[0_25px_70px_rgba(24,55,45,.10)]"
                         x-data="{ preview: null, numbers: @js($planRooms->mapWithKeys(fn ($r) => [$r->id => $r->number])) }"
                         x-init="$watch('preview', id => { if (id) window.location = @js(url('/rooms')) + '/' + numbers[id] })">
                        @include('partials.floor-plan', ['floor' => 1, 'roomsBySlot' => $planRooms])
                    </div>
                </div>
            </section>
        @endif

        @if ($featured->isNotEmpty())
            <section class="mx-auto max-w-7xl px-5 py-24 lg:px-8">
                <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div><div class="eyebrow">Open for reservation</div><h2 class="section-title mt-3 !text-4xl">Rooms available now</h2></div>
                    <a href="{{ route('rooms.index') }}" class="link inline-flex items-center gap-1">See all rooms <x-icon name="arrow" :size="16" /></a>
                </div>
                <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($featured as $room)
                        @include('public.rooms._card', ['room' => $room])
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ============ Location map ============ --}}
        @php
            $mapQuery = urlencode(config('tatad.map_query'));
            // Exact pin as the destination; the starting point is left EMPTY so the visitor picks it.
            // (If Google fills it in on a computer, it guesses from the internet provider, often Manila.)
            $directions = 'https://www.google.com/maps/dir//'.str_replace('%2C', ',', $mapQuery);
            // When map_query is "lat,lng", show an OpenStreetMap with a pin on that exact spot.
            // It never asks for or guesses the visitor's location.
            $pin = preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', config('tatad.map_query'), $m) ? [(float) $m[1], (float) $m[2]] : null;
            $mapEmbed = $pin
                ? 'https://www.openstreetmap.org/export/embed.html?layer=mapnik&bbox='
                    .implode(',', [$pin[1] - 0.0018, $pin[0] - 0.0011, $pin[1] + 0.0018, $pin[0] + 0.0011])
                    .'&marker='.$pin[0].','.$pin[1]
                : 'https://maps.google.com/maps?q='.$mapQuery.'&z=17&output=embed';
        @endphp
        <section id="location" class="bg-[#f6f3eb] py-16">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-6 rounded-[28px] border border-[#e4dfd2] bg-white p-4 shadow-[0_18px_50px_rgba(24,55,45,.08)] sm:grid-cols-[260px_minmax(0,1fr)] lg:grid-cols-[300px_minmax(0,1fr)_auto] lg:gap-10 lg:p-5">
                    <div class="overflow-hidden rounded-[20px] bg-[#e9e5da]">
                        <iframe src="{{ $mapEmbed }}" title="Map of {{ config('tatad.name') }} in {{ config('tatad.address') }}"
                                class="block h-[200px] w-full" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                    <div class="px-2 sm:px-0">
                        <div class="eyebrow">Where we are</div>
                        <h2 class="mt-3 font-serif text-3xl leading-tight text-forest sm:text-4xl">Find us in <span class="italic text-accent">Cavinitan, Virac</span></h2>
                        <p class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-[#5f6c64]">
                            <span class="inline-flex items-center gap-1.5"><x-icon name="map" :size="15" class="text-[#2f816a]" />{{ config('tatad.address') }}</span>
                            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" :size="15" class="text-[#2f816a]" />{{ config('tatad.office_hours') }}</span>
                        </p>
                    </div>
                    <div class="flex flex-col gap-2 px-2 pb-2 sm:col-span-2 sm:flex-row sm:px-0 sm:pb-0 lg:col-span-1 lg:flex-col lg:pr-2">
                        <a href="{{ $directions }}" target="_blank" rel="noopener" class="btn btn-primary">Get directions <x-icon name="arrow" :size="17" /></a>
                        <a href="{{ config('tatad.map_link') ?: 'https://www.google.com/maps/search/?api=1&query='.$mapQuery }}" target="_blank" rel="noopener" class="btn btn-secondary">Open in Google Maps</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-forest py-24 text-white">
            <div class="mx-auto flex max-w-5xl flex-col items-center px-5 text-center">
                <p class="eyebrow !text-[#9fd3bf]">Ready to find your room?</p>
                <h2 class="mt-4 font-serif text-[clamp(2.5rem,6vw,4.5rem)] leading-[1.05]">Your next home is <span class="italic text-accent">waiting.</span></h2>
                <p class="mt-5 max-w-xl text-base leading-7 text-white/70">Browse our available rooms and submit an application in just a few minutes. Already applied? Track your application with your reference number.</p>
                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('rooms.index') }}" class="btn btn-primary">Browse available rooms <x-icon name="arrow" /></a>
                    <a href="{{ route('applications.track') }}" class="btn border border-white/25 text-white hover:border-white">Track my application</a>
                </div>
            </div>
        </section>
    </main>
</x-layouts.public>
